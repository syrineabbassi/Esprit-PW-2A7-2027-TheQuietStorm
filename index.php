<?php
/**
 * index.php : point d'entrée.
 * Admin -> back office, utilisateur connecté -> front office, sinon -> connexion.
 */
require_once __DIR__ . '/config.php';

$user = currentUser();
if (!$user) {
    redirect('view/front/login.php');
}
redirect($user['role'] === 'admin' ? 'view/back/dashboard.php' : 'view/front/home.php');
