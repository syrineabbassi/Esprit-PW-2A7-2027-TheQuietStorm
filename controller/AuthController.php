<?php
/**
 * controller/AuthController.php?action=...
 *
 * Fichier partagé : un bloc if ($action === ...) par personne.
 *   register        -> Khalil
 *   login, logout   -> Sirine
 *   forgot, reset   -> Membre 3
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../model/LoginLog.php';

$action = $_GET['action'] ?? '';

// =====================================================================
// LOGIN (Sirine)
// =====================================================================
if ($action === 'login') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('view/front/login.php');
    }
    checkCsrf();

    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['mot_de_passe'] ?? '';
    $ip       = $_SERVER['REMOTE_ADDR'] ?? 'inconnue';
    $_SESSION['old_email'] = $email;   // pour ré-remplir le champ en cas d'erreur

    // 1. Contrôle de saisie côté serveur
    if ($email === '' || $password === '') {
        flash('error', 'Veuillez remplir l’email et le mot de passe.');
        redirect('view/front/login.php');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('error', 'Le format de l’email est invalide.');
        redirect('view/front/login.php');
    }

    $user = User::findByEmail($email);

    // 2. Compte verrouillé ?
    if ($user && User::isLocked($user)) {
        LoginLog::add($email, $ip, false, 'compte verrouillé');
        $minutes = max(1, (int) ceil((strtotime($user['verrouille_jusqua']) - time()) / 60));
        flash('error', "Compte verrouillé après trop d’échecs. Réessayez dans $minutes minute(s).");
        redirect('view/front/login.php');
    }

    // 3. Email inconnu ou mauvais mot de passe (même message dans les deux cas)
    if (!$user || !password_verify($password, $user['mot_de_passe'])) {
        $vientDetreVerrouille = $user ? User::recordFailure((int) $user['id_user']) : false;
        LoginLog::add($email, $ip, false, $user ? 'mauvais mot de passe' : 'email inconnu');

        if ($vientDetreVerrouille) {
            flash('error', 'Trop d’échecs : votre compte est verrouillé pendant ' . DUREE_VERROU . ' minutes.');
        } else {
            flash('error', 'Email ou mot de passe incorrect.');
        }
        redirect('view/front/login.php');
    }

    // 4. Statut du compte
    if ($user['statut'] === 'bloque') {
        LoginLog::add($email, $ip, false, 'compte bloqué');
        flash('error', 'Votre compte a été bloqué par un administrateur.');
        redirect('view/front/login.php');
    }
    if ($user['statut'] === 'en_attente') {
        LoginLog::add($email, $ip, false, 'compte en attente');
        flash('error', 'Votre compte médecin est en attente de validation par un administrateur.');
        redirect('view/front/login.php');
    }
    // (Mahdi ajoutera ici : si statut = 'desactive' -> remettre à 'actif')

    // 5. Succès : ouverture de la session
    User::touchLogin((int) $user['id_user']);
    LoginLog::add($email, $ip, true);

    session_regenerate_id(true);               // anti fixation de session
    unset($_SESSION['old_email']);
    $_SESSION['user_id']       = (int) $user['id_user'];
    $_SESSION['pseudo']        = $user['pseudo'];
    $_SESSION['role']          = $user['role'];
    $_SESSION['last_activity'] = time();

    flash('success', 'Bienvenue ' . $user['prenom'] . ' !');
    redirect($user['role'] === 'admin' ? 'view/back/dashboard.php' : 'view/front/home.php');
}

// =====================================================================
// LOGOUT (Sirine)
// =====================================================================
if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();

    session_start();   // nouvelle session vide, juste pour le message
    flash('success', 'Vous êtes déconnecté(e).');
    redirect('view/front/login.php');
}

// =====================================================================
// REGISTER (Khalil) : à compléter par Khalil
// FORGOT / RESET (Membre 3) : à compléter
// =====================================================================

http_response_code(404);
echo 'Action inconnue.';
