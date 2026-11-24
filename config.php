<?php
/**
 * config.php : chargé en premier par chaque contrôleur et chaque vue.
 *
 *  Partie SESSIONS ET EXPIRATION  -> Sirine
 *  Partie GARDES D'ACCÈS ET CSRF  -> Mahdi (version de départ, il peut la compléter)
 */
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

// URL de base du projet, calculée automatiquement
// (ex : /Esprit-PW-2A7-2027-TheQuietStorm). Si ça ne marche pas chez vous,
// remplacez par la valeur en dur.
$docRoot = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$here    = str_replace('\\', '/', __DIR__);
define('BASE_URL', rtrim(substr($here, strlen($docRoot)), '/'));

// =====================================================================
// SESSIONS ET EXPIRATION (Sirine)
// =====================================================================
const SESSION_TIMEOUT = 1800;       // 30 minutes d'inactivité (mettre 60 pour tester)
const MAX_ECHECS      = 5;          // verrouillage après 5 échecs
const DUREE_VERROU    = 15;         // minutes

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');   // refuse les ID de session inventés
    ini_set('session.cookie_httponly', '1');   // cookie invisible pour JavaScript (XSS)
    ini_set('session.cookie_samesite', 'Lax'); // limite le CSRF
    session_start();
}

// Expiration après 30 minutes sans activité
if (isset($_SESSION['user_id'], $_SESSION['last_activity'])
    && time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expirée après 30 minutes d’inactivité. Reconnectez-vous.'];
}
if (isset($_SESSION['user_id'])) {
    $_SESSION['last_activity'] = time();
}

// En-têtes HTTP de sécurité
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:");

// =====================================================================
// OUTILS COMMUNS
// =====================================================================

/** Échappe une valeur avant affichage (anti-XSS). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Redirige vers un chemin relatif à la racine du projet, ex : redirect('view/front/login.php'). */
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

/** Message flash : flash('error', '...') pour enregistrer, flash() pour lire (et effacer). */
function flash(?string $type = null, ?string $msg = null): ?array
{
    if ($type !== null) {
        $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** Affiche le message flash s'il existe (à mettre dans les vues). */
function showFlash(): void
{
    $f = flash();
    if ($f) {
        echo '<div class="flash flash-' . e($f['type']) . '">' . e($f['msg']) . '</div>';
    }
}

// =====================================================================
// GARDES D'ACCÈS ET CSRF (Mahdi)
// =====================================================================

function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id'     => $_SESSION['user_id'],
        'pseudo' => $_SESSION['pseudo'] ?? '',
        'role'   => $_SESSION['role'] ?? 'utilisateur',
    ];
}

function requireLogin(): void
{
    if (!currentUser()) {
        if (empty($_SESSION['flash'])) {          // garde le message « session expirée »
            flash('error', 'Veuillez vous connecter.');
        }
        redirect('view/front/login.php');
    }
}

function requireAdmin(): void
{
    requireLogin();
    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        die('Accès refusé : réservé aux administrateurs.');
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function checkCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(400);
        die('Jeton de sécurité invalide. Rechargez la page et réessayez.');
    }
}
