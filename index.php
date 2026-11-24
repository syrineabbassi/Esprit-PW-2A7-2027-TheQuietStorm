<?php
/**
 * index.php : point d'entrée unique de l'application.
 * Circuit : navigateur -> index.php?action=... -> Contrôleur -> Vue
 */
declare(strict_types=1);

// --------------------------------------------------------------------
// 1. Configuration sécurisée de la session (TOUJOURS avant session_start)
// --------------------------------------------------------------------
ini_set('session.use_strict_mode', '1');    // refuse les ID de session inventés
ini_set('session.cookie_httponly', '1');    // cookie invisible pour JavaScript (XSS)
ini_set('session.cookie_samesite', 'Lax');  // limite le CSRF
// ini_set('session.cookie_secure', '1');   // à activer si le site est en HTTPS
session_start();

// --------------------------------------------------------------------
// 2. Expiration de la session après 30 minutes d'inactivité
// --------------------------------------------------------------------
$sessionLifetime = 1800; // 30 minutes (mettre 60 pour tester)
if (isset($_SESSION['user_id'], $_SESSION['last_activity'])
    && (time() - $_SESSION['last_activity'] > $sessionLifetime)) {
    $_SESSION = [];
    session_destroy();
    session_start();
    $_SESSION['flash'] = ['type' => 'error', 'message' => 'Session expirée après 30 minutes d’inactivité. Reconnectez-vous.'];
}
if (isset($_SESSION['user_id'])) {
    $_SESSION['last_activity'] = time();
}

// --------------------------------------------------------------------
// 3. En-têtes HTTP de sécurité
// --------------------------------------------------------------------
header('X-Frame-Options: DENY');                      // anti clickjacking
header('X-Content-Type-Options: nosniff');            // pas de MIME-sniffing
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:");

// --------------------------------------------------------------------
// 4. Contrôleurs
// --------------------------------------------------------------------
require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/CategorieController.php';
require_once __DIR__ . '/controller/ExerciceController.php';

$authController      = new AuthController();
$categorieController = new CategorieController();
$exerciceController  = new ExerciceController();

/** Affiche une vue en lui passant ses variables + le jeton CSRF + le message flash. */
function render(string $view, array $data = []): void
{
    extract($data);
    $csrfToken = AuthController::getCsrfToken();
    $flash     = AuthController::getFlash();
    $me        = AuthController::isAuthenticated()
        ? ['pseudo' => $_SESSION['pseudo'] ?? '', 'role' => $_SESSION['role'] ?? '']
        : null;
    require __DIR__ . '/view/' . $view . '.php';
}

/** Redirige vers une action. */
function go(string $action): void
{
    header('Location: index.php?action=' . $action);
    exit;
}

/** Chaque POST doit être une requête POST avec un jeton CSRF valide. */
function requirePostWithCsrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Méthode non autorisée.');
    }
    if (!AuthController::verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        http_response_code(400);
        die('Jeton de sécurité invalide. Rechargez la page et réessayez.');
    }
}

// --------------------------------------------------------------------
// 5. Routage
// --------------------------------------------------------------------
$action = $_GET['action'] ?? 'home';

