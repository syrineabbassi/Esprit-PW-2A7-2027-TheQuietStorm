<?php
// Routeur du serveur de développement PHP (php -S) : cache les dossiers et fichiers internes.
$p = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');
if (preg_match('~^/(database|Model|helpers|storage)(/|$)|^/(config|bootstrap|install|router)\.php$|(^|/)\.~i', $p)) {
    http_response_code(404);
    exit;
}
return false;
