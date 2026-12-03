<?php
define('BASE_URL', '/forum');
define('DB_HOST', 'localhost');
define('DB_NAME', 'thequietstormforum');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SESSION_TIMEOUT', 1800);
$__https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; "
    . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; "
    . "img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
    header('Cache-Control: no-store');
}
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $__https]);
    session_start();
}
if (!empty($_SESSION['user']) && isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expirée par inactivité, reconnectez-vous.'];
}
$_SESSION['last_activity'] = time();
class Database {
    private $pdo;
    public function getConnection(): PDO {
        if ($this->pdo === null) {
            try {
                $this->pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
                ]
                );
            }
            catch (PDOException $e) {
                error_log('DB: ' . $e->getMessage());
                http_response_code(500);
                die('Erreur de connexion à la base de données. Vérifiez que MySQL est démarré et que sql/forum_autonome.sql a été importé (DB_NAME dans config.php).');
            }
        }
        return $this->pdo;
    }
}
function e(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}
function roles(): array {
    return ['utilisateur', 'medecin', 'admin'];
}
function flash(string $type, string $msg, array $list = []): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg, 'list' => $list];
}
function flashErrors(array $errors): void {
    flash('error', count($errors) > 1 ? 'Veuillez corriger les points suivants :' : $errors[0], count($errors) > 1 ? $errors : []);
}
function showFlash(): void {
    if (empty($_SESSION['flash'])) return;
    $f = $_SESSION['flash'];
    unset($_SESSION['flash']);
    echo '<div class="flash ' . e($f['type']) . '" role="alert">' . e($f['msg']);
    if (!empty($f['list'])) {
        echo '<ul>';
        foreach ($f['list'] as $l) echo '<li>' . e($l) . '</li>';
        echo '</ul>';
    }
    echo '</div>';
}
function redirect(string $path): never {
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}
function csrfToken(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrfField(): string {
    return '<input type="hidden" name="csrf" value="' . csrfToken() . '">';
}
function checkCsrf(): void {
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        die('Requête invalide (CSRF).');
    }
}
function logoutUser(string $msg = 'Vous êtes déconnecté.', string $type = 'success'): void {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}
function syncSessionUser(): void {
    if (!empty($_SESSION['user_sync_done']) || empty($_SESSION['user'])) return;
    $_SESSION['user_sync_done'] = true;
    require_once __DIR__ . '/model/User.php';
    $userModel = new User();
    $u = $userModel->findById((int)($_SESSION['user']['id'] ?? 0));
    if (!$u) {
        logoutUser('Ce compte n\'existe plus.', 'error');
        return;
    }
    if ($u['statut'] !== 'actif') {
        logoutUser('Ce compte n\'est pas actif.', 'error');
        return;
    }
    $_SESSION['user'] = array_merge($_SESSION['user'], ['nom' => $u['nom'], 'prenom' => $u['prenom'], 'pseudo' => $u['pseudo'], 'email' => $u['email'], 'role' => $u['role']]);
}
function isLogged(): bool {
    syncSessionUser();
    return !empty($_SESSION['user']);
}
function currentUser(): ?array {
    syncSessionUser();
    return $_SESSION['user'] ?? null;
}
function bodyClass(string $extra = ''): string {
    return trim('front ' . ((currentUser()['role'] ?? '') === 'medecin' ? 'role-medecin ' : '') . $extra);
}
function requireLogin(): void {
    if (!isLogged()) {
        if (empty($_SESSION['flash'])) flash('error', 'Veuillez vous connecter.');
        redirect('view/front/login.php');
    }
}
function requireAdmin(): void {
    if (!isLogged() || $_SESSION['user']['role'] !== 'admin') {
        http_response_code(403);
        if (empty($_SESSION['flash'])) flash('error', 'Accès réservé à l\'administrateur.');
        redirect('view/front/login.php');
    }
}
function redirectIfLogged(): void {
    if (isLogged()) redirect($_SESSION['user']['role'] === 'admin' ? 'view/back/forum/index.php' : 'view/front/forum/index.php');
}
function modules(): array {
    return ['forum' => ['titre' => 'Forum', 'desc' => 'Écris, partage et soutiens la communauté.', 'icone' => '05', 'roles' => ['utilisateur', 'medecin'], 'resp' => 'Fatma']];
}
function requireModuleAccess(string $key): void {
    requireLogin();
    $m = modules()[$key] ?? null;
    if (!$m || (!in_array($_SESSION['user']['role'], $m['roles'], true) && $_SESSION['user']['role'] !== 'admin')) {
        flash('error', 'Ce module n\'est pas accessible avec votre profil.');
        redirect('view/front/login.php');
    }
}
