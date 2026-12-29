<?php
require_once __DIR__ . '/config.php';
requireModuleAccess('meteo');

$file = $_GET['file'] ?? '';

if (!is_string($file) || !preg_match('~^[a-f0-9]{32}\.(jpg|png|webp)$~D', $file, $parts)) {
    http_response_code(404);
    exit;
}

$uid = (int) currentUser()['id'];

$q = db()->prepare('SELECT 1 FROM meteo_scenario WHERE image=? AND (owner_id IS NULL OR owner_id=? OR (?=1 AND EXISTS (SELECT 1 FROM meteo_proposition p WHERE p.id_scenario=meteo_scenario.id_scenario AND p.statut="en_attente"))) LIMIT 1');
$q->execute(['assets/uploads/meteo/' . $file, $uid, (int)(currentUser()['role'] === 'admin')]);

$path = __DIR__ . '/assets/uploads/meteo/' . $file;

if (!$q->fetchColumn() || !is_file($path)) {
    http_response_code(404);
    exit;
}

$types = [
    'jpg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp'
];

header('Content-Type: ' . $types[$parts[1]]);
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');

readfile($path);