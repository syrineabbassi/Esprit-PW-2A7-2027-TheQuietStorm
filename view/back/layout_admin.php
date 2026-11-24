<?php
/**
 * view/back/layout_admin.php : habillage du back office (visuellement différent du front).
 * Attend : $title, $content, $flash, $me, $activePage
 */
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Back office', ENT_QUOTES, 'UTF-8') ?> · Back office</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/safespace.css">
</head>
<body class="back">
<aside class="sidebar">
    <div class="logo">THE QUIET <span>STORM</span></div>
    <p class="tag">BACK OFFICE</p>
    <nav>
        <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>" href="index.php?action=admin">Tableau de bord</a>

        <p class="nav-title">Utilisateurs</p>
        <a class="<?= $activePage === 'login_log' ? 'active' : '' ?>" href="index.php?action=login_log">Journal des connexions</a>

        <p class="nav-title">5 min Safe Space</p>
        <a class="<?= $activePage === 'categories' ? 'active' : '' ?>" href="index.php?action=admin_categories">Catégories</a>
        <a class="<?= $activePage === 'exercices' ? 'active' : '' ?>" href="index.php?action=admin_exercices">Exercices</a>
    </nav>
    <div class="sidebar-foot">
        <span><?= htmlspecialchars($me['pseudo'], ENT_QUOTES, 'UTF-8') ?> (admin)</span>
        <a href="index.php?action=dashboard">Voir le site</a>
        <a href="index.php?action=logout">Déconnexion</a>
    </div>
</aside>

<main class="admin-main">
    <h1 class="admin-title"><?= htmlspecialchars($title ?? '', ENT_QUOTES, 'UTF-8') ?></h1>

    <?php if (!empty($flash)): ?>
        <div class="flash flash-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>
<script src="assets/js/validation.js"></script>
</body>
</html>
