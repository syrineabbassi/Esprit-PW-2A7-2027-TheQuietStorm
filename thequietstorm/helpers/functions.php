<?php
// =====================================================================
//  SESSION SÉCURISÉE + EN-TÊTES HTTP DE SÉCURITÉ
// =====================================================================
$__https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!headers_sent()) {
    header_remove('X-Powered-By');
    header('X-Frame-Options: DENY');                                  // anti clickjacking
    header('X-Content-Type-Options: nosniff');                        // anti MIME-sniffing
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; "
         . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; "
         . "img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
    header('Cache-Control: no-store');                                // le bouton « Précédent » ne ré-affiche pas une page protégée
}
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');                          // refuse un ID de session inventé
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $__https]);
    session_start();
}
// Expiration après inactivité
if (!empty($_SESSION['user']) && isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
    $_SESSION = []; session_destroy(); session_start();
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expirée par inactivité, reconnectez-vous.'];
}
$_SESSION['last_activity'] = time();

// =====================================================================
//  FONCTIONS COMMUNES
// =====================================================================
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function roles(): array   { return ['utilisateur', 'medecin', 'admin']; }
function statuts(): array { return ['actif', 'bloque', 'en_attente', 'desactive', 'refuse']; }
function statusLabel(?string $status): string {
    return ['actif' => 'Actif', 'bloque' => 'Bloqué', 'en_attente' => 'En attente', 'desactive' => 'Désactivé', 'refuse' => 'Refusé'][$status ?? ''] ?? 'Inconnu';
}

function flash(string $type, string $msg, array $list = []): void { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg, 'list' => $list]; }
/** Plusieurs erreurs de validation : une puce par erreur */
function flashErrors(array $errors): void { flash('error', count($errors) > 1 ? 'Veuillez corriger les points suivants :' : $errors[0], count($errors) > 1 ? $errors : []); }
function showFlash(): void {
    if (empty($_SESSION['flash'])) return;
    $f = $_SESSION['flash']; unset($_SESSION['flash']);
    echo '<div class="flash ' . e($f['type']) . '" role="alert">' . e($f['msg']);
    if (!empty($f['list'])) { echo '<ul>'; foreach ($f['list'] as $l) echo '<li>' . e($l) . '</li>'; echo '</ul>'; }
    echo '</div>';
}
/** Mode développement (MAIL_MODE = log) : affiche le lien de réinitialisation qui vient d'être « envoyé » */
function showDevLink(): void {
    if (empty($_SESSION['dev_link'])) return;
    $l = $_SESSION['dev_link']; unset($_SESSION['dev_link']);
    echo '<div class="flash success dev-link"><strong>Mode développement</strong> (aucun e-mail envoyé, voir <code>storage/mail.log</code>) :<a class="dev-link-url" href="' . e($l) . '">' . e($l) . '</a></div>';
}
function redirect(string $path): never { header('Location: ' . BASE_URL . '/' . ltrim($path, '/')); exit; }
function absoluteUrl(string $path): string {
    if (APP_URL !== '') return rtrim(APP_URL, '/') . BASE_URL . '/' . ltrim($path, '/');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^[A-Za-z0-9.\-]+(:\d{1,5})?$/', $host)) $host = 'localhost';   // en-tête Host falsifié
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    return ($https ? 'https' : 'http') . '://' . $host . BASE_URL . '/' . ltrim($path, '/');
}

// ---------- CSRF ----------
function csrfToken(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrfField(): string { return '<input type="hidden" name="csrf" value="' . csrfToken() . '">'; }
function checkCsrf(): void {
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        die('Requête invalide (CSRF).');
    }
}

// =====================================================================
//  SESSION UTILISATEUR / GARDES D'ACCÈS
// =====================================================================
/** Détruit la session (déconnexion) et prépare un message pour la page suivante */
function logoutUser(string $msg = 'Vous êtes déconnecté.', string $type = 'success'): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy(); session_start();
    session_regenerate_id(true);
    flash($type, $msg);
}
/**
 * À chaque requête : le rôle et le statut viennent de la BASE, jamais seulement de la session.
 */
