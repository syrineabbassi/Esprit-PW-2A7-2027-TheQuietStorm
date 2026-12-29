<?php require_once __DIR__ . '/config.php';
if (isLogged()) redirectIfLogged(); else redirect('view/front/accueil.php');
