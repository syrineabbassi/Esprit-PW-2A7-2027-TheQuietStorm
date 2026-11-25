<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../Model/User.php';
require_once __DIR__ . '/../Model/LoginLog.php';

/**
 * Partie de Sirine : connexion, déconnexion, verrouillage, journal des connexions.
 */
class UserC
{
    const MAX_ECHECS   = 5;   // verrouillage après 5 échecs
    const DUREE_VERROU = 15;  // minutes

    /**
     * Cherche un utilisateur par email.
     * est_verrouille et minutes_restantes sont calculés par MySQL (même horloge que NOW()).
     */
    public function findByEmail($email)
    {
        $sql = "SELECT *,
                       (verrouille_jusqua IS NOT NULL AND verrouille_jusqua > NOW()) AS est_verrouille,
                       CEIL(TIMESTAMPDIFF(SECOND, NOW(), verrouille_jusqua) / 60) AS minutes_restantes
                FROM user WHERE email = :email LIMIT 1";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':email' => $email]);
            return $query->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function findById($id)
    {
        $sql = "SELECT *, (verrouille_jusqua IS NOT NULL AND verrouille_jusqua > NOW()) AS est_verrouille
                FROM user WHERE id_user = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':id' => $id]);
            return $query->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /**
     * Mauvais mot de passe : +1 échec. Au 5e échec : verrouillage 15 minutes,
     * le compteur repart à 0. Retourne true si le compte vient d'être verrouillé.
     */
    public function enregistrerEchec($id)
    {
        $sql = "UPDATE user SET
                    verrouille_jusqua = IF(tentatives_echec + 1 >= :max1,
                                           NOW() + INTERVAL :duree MINUTE, verrouille_jusqua),
                    tentatives_echec  = IF(tentatives_echec + 1 >= :max2, 0, tentatives_echec + 1)
                WHERE id_user = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':max1'  => self::MAX_ECHECS,
                ':max2'  => self::MAX_ECHECS,
                ':duree' => self::DUREE_VERROU,
                ':id'    => $id
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
        $user = $this->findById($id);
        return $user && $user['est_verrouille'];
    }

    /** Connexion réussie : remet les échecs à zéro et note la date. */
    public function connexionReussie($id)
    {
        $sql = "UPDATE user SET tentatives_echec = 0, verrouille_jusqua = NULL,
                                derniere_connexion = NOW()
                WHERE id_user = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':id' => $id]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /** Ajoute une tentative au journal. */
    public function addLog(LoginLog $log)
    {
        $sql = "INSERT INTO login_log (email, ip, succes, motif)
                VALUES (:email, :ip, :succes, :motif)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([
                ':email'  => $log->getEmail(),
                ':ip'     => $log->getIp(),
                ':succes' => $log->getSucces() ? 1 : 0,
                ':motif'  => $log->getMotif()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /**
     * Connexion. Retourne un message d'erreur, ou "" si la connexion a réussi
     * (dans ce cas la session est ouverte).
     */
    public function login($email, $motDePasse)
    {
        $ip  = $_SERVER['REMOTE_ADDR'] ?? 'inconnue';
        $row = $this->findByEmail($email);

        // 1. Compte verrouillé ?
        if ($row && $row['est_verrouille']) {
            $this->addLog(new LoginLog(null, $email, $ip, false, 'compte verrouillé'));
            $minutes = max(1, (int) $row['minutes_restantes']);
            return "Compte verrouillé après trop d’échecs. Réessayez dans $minutes minute(s).";
        }

        // On transforme la ligne en objet User
        $user = $row ? new User(
            (int) $row['id_user'], $row['nom'], $row['prenom'], $row['pseudo'],
            $row['email'], $row['mot_de_passe'], $row['role'], $row['statut'],
            (int) $row['tentatives_echec'], $row['verrouille_jusqua']
        ) : null;

        // 2. Email inconnu ou mauvais mot de passe (même message pour les deux)
        if (!$user || !password_verify($motDePasse, $user->getMotDePasse())) {
            $vientDetreVerrouille = $user ? $this->enregistrerEchec($user->getId()) : false;
            $this->addLog(new LoginLog(null, $email, $ip, false, $user ? 'mauvais mot de passe' : 'email inconnu'));
            if ($vientDetreVerrouille) {
                return 'Trop d’échecs : votre compte est verrouillé pendant ' . self::DUREE_VERROU . ' minutes.';
            }
            return 'Email ou mot de passe incorrect.';
        }

        // 3. Statut du compte
        if ($user->getStatut() === 'bloque') {
            $this->addLog(new LoginLog(null, $email, $ip, false, 'compte bloqué'));
            return 'Votre compte a été bloqué par un administrateur.';
        }
        if ($user->getStatut() === 'en_attente') {
            $this->addLog(new LoginLog(null, $email, $ip, false, 'compte en attente'));
            return 'Votre compte médecin est en attente de validation par un administrateur.';
        }
        // (Mahdi ajoutera ici : si statut = 'desactive' -> remettre à 'actif')

        // 4. Succès : ouverture de la session
        $this->connexionReussie($user->getId());
        $this->addLog(new LoginLog(null, $email, $ip, true));

        session_regenerate_id(true);   // anti fixation de session
        $_SESSION['user_id']       = $user->getId();
        $_SESSION['pseudo']        = $user->getPseudo();
        $_SESSION['role']          = $user->getRole();
        $_SESSION['last_activity'] = time();
        return "";
    }

    /** Déconnexion : vide la session, supprime le cookie, détruit la session. */
    public function logout()
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
    }

    /**
     * Journal des connexions avec filtres : $succes ('1', '0' ou ''), $email, $date (AAAA-MM-JJ).
     */
    public function listeLogs($succes = '', $email = '', $date = '')
    {
        $sql = "SELECT * FROM login_log WHERE 1=1";
        $params = [];
        if ($succes === '1' || $succes === '0') {
            $sql .= " AND succes = :succes";
            $params[':succes'] = (int) $succes;
        }
        if ($email !== '') {
            $sql .= " AND email LIKE :email";
            $params[':email'] = '%' . $email . '%';
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $sql .= " AND DATE(date_tentative) = :date";
            $params[':date'] = $date;
        }
        $sql .= " ORDER BY date_tentative DESC, id_log DESC LIMIT 100";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute($params);
            return $query->fetchAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /** Statistiques du jour : total, reussies, echouees. */
    public function statsConnexions()
    {
        $sql = "SELECT COUNT(*) AS total,
                       COALESCE(SUM(succes = 1), 0) AS reussies,
                       COALESCE(SUM(succes = 0), 0) AS echouees
                FROM login_log WHERE date_tentative >= CURDATE()";
        $db = config::getConnexion();
        try {
            return $db->query($sql)->fetch();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /** Comptes verrouillés en ce moment. */
    public function listeComptesVerrouilles()
    {
        $sql = "SELECT id_user, pseudo, email, verrouille_jusqua FROM user
                WHERE verrouille_jusqua IS NOT NULL AND verrouille_jusqua > NOW()
                ORDER BY verrouille_jusqua DESC";
        $db = config::getConnexion();
        try {
            return $db->query($sql)->fetchAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    /** L'admin déverrouille un compte. */
    public function deverrouiller($id)
    {
        $sql = "UPDATE user SET tentatives_echec = 0, verrouille_jusqua = NULL WHERE id_user = :id";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute([':id' => $id]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