function syncSessionUser(): void {
    static $done = false;
    if ($done || empty($_SESSION['user'])) return;
    $done = true;
    require_once __DIR__ . '/../controller/UserController.php';
    $users = new UserController();
    $u = $users->findById((int)($_SESSION['user']['id'] ?? 0));
    if (!$u)                      { logoutUser('Ce compte n\'existe plus.', 'error'); return; }
    if ($u['statut'] !== 'actif') {
        if ($u['statut'] === 'refuse') $msg = 'Compte refusé' . (!empty($u['motif_refus']) ? ' : ' . $u['motif_refus'] : '.');
        elseif ($u['statut'] === 'bloque') $msg = 'Votre compte est bloqué. Contactez l\'administrateur.';
        elseif ($u['statut'] === 'en_attente') $msg = 'Compte médecin en attente de validation par l\'administrateur.';
        else $msg = 'Votre compte est désactivé. Contactez l\'administrateur.';
        logoutUser($msg, 'error'); return;
    }
    $_SESSION['user'] = array_merge($_SESSION['user'], ['nom' => $u['nom'], 'prenom' => $u['prenom'],
        'pseudo' => $u['pseudo'], 'email' => $u['email'], 'role' => $u['role']]);
}
function isLogged(): bool { syncSessionUser(); return !empty($_SESSION['user']); }
function currentUser(): ?array { syncSessionUser(); return $_SESSION['user'] ?? null; }
// Classe CSS du <body> du front office (fond d'écran selon le rôle ; $extra = ex. 'profile')
function bodyClass(string $extra = ''): string {
    return trim('front ' . ((currentUser()['role'] ?? '') === 'medecin' ? 'role-medecin ' : '') . $extra);
}
function requireLogin(): void {
    if (!isLogged()) {
        if (empty($_SESSION['flash'])) flash('error', 'Veuillez vous connecter.');   // ne pas écraser « session expirée » / « compte bloqué »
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
    if (isLogged()) redirect($_SESSION['user']['role'] === 'admin' ? 'view/back/dashboard.php' : 'view/front/home.php');
}

// ---------- Les 6 modules du site (source unique : hub front, dashboard back, menus) ----------
function modules(): array {
    return [
        'meteo'      => ['titre' => 'Météo émotionnelle', 'desc' => 'Dis-nous comment tu te sens aujourd\'hui.',           'icone' => '01', 'roles' => ['utilisateur'],            'resp' => 'Khalil'],
        'safespace'  => ['titre' => '5 min de calme',       'desc' => 'Exercices de respiration et de relaxation guidés.',     'icone' => '02', 'roles' => ['utilisateur'],            'resp' => 'Sirine'],
        'addiction'  => ['titre' => 'Cycle invisible', 'desc' => 'Suivi d\'addiction : suis ton parcours et tes progrès, jour après jour.',    'icone' => '03', 'roles' => ['utilisateur'],            'resp' => 'Membre 3'],
        'rendezvous' => ['titre' => 'Rendez-vous',        'desc' => 'Prends rendez-vous et consulte un professionnel.',      'icone' => '04', 'roles' => ['utilisateur', 'medecin'], 'resp' => 'Molka'],
        'forum'      => ['titre' => 'Cercle d\'entraide',           'desc' => 'Écris, partage et soutiens la communauté.',             'icone' => '05', 'roles' => ['utilisateur', 'medecin'], 'resp' => 'Fatma'],
        'evenements' => ['titre' => 'Événements',         'desc' => 'Ateliers, groupes de parole et rencontres.',            'icone' => '06', 'roles' => ['utilisateur', 'medecin'], 'resp' => 'Mahdi'],
    ];
}
/** Page front d'un module : connecté + rôle autorisé */
function requireModuleAccess(string $key): void {
    requireLogin();
    $m = modules()[$key] ?? null;
    if (!$m || (!in_array($_SESSION['user']['role'], $m['roles'], true) && $_SESSION['user']['role'] !== 'admin')) {
        flash('error', 'Ce module n\'est pas accessible avec votre profil.'); redirect('view/front/home.php');
    }
}

// =====================================================================
//  ERREURS BASE DE DONNÉES : message propre, détails dans le log PHP
// =====================================================================
set_exception_handler(function (Throwable $e): void {
    error_log('TheQuietStorm: ' . $e->getMessage());
    http_response_code(500);
    die('Une erreur est survenue. Veuillez réessayer.');
});
