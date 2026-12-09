<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/LoginLog.php';
require_once __DIR__ . '/../helpers/validation.php';
require_once __DIR__ . '/../helpers/Mailer.php';
require_once __DIR__ . '/UserController.php';
require_once __DIR__ . '/LoginLogController.php';
require_once __DIR__ . '/PasswordResetController.php';

/**
 * Contrôleur de l'authentification : connexion, inscription, déconnexion,
 * mot de passe oublié et nouveau mot de passe.
 */
class AuthController
{
    private UserController $users;
    private LoginLogController $logs;
    private PasswordResetController $resets;

    public function __construct()
    {
        $this->users  = new UserController();
        $this->logs   = new LoginLogController();
        $this->resets = new PasswordResetController();
    }

    // ================= CONNEXION =================
    public function login(array $post): void
    {
        checkCsrf();
        $email = trim((string)($post['email'] ?? ''));
        $u = $this->users->findByEmail($email);
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;

        if ($u && $u['est_verrouille']) {
            $this->logs->add(new LoginLog(null, (int)$u['id_user'], $email, $ip, false));
            flash('error', 'Trop de tentatives échouées. Réessayez dans 15 minutes ou réinitialisez votre mot de passe.');
            redirect('view/front/login.php');
        }
        if (!$u || !password_verify((string)($post['mot_de_passe'] ?? ''), $u['mot_de_passe'])) {
            if ($u) $this->users->recordFailure((int)$u['id_user']);
            $this->logs->add(new LoginLog(null, $u ? (int)$u['id_user'] : null, $email, $ip, false));
            if (!$u && $this->users->wasDeleted($email)) flash('error', 'Ce compte a été supprimé. Vous pouvez créer un nouveau compte.');
            else flash('error', 'Email ou mot de passe incorrect.');       // message générique (pas d'énumération)
            redirect('view/front/login.php');
        }
        // Mot de passe correct : on regarde l'état du compte
        if ($u['statut'] === 'bloque')     { flash('error', 'Votre compte est bloqué. Contactez l\'administrateur.'); redirect('view/front/login.php'); }
        if ($u['statut'] === 'en_attente') { flash('error', 'Compte médecin en attente de validation par l\'administrateur.'); redirect('view/front/login.php'); }
        if ($u['statut'] === 'refuse')     { flash('error', 'Compte refusé' . (!empty($u['motif_refus']) ? ' : ' . $u['motif_refus'] : '.')); redirect('view/front/login.php'); }
        $reactive = false;
        if ($u['statut'] === 'desactive')  { $this->users->setStatut((int)$u['id_user'], 'actif'); $reactive = true; }

        session_regenerate_id(true);                                      // anti session fixation
        $this->users->touchLogin((int)$u['id_user']);
        $this->logs->add(new LoginLog(null, (int)$u['id_user'], $email, $ip, true));
        $_SESSION['user'] = ['id' => (int)$u['id_user'], 'nom' => $u['nom'], 'prenom' => $u['prenom'],
                             'pseudo' => $u['pseudo'], 'email' => $u['email'], 'role' => $u['role']];
        if ($reactive) flash('success', 'Bon retour ! Votre compte a été réactivé.');
        redirect($u['role'] === 'admin' ? 'view/back/dashboard.php' : 'view/front/home.php');
    }

    // ================= INSCRIPTION =================
    public function register(array $post): void
    {
        checkCsrf();
        $d = postUserData($post);
        if (!in_array($d['role'], ['utilisateur', 'medecin'], true)) $d['role'] = 'utilisateur';   // jamais admin ici
        $err = validateUserData($d, 0, true, $this->users);
        if ($err) { rememberOld($d); flashErrors($err); redirect('view/front/register.php'); }

        $d['statut'] = $d['role'] === 'medecin' ? 'en_attente' : 'actif';
        $this->users->add(User::fromArray($d));
        flash('success', $d['role'] === 'medecin'
            ? 'Inscription envoyée. Un administrateur doit valider votre compte médecin.'
            : 'Compte créé, vous pouvez vous connecter.');
        redirect('view/front/login.php');
    }

    // ================= DÉCONNEXION =================
    public function logout(): void
    {
        logoutUser('Vous êtes déconnecté.');
        redirect('view/front/login.php');
    }

    // ================= MOT DE PASSE OUBLIÉ : demande =================
    public function forgot(array $post): void
    {
        checkCsrf();
        $email = trim((string)($post['email'] ?? ''));
        $u = filter_var($email, FILTER_VALIDATE_EMAIL) ? $this->users->findByEmail($email) : null;
        if ($u && !in_array($u['statut'], ['bloque', 'refuse'], true) && $this->resets->countRecent((int)$u['id_user']) < 3) {
            $this->resets->issue($u, 'user');
        }
        // Même réponse que le compte existe ou non
        flash('success', 'Si cet email correspond à un compte, un lien de réinitialisation vient d\'être envoyé.');
        redirect('view/front/forgot_password.php');
    }

    // ================= MOT DE PASSE OUBLIÉ : nouveau mot de passe =================
    public function reset(array $post): void
    {
        checkCsrf();
        $token = (string)($post['token'] ?? '');
        $r = $this->resets->findValid(hash('sha256', $token));
        if (!$r) { flash('error', 'Lien invalide ou expiré.'); redirect('view/front/forgot_password.php'); }

        $p = (string)($post['mot_de_passe'] ?? '');
        $back = 'view/front/reset_password.php?token=' . urlencode($token);
        if (!passwordStrong($p))                      { flash('error', PASSWORD_RULE_MSG);                          redirect($back); }
        if ($p !== (string)($post['confirm'] ?? ''))  { flash('error', 'Les mots de passe ne correspondent pas.'); redirect($back); }

        $this->users->updatePassword((int)$r['id_user'], $p);
        $this->users->resetFailures((int)$r['id_user']);
        $this->resets->invalidateUser((int)$r['id_user']);
        flash('success', 'Mot de passe modifié. Vous pouvez vous connecter.');
        redirect('view/front/login.php');
    }
}
