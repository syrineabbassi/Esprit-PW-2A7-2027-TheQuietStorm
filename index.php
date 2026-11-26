<?php
// Page d'accueil du projet : redirige vers la bonne page
require_once __DIR__ . '/session.php';

if (!estConnecte()) {
    header('Location: View/FrontOffice/login.php');
} elseif ($_SESSION['role'] === 'admin') {
    header('Location: View/BackOffice/dashboard.php');
} else {
    header('Location: View/FrontOffice/accueil.php');
}
exit;
