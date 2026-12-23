<?php
require_once __DIR__ . '/../../config.php';

define('TEAM_MODULE', 'sponsor');
define('TEAM_MODULE_URL', BASE_URL . '/modules/sponsor');

function db(): PDO {
    return config::getConnexion();
}

function url(string $path): string {
    if (TEAM_MODULE === 'meteo' && preg_match(
        '~^assets/uploads/meteo/([a-f0-9]{32}\.(jpg|png|webp))$~D',
        $path,
        $match
    )) {
        return TEAM_MODULE_URL . '/image.php?file=' . rawurlencode($match[1]);
    }

    return TEAM_MODULE_URL . '/' . ltrim($path, '/');
}

function moduleRedirect(string $url): never {
    if (!str_starts_with($url, BASE_URL . '/')) {
        http_response_code(400);
        exit('Redirection invalide.');
    }

    redirect(substr($url, strlen(BASE_URL) + 1));
}