switch ($action) {

    // ---------------- HOME ----------------
    case 'home':
        if (AuthController::isAuthenticated()) {
            go(($_SESSION['role'] ?? '') === 'admin' ? 'admin' : 'dashboard');
        }
        go('login');
        break;

    // ================================================================
    // CONNEXION / DÉCONNEXION (Sirine)
    // ================================================================

    // ---------------- LOGIN ----------------
    case 'login':
        if (AuthController::isAuthenticated()) {
            go('home');
        }
        $errors = [];
        $email  = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $authController->login($_POST);
            if (empty($errors)) {
                go(($_SESSION['role'] ?? '') === 'admin' ? 'admin' : 'dashboard');
            }
            $email = (string) ($_POST['email'] ?? '');
        }
        render('front/login', ['errors' => $errors, 'email' => $email]);
        break;

    // ---------------- LOGOUT ----------------
    case 'logout':
        $authController->logout();
        go('login');
        break;

    // ---------------- FRONT OFFICE (utilisateur connecté) ----------------
    case 'dashboard':
        AuthController::requireAuth();
        render('front/user_space');
        break;

    // ---------------- BACK OFFICE (admin uniquement) ----------------
    case 'admin':
        AuthController::requireRole('admin');
        render('back/admin_space', [
            'stats'    => $authController->getLoginStats(),
            'nbExos'   => $exerciceController->countAll(),
            'nbLocked' => count($authController->getLockedAccounts()),
        ]);
        break;

    // ---------------- JOURNAL DES CONNEXIONS ----------------
    case 'login_log':
        AuthController::requireRole('admin');
        $filtres = [
            'succes' => (string) ($_GET['succes'] ?? ''),
            'email'  => trim((string) ($_GET['email'] ?? '')),
            'date'   => (string) ($_GET['date'] ?? ''),
        ];
        render('back/login_log', [
            'filtres' => $filtres,
            'logs'    => $authController->getLoginLogs($filtres),
            'locked'  => $authController->getLockedAccounts(),
            'stats'   => $authController->getLoginStats(),
        ]);
        break;

    // ---------------- DÉVERROUILLER UN COMPTE ----------------
    case 'unlock':
        AuthController::requireRole('admin');
        requirePostWithCsrf();
        if ($authController->unlock((int) ($_POST['id_user'] ?? 0))) {
            AuthController::setFlash('success', 'Le compte est déverrouillé.');
        } else {
            AuthController::setFlash('error', 'Utilisateur introuvable.');
        }
        go('login_log');
        break;

    // ================================================================
    // MODULE 5 MINUTES SAFE SPACE : FRONT OFFICE (Sirine)
    // ================================================================

    // ---------------- CATALOGUE ----------------
    case 'safespace':
        AuthController::requireAuth();
        $filtres = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'categorie' => (int) ($_GET['categorie'] ?? 0),
            'niveau'    => (string) ($_GET['niveau'] ?? ''),
            'duree_max' => (int) ($_GET['duree_max'] ?? 0),
        ];
        render('front/safespace/list', [
            'filtres'    => $filtres,
            'exercices'  => $exerciceController->search($filtres),
            'categories' => $categorieController->getAll(),
        ]);
        break;

    // ---------------- DÉTAIL + MINUTEUR ----------------
    case 'exercice':
        AuthController::requireAuth();
        $exercice = $exerciceController->findById((int) ($_GET['id'] ?? 0));
        if (!$exercice) {
            AuthController::setFlash('error', 'Exercice introuvable.');
            go('safespace');
        }
        render('front/safespace/detail', ['exercice' => $exercice]);
        break;

    // ================================================================
    // MODULE 5 MINUTES SAFE SPACE : BACK OFFICE (Sirine)
    // ================================================================

    // ---------------- CATÉGORIES : liste + formulaire ----------------
    case 'admin_categories':
        AuthController::requireRole('admin');
        $editing = isset($_GET['edit']) ? $categorieController->findById((int) $_GET['edit']) : null;
        render('back/safespace/categories', [
            'categories' => $categorieController->getAll(),
            'editing'    => $editing,
            'errors'     => [],
            'old'        => [],
        ]);
        break;

    case 'categorie_add':
    case 'categorie_edit':
        AuthController::requireRole('admin');
        requirePostWithCsrf();
        $id     = (int) ($_POST['id_categorie'] ?? 0);
        $errors = $action === 'categorie_add'
            ? $categorieController->add($_POST)
            : $categorieController->update($id, $_POST);
        if (empty($errors)) {
            AuthController::setFlash('success', $action === 'categorie_add' ? 'Catégorie ajoutée.' : 'Catégorie modifiée.');
            go('admin_categories');
        }
        // Erreurs : on réaffiche le formulaire avec les valeurs saisies
        render('back/safespace/categories', [
            'categories' => $categorieController->getAll(),
            'editing'    => $action === 'categorie_edit' ? $categorieController->findById($id) : null,
            'errors'     => $errors,
            'old'        => $_POST,
        ]);
        break;

    case 'categorie_delete':
        AuthController::requireRole('admin');
        requirePostWithCsrf();
        if ($categorieController->delete((int) ($_POST['id_categorie'] ?? 0))) {
            AuthController::setFlash('success', 'Catégorie supprimée (avec ses exercices).');
        } else {
            AuthController::setFlash('error', 'Catégorie introuvable.');
        }
        go('admin_categories');
        break;

    // ---------------- EXERCICES : liste ----------------
    case 'admin_exercices':
        AuthController::requireRole('admin');
        $filtres = [
            'q'         => trim((string) ($_GET['q'] ?? '')),
            'categorie' => (int) ($_GET['categorie'] ?? 0),
            'niveau'    => (string) ($_GET['niveau'] ?? ''),
            'tri'       => (string) ($_GET['tri'] ?? ''),
        ];
        render('back/safespace/exercices', [
            'filtres'    => $filtres,
            'exercices'  => $exerciceController->search($filtres),
            'categories' => $categorieController->getAll(),
            'stats'      => $exerciceController->statsParCategorie(),
        ]);
        break;

    // ---------------- EXERCICES : formulaire (ajout ou modification) ----------------
    case 'exercice_form':
        AuthController::requireRole('admin');
        $editing = null;
        if (isset($_GET['id'])) {
            $editing = $exerciceController->findById((int) $_GET['id']);
            if (!$editing) {
                AuthController::setFlash('error', 'Exercice introuvable.');
                go('admin_exercices');
            }
        }
        render('back/safespace/exercice_form', [
            'editing'    => $editing,
            'categories' => $categorieController->getAll(),
            'errors'     => [],
            'old'        => [],
        ]);
        break;

    case 'exercice_add':
    case 'exercice_edit':
        AuthController::requireRole('admin');
        requirePostWithCsrf();
        $id     = (int) ($_POST['id_exercice'] ?? 0);
        $file   = $_FILES['image'] ?? null;
        $errors = $action === 'exercice_add'
            ? $exerciceController->add($_POST, $file)
            : $exerciceController->update($id, $_POST, $file);
        if (empty($errors)) {
            AuthController::setFlash('success', $action === 'exercice_add' ? 'Exercice ajouté.' : 'Exercice modifié.');
            go('admin_exercices');
        }
        render('back/safespace/exercice_form', [
            'editing'    => $action === 'exercice_edit' ? $exerciceController->findById($id) : null,
            'categories' => $categorieController->getAll(),
            'errors'     => $errors,
            'old'        => $_POST,
        ]);
        break;

    case 'exercice_delete':
        AuthController::requireRole('admin');
        requirePostWithCsrf();
        if ($exerciceController->delete((int) ($_POST['id_exercice'] ?? 0))) {
            AuthController::setFlash('success', 'Exercice supprimé.');
        } else {
            AuthController::setFlash('error', 'Exercice introuvable.');
        }
        go('admin_exercices');
        break;

    // ---------------- 404 ----------------
    default:
        http_response_code(404);
        echo '404 - Page not found';
        break;
}
