<?php
/**
 * view/back/_nav.php : en-tête + menu latéral du back office.
 * Responsable : Fatma (version de départ). Chacun ajoute seulement SON lien.
 * Variables attendues : $title, $active
 */
require_once __DIR__ . '/../../config.php';
requireAdmin();
$me = currentUser();
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Back office') ?> · Back office</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/safespace.css">
</head>
<body class="back">
<aside class="sidebar">
    <div class="logo">THE QUIET <span>STORM</span></div>
    <p class="tag">BACK OFFICE</p>
    <nav>
        <a class="<?= $active === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/view/back/dashboard.php">Tableau de bord</a>
        <p class="nav-title">Utilisateurs</p>
        <!-- Fatma : lien vers users.php -->
        <a class="<?= $active === 'login_log' ? 'active' : '' ?>" href="<?= BASE_URL ?>/view/back/login_log.php">Journal des connexions</a>
        <p class="nav-title">5 min Safe Space</p>
        <a class="<?= $active === 'categories' ? 'active' : '' ?>" href="<?= BASE_URL ?>/view/back/safespace/categories.php">Catégories</a>
        <a class="<?= $active === 'exercices' ? 'active' : '' ?>" href="<?= BASE_URL ?>/view/back/safespace/exercices.php">Exercices</a>
    </nav>
    <div class="sidebar-foot">
        <span><?= e($me['pseudo']) ?> (admin)</span>
        <a href="<?= BASE_URL ?>/view/front/home.php">Voir le site</a>
        <a href="<?= BASE_URL ?>/controller/AuthController.php?action=logout">Déconnexion</a>
    </div>
</aside>
<main class="admin-main">
    <h1 class="admin-title"><?= e($title ?? '') ?></h1>
    <?php showFlash(); ?>
