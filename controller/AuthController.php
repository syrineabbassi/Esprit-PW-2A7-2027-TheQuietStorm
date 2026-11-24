<?php
/**
 * controller/AuthController.php
 * Toute la logique de connexion : requêtes SQL préparées, password_verify(),
 * sessions, verrouillage, journal, rôles, CSRF.
 *
 * Partie de Sirine : login(), logout(), verrouillage, journal, unlock().
 * (register() -> Khalil, forgot/reset -> Membre 3 : à ajouter dans cette classe.)
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../model/UserModel.php';
require_once __DIR__ . '/../model/LoginLogModel.php';

class AuthController
{
    public const MAX_ECHECS   = 5;   // verrouillage après 5 échecs
    public const DUREE_VERROU = 15;  // minutes

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    // ==============================================================
    // SESSION : ÉTAT DE CONNEXION
    // ==============================================================
    public static function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id']);
    }

    /** Redirige vers la connexion si l'utilisateur n'est pas connecté. */
    public static function requireAuth(): void
    {
        if (!self::isAuthenticated()) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    // ==============================================================
    // ROLE CONTROL
    // ==============================================================
    public static function hasRole(string $role): bool
    {
        return self::isAuthenticated() && ($_SESSION['role'] ?? null) === $role;
    }

    /** Bloque l'accès (403) si l'utilisateur n'a pas le rôle exigé. */
    public static function requireRole(string $role): void
    {
        self::requireAuth();
        if (($_SESSION['role'] ?? null) !== $role) {
            http_response_code(403);
            die('Accès refusé : vous n’avez pas les droits nécessaires.');
        }
    }

    // ==============================================================
    // CSRF
    // ==============================================================
    public static function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfToken(?string $token): bool
    {
        if (!$token || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    // ==============================================================
    // MESSAGES FLASH (affichés une seule fois après une redirection)
    // ==============================================================
    public static function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    // ==============================================================
    // REQUÊTES SUR LA TABLE user
    // ==============================================================
    private function findByEmail(string $email): ?UserModel
    {
        $stmt = $this->db->prepare('SELECT * FROM user WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ? UserModel::fromArray($row) : null;
    }

    public function findById(int $id): ?UserModel
    {
        $stmt = $this->db->prepare('SELECT * FROM user WHERE id_user = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ? UserModel::fromArray($row) : null;
    }

    /** Le compte est-il verrouillé en ce moment ? */
    private function isLocked(UserModel $user): bool
    {
        return $user->getVerrouilleJusqua() !== null
            && strtotime($user->getVerrouilleJusqua()) > time();
    }

    /**
     * Mauvais mot de passe : +1 échec. Au 5e échec, verrouillage 15 minutes
     * et le compteur repart à 0. Retourne true si le compte vient d'être verrouillé.
     */
    private function recordFailure(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE user SET
                verrouille_jusqua = IF(tentatives_echec + 1 >= :max1,
                                       NOW() + INTERVAL :duree MINUTE, verrouille_jusqua),
                tentatives_echec  = IF(tentatives_echec + 1 >= :max2, 0, tentatives_echec + 1)
             WHERE id_user = :id'
        );
        $stmt->execute([
            'max1'  => self::MAX_ECHECS,
            'max2'  => self::MAX_ECHECS,
            'duree' => self::DUREE_VERROU,
            'id'    => $id,
        ]);
        $user = $this->findById($id);
        return $user !== null && $this->isLocked($user);
    }

    /** Connexion réussie : remise à zéro des échecs + date de dernière connexion. */
    private function touchLogin(int $id): void
    {
        $stmt = $this->db->prepare(
            'UPDATE user SET tentatives_echec = 0, verrouille_jusqua = NULL,
                             derniere_connexion = NOW()
             WHERE id_user = :id'
        );
        $stmt->execute(['id' => $id]);
    }

    /** Enregistre une tentative dans le journal. */
    private function addLog(string $email, bool $succes, ?string $motif = null): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO login_log (email, ip, succes, motif) VALUES (:email, :ip, :succes, :motif)'
        );
        $stmt->execute([
            'email'  => $email,
            'ip'     => $_SERVER['REMOTE_ADDR'] ?? 'inconnue',
            'succes' => $succes ? 1 : 0,
            'motif'  => $motif,
        ]);
    }

    // ==============================================================
    // LOGIN
    // ==============================================================
    /**
     * Vérifie les identifiants et ouvre la session.
     * Retourne un tableau d'erreurs (vide = connexion réussie).
     */
    public function login(array $post): array
    {
        $errors = [];

        if (!self::verifyCsrfToken($post['csrf_token'] ?? null)) {
            $errors[] = 'Jeton de sécurité invalide. Veuillez réessayer.';
            return $errors;
        }

        $email    = strtolower(trim($post['email'] ?? ''));
        $password = $post['mot_de_passe'] ?? '';

        // 1. Contrôle de saisie
        if ($email === '' || $password === '') {
            $errors[] = 'Veuillez remplir l’email et le mot de passe.';
            return $errors;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Le format de l’email est invalide.';
            return $errors;
        }

        $user = $this->findByEmail($email);

        // 2. Compte verrouillé ?
        if ($user && $this->isLocked($user)) {
            $this->addLog($email, false, 'compte verrouillé');
            $minutes = max(1, (int) ceil((strtotime($user->getVerrouilleJusqua()) - time()) / 60));
            $errors[] = "Compte verrouillé après trop d’échecs. Réessayez dans $minutes minute(s).";
            return $errors;
        }

        // 3. Email inconnu ou mauvais mot de passe (même message pour les deux)
        if (!$user || !password_verify($password, $user->getMotDePasse())) {
            $vientDetreVerrouille = $user ? $this->recordFailure($user->getId()) : false;
            $this->addLog($email, false, $user ? 'mauvais mot de passe' : 'email inconnu');
            $errors[] = $vientDetreVerrouille
                ? 'Trop d’échecs : votre compte est verrouillé pendant ' . self::DUREE_VERROU . ' minutes.'
                : 'Email ou mot de passe incorrect.';
            return $errors;
        }

        // 4. Statut du compte
        if ($user->getStatut() === 'bloque') {
            $this->addLog($email, false, 'compte bloqué');
            $errors[] = 'Votre compte a été bloqué par un administrateur.';
            return $errors;
        }
        if ($user->getStatut() === 'en_attente') {
            $this->addLog($email, false, 'compte en attente');
            $errors[] = 'Votre compte médecin est en attente de validation par un administrateur.';
            return $errors;
        }
        // (Mahdi ajoutera ici : si statut = 'desactive' -> remettre à 'actif')

        // 5. Succès : ouverture de la session
        $this->touchLogin($user->getId());
        $this->addLog($email, true);

        session_regenerate_id(true);   // anti fixation de session
        $_SESSION['user_id']       = $user->getId();
        $_SESSION['pseudo']        = $user->getPseudo();
        $_SESSION['role']          = $user->getRole();
        $_SESSION['last_activity'] = time();

        return $errors;
    }

    // ==============================================================
    // LOGOUT
    // ==============================================================
    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    // ==============================================================
    // BACK OFFICE : JOURNAL DES CONNEXIONS
    // ==============================================================
    /**
     * Dernières tentatives, avec filtres : succes ('1'|'0'), email, date (YYYY-MM-DD).
     * @return LoginLogModel[]
     */
    public function getLoginLogs(array $filtres = []): array
    {
        $sql    = 'SELECT * FROM login_log WHERE 1=1';
        $params = [];

        if (($filtres['succes'] ?? '') === '1' || ($filtres['succes'] ?? '') === '0') {
            $sql .= ' AND succes = :succes';
            $params['succes'] = (int) $filtres['succes'];
        }
        if (!empty($filtres['email'])) {
            $sql .= ' AND email LIKE :email';
            $params['email'] = '%' . $filtres['email'] . '%';
        }
        if (!empty($filtres['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtres['date'])) {
            $sql .= ' AND DATE(date_tentative) = :date';
            $params['date'] = $filtres['date'];
        }
        $sql .= ' ORDER BY date_tentative DESC, id_log DESC LIMIT 100';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return array_map(fn(array $row) => LoginLogModel::fromArray($row), $stmt->fetchAll());
    }

    /** Statistiques du jour : total, réussies, échouées. */
    public function getLoginStats(): array
    {
        return $this->db->query(
            'SELECT COUNT(*) AS total,
                    COALESCE(SUM(succes = 1), 0) AS reussies,
                    COALESCE(SUM(succes = 0), 0) AS echouees
             FROM login_log WHERE date_tentative >= CURDATE()'
        )->fetch();
    }

    /** @return UserModel[] comptes verrouillés en ce moment */
    public function getLockedAccounts(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM user
             WHERE verrouille_jusqua IS NOT NULL AND verrouille_jusqua > NOW()
             ORDER BY verrouille_jusqua DESC'
        );
        return array_map(fn(array $row) => UserModel::fromArray($row), $stmt->fetchAll());
    }

    /** L'admin déverrouille un compte. Retourne false si l'utilisateur n'existe pas. */
    public function unlock(int $id): bool
    {
        if (!$this->findById($id)) {
            return false;
        }
        $stmt = $this->db->prepare(
            'UPDATE user SET tentatives_echec = 0, verrouille_jusqua = NULL WHERE id_user = :id'
        );
        $stmt->execute(['id' => $id]);
        return true;
    }
}
