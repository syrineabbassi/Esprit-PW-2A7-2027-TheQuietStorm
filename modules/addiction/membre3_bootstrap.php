<?php
// Adaptation de la couche d'entrée membre 3 à l'application collective.
require_once __DIR__ . '/config.php';

define('ADDICTION_BASE_URL', BASE_URL . '/modules/addiction');

// La fonction flash() commune reste chargée de créer les messages.
function addictionFlash(string $type): ?string
{
    $message = $_SESSION['flash'] ?? null;
    if (!is_array($message) || ($message['type'] ?? '') !== $type) {
        return null;
    }
    unset($_SESSION['flash']);
    return $message['msg'] ?? null;
}

// Les URL du module comprennent déjà BASE_URL, la fonction commune non.
function addictionRedirect(string $url): never
{
    $prefixe = BASE_URL . '/';
    if (!str_starts_with($url, $prefixe)) {
        http_response_code(400);
        exit('Redirection invalide.');
    }
    redirect(substr($url, strlen($prefixe)));
}

// Un accès direct aux vues est redirigé vers leur contrôleur.
function addictionView(string $action): void
{
    if (!defined('ADDICTION_CONTROLLER')) {
        addictionRedirect(ADDICTION_BASE_URL . '/Controller/SuiviController.php?action=' . rawurlencode($action));
    }
}
