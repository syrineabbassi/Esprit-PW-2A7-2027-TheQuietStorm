<?php
// Déconnexion (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/UserC.php';

(new UserC())->logout();

session_start();   // nouvelle session vide, juste pour afficher le message
setFlash('success', 'Vous êtes déconnecté(e).');
header('Location: login.php');
exit;
