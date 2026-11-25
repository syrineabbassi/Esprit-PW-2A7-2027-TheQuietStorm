<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/session.php';

// Configuration du module membre 3
define('BASE_URL', getenv('QUIET_STORM_BASE_URL') ?: 'http://localhost/Esprit-PW-2A7-2027-TheQuietStorm');
define('MAIL_MODE', 'log');
define('MAIL_LOG', __DIR__ . '/storage/mail.log');

define('RESET_EXPIRATION', 30);
define('RESET_MAX_REQUESTS', 3);

// Protection XSS
function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Redirection
function redirect($url)
{
    header('Location: ' . $url);
    exit;
}

// Recuperer l'utilisateur connecte
function currentUser()
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }

    $db = config::getConnexion();

    $query = $db->prepare(
        "SELECT id_user, nom, prenom, pseudo,
                email, role, statut
         FROM user
         WHERE id_user = :id"
    );

    $query->execute([
        'id' => $_SESSION['user_id']
    ]);

    $user = $query->fetch();

    if (!$user || $user['statut'] !== 'actif') {
        return null;
    }

    return $user;
}

// Verification de connexion
function requireLogin()
{
    if (!currentUser()) {
        redirect(
            BASE_URL . '/View/FrontOffice/login.php'
        );
    }
}

// Verification des droits administrateur
function requireAdmin()
{
    requireLogin();

    $user = currentUser();

    if ($user['role'] !== 'admin') {
        http_response_code(403);
        exit('Acces interdit.');
    }
}

// Champ CSRF
function csrfField()
{
    return '<input type="hidden" name="csrf_token" value="'
        . e(csrfToken()) . '">';
}

// Verification CSRF
function checkCsrf()
{
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit('Requete non autorisee.');
    }
}

// Messages temporaires compatibles
function flash($key, $message = null)
{
    if ($message !== null) {
        setFlash($key, $message);
        return;
    }

    $value = $_SESSION['flash'] ?? null;

    if (
        is_array($value) &&
        ($value['type'] ?? '') === $key
    ) {
        $value = getFlash();
        return $value['msg'] ?? null;
    }

    return null;
}