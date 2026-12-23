<?php
// Point d'entrée de compatibilité : l'implémentation complète est dans modules/addiction.
require_once __DIR__ . '/../config.php';
requireModuleAccess('addiction');
$action = $_GET['action'] ?? 'index';
if (!is_string($action)) { http_response_code(400); exit('Action invalide.'); }
if (strpos($action, 'admin') === 0 || $action === 'statistiques') requireAdmin();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    exit('Utilisez le contrôleur du module.');
}
redirect('modules/addiction/Controller/SuiviController.php?' . http_build_query($_GET));
