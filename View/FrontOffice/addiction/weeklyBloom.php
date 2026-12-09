<?php
require_once __DIR__ . '/../../../membre3_bootstrap.php';
requireLogin();

if (!isset($base, $totalSemaine, $totalPrecedente)) {
    redirect(BASE_URL . '/Controller/SuiviController.php?action=weeklyBloom');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>The Weekly Bloom</title>

    <link rel="stylesheet"
          href="<?= e(BASE_URL) ?>/assets/css/addiction.css?v=3">
</head>

<body>

<header class="navbar">

    <div class="brand">
        <h2>The Quiet Storm</h2>
        <p>Un esprit plus sain, un avenir plus lumineux.</p>
    </div>

    <nav>
        <a href="<?= e(BASE_URL) ?>/index.php">Accueil</a>

        <a href="<?= e($base) ?>?action=index">Mes suivis</a>

        <a href="<?= e($base) ?>?action=progression">Ma progression</a>

        <a href="<?= e($base) ?>?action=historique">Historique</a>

        <a href="<?= e($base) ?>?action=journal">Mon journal</a>

        <a href="<?= e($base) ?>?action=weeklyBloom"
           class="active">The Weekly Bloom</a>
    </nav>

</header>

<main class="container">

    <section class="hero">

        <span class="subtitle">MY WELLNESS MAGAZINE</span>

        <h1>The Weekly Bloom</h1>

        <p>Une semaine pour grandir, un instant pour se retrouver.</p>

        <p>
            Du <?= date('d/m/Y', strtotime($debutSemaine)) ?>
            au <?= date('d/m/Y', strtotime($finSemaine)) ?>
        </p>

    </section>

    <section class="stats-grid">

        <div class="stat-card">
            <span>Activités cette semaine</span>
            <h2><?= $totalSemaine ?></h2>
        </div>

        <div class="stat-card">
            <span>Activités la semaine précédente</span>
            <h2><?= $totalPrecedente ?></h2>
        </div>

        <div class="stat-card">
            <span>Mes objectifs personnels</span>
            <h2><?= count($progressions) ?></h2>
        </div>

    </section>

    <section class="content-card">

        <h2>Votre histoire continue...</h2>

        <p>Chaque accomplissement fait partie de votre évolution.</p>

        <br>

        <a class="btn-primary"
           href="<?= e($base) ?>?action=journal">
            Continuer mon parcours
        </a>

    </section>

</main>

<footer>
    <p>The Quiet Storm | ESPRIT</p>
</footer>

</body>
</html>