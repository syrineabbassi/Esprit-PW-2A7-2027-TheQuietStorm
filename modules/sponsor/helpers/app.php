<?php
// Petites fonctions utilisées par tous les contrôleurs.
require_once __DIR__ . '/../bootstrap.php';

/** Lit un champ texte envoyé en POST (nettoyé des espaces). */
function postText(string $name): string
{
    return is_string($_POST[$name] ?? null) ? trim($_POST[$name]) : '';
}

/** Lit un entier envoyé en POST (0 si invalide). */
function postId(string $name = 'id'): int
{
    return max(0, (int) filter_var($_POST[$name] ?? 0, FILTER_VALIDATE_INT));
}

/** Refuse tout ce qui n'est pas POST et vérifie le jeton CSRF (suppressions, actions sensibles). */
function postOnly(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('POST requis.');
    }
    checkCsrf();
}

/** Affiche une vue entre l'en-tête et le pied de page communs (le template partagé). */
function renderApp(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    define('TEAM_MODULE_RENDER', true);
    require __DIR__ . '/../View/partials/header.php';
    require __DIR__ . '/../View/' . $view;
    require __DIR__ . '/../View/partials/footer.php';
}

/** Erreur HTTP simple. */
function fail(int $code, string $message): void
{
    http_response_code($code);
    exit($message);
}

/** Convertit « 2026-12-24T18:30 » (datetime-local) en DATETIME MySQL. Retourne '' si invalide. */
function fromInputDate(string $v): string
{
    return preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $v) ? str_replace('T', ' ', $v) . ':00' : '';
}

/** Convertit un DATETIME MySQL en valeur pour un champ datetime-local. */
function toInputDate(string $v): string
{
    $t = strtotime($v);
    return $t ? date('Y-m-d\TH:i', $t) : '';
}
