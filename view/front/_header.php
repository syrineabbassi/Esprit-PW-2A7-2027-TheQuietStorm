<?php
/**
 * view/front/_header.php : en-tête du front office.
 * Responsable : Fatma (version de départ pour pouvoir tester).
 * Variable attendue : $title
 */
require_once __DIR__ . '/../../config.php';
$me = currentUser();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'The Quiet Storm') ?> · The Quiet Storm</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/safespace.css">
</head>
<body class="front">
<header class="site-header">
    <a class="logo" href="<?= BASE_URL ?>/index.php">THE QUIET <span>STORM</span></a>
    <nav>
        <?php if ($me): ?>
            <a href="<?= BASE_URL ?>/view/front/home.php">Accueil</a>
            <a href="<?= BASE_URL ?>/view/front/safespace/index.php">5 min Safe Space</a>
            <?php if ($me['role'] === 'admin'): ?>
                <a href="<?= BASE_URL ?>/view/back/dashboard.php">Back office</a>
            <?php endif; ?>
            <span class="who">Bonjour, <?= e($me['pseudo']) ?></span>
            <a class="btn btn-small" href="<?= BASE_URL ?>/controller/AuthController.php?action=logout">Déconnexion</a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/view/front/login.php">Connexion</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php showFlash(); ?>
