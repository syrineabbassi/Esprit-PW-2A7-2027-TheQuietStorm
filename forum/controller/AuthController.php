<?php
require_once __DIR__ . '/../model/User.php';
$action = $_GET['action'] ?? '';
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $email = trim((string)($_POST['email'] ?? ''));
    $u = $email !== '' ? (new User())->findByEmail($email) : null;
    $ok = $u && $u['statut'] === 'actif' && password_verify((string)($_POST['mot_de_passe'] ?? ''), $u['mot_de_passe']);
    if (!$ok) {
        flash('error', 'E-mail ou mot de passe incorrect.');
        redirect('view/front/login.php');
    }
    session_regenerate_id(true);
    unset($_SESSION['user_sync_done']);
    $_SESSION['user'] = ['id' => (int)$u['id_user'], 'nom' => $u['nom'], 'prenom' => $u['prenom'], 'pseudo' => $u['pseudo'], 'email' => $u['email'], 'role' => $u['role']];
    redirectIfLogged();
}
if ($action === 'logout') {
    logoutUser();
    redirect('view/front/login.php');
}
redirect('view/front/login.php');
