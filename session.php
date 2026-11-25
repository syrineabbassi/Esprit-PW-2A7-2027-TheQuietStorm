<?php
/**
 * session.php : partie SÉCURITÉ (workshop Session & Sécurité).
 * À inclure en PREMIER dans chaque page de View/ :
 *     require_once __DIR__ . '/../../session.php';
 */

// 1. Configuration sécurisée de la session (avant session_start)
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');    // refuse les ID de session inventés
    ini_set('session.cookie_httponly', '1');    // cookie invisible pour JavaScript
    ini_set('session.cookie_samesite', 'Lax');  // limite le CSRF
    session_start();
}

// 2. Expiration après 30 minutes d'inactivité
$sessionLifetime = 1800; // 30 minutes (mettre 60 pour tester)
if (isset($_SESSION['user_id'], $_SESSION['last_activity'])
    && time() - $_SESSION['last_activity'] > $sessionLifetime) {
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expirée après 30 minutes d’inactivité. Reconnectez-vous.'];
}
if (isset($_SESSION['user_id'])) {
    $_SESSION['last_activity'] = time();
}

// 3. En-têtes HTTP de sécurité
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:");

// 4. Contrôle d'accès (toutes les pages de View/ sont au même niveau,
//    donc ../FrontOffice/login.php marche depuis FrontOffice et BackOffice)
function estConnecte()
{
    return isset($_SESSION['user_id']);
}

function exigerConnexion()
{
    if (!estConnecte()) {
        header('Location: ../FrontOffice/login.php');
        exit;
    }
}

function exigerAdmin()
{
    exigerConnexion();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        die('Accès refusé : réservé aux administrateurs.');
    }
}

// 5. Message affiché une seule fois après une redirection
function setFlash($type, $msg)
{
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash()
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// 6. Jeton CSRF
function csrfToken()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfValide()
{
    $token = $_POST['csrf_token'] ?? '';
    return !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/** À appeler au début de chaque traitement POST. */
function verifierCsrf()
{
    if (!csrfValide()) {
        http_response_code(400);
        die('Jeton de sécurité invalide. Rechargez la page et réessayez.');
    }
}
