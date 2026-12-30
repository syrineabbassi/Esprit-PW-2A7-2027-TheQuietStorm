<?php $me = currentUser(); $message = getFlash(); ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($title ?? 'Sponsors et événements') ?> · The Quiet Storm</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/complete.css')) ?>">
    <link rel="stylesheet" href="<?= e(url('assets/css/sponsor.css')) ?>">
</head>
<body>
<header class="site-header">
    <a class="logo" href="<?= e(url('index.php')) ?>">THE QUIET STORM · SPONSORS</a>
    <nav aria-label="Navigation">
        <?php if ($me): ?>
            <a href="<?= e(url('Controller/EvenementController.php')) ?>">Catalogue</a>
            <a href="<?= e(url('Controller/EvenementController.php?action=mine')) ?>">Mes événements</a>
            <a href="<?= e(url('Controller/EvenementController.php?action=registrations')) ?>">Mes inscriptions</a>
            <a href="<?= e(url('Controller/SponsorController.php')) ?>">Mes sponsors</a>
            <?php if ($me['role'] === 'admin'): ?>
                <span class="nav-sep">|</span>
                <a href="<?= e(url('Controller/EvenementController.php?space=back')) ?>">Back Office · Événements</a>
                <a href="<?= e(url('Controller/SponsorController.php?space=back')) ?>">Back Office · Sponsors</a>
            <?php endif; ?>
            <form method="post" action="<?= e(url('Controller/AuthController.php?action=logout')) ?>">
                <?= csrfField() ?><button class="btn btn-small">Déconnexion</button>
            </form>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
    <h1><?= e($title ?? 'Sponsors et événements') ?></h1>
    <?php if ($message): ?>
        <p class="flash flash-<?= e($message['type']) ?>" role="status"><?= e($message['msg']) ?></p>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="flash flash-error" role="alert"><ul>
            <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul></div>
    <?php endif; ?>
