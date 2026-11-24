<?php
/**
 * view/front/layout.php : habillage commun du front office.
 * Attend : $title, $content, $flash, $me, (optionnel) $scripts
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'The Quiet Storm', ENT_QUOTES, 'UTF-8') ?> · The Quiet Storm</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/safespace.css">
</head>
<body class="front">
<header class="site-header">
    <a class="logo" href="index.php">THE QUIET <span>STORM</span></a>
    <nav>
        <?php if ($me): ?>
            <a href="index.php?action=dashboard">Accueil</a>
            <a href="index.php?action=safespace">5 min Safe Space</a>
            <?php if ($me['role'] === 'admin'): ?>
                <a href="index.php?action=admin">Back office</a>
            <?php endif; ?>
            <span class="who">Bonjour, <?= htmlspecialchars($me['pseudo'], ENT_QUOTES, 'UTF-8') ?></span>
            <a class="btn btn-small" href="index.php?action=logout">Déconnexion</a>
        <?php else: ?>
            <a href="index.php?action=login">Connexion</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <?php if (!empty($flash)): ?>
        <div class="flash flash-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?= $content ?>
</main>

<footer class="site-footer">
    <p>Un esprit plus sain, un avenir plus lumineux.</p>
    <p class="small">The Quiet Storm est un outil d’information. Il ne remplace pas un professionnel de santé.</p>
</footer>
<script src="assets/js/validation.js"></script>
<?php foreach (($scripts ?? []) as $script): ?>
    <script src="assets/js/<?= htmlspecialchars($script, ENT_QUOTES, 'UTF-8') ?>"></script>
<?php endforeach; ?>
</body>
</html>
