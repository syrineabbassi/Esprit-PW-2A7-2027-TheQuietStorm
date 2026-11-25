<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireAdmin();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Administration Invisible Cycle</title>

    <link rel="stylesheet"
          href="<?= e(BASE_URL) ?>/assets/css/addiction.css?v=3">

</head>

<body>

    <header class="navbar">

        <div class="brand">

            <h2>The Quiet Storm</h2>

            <p>Espace administration</p>

        </div>

        <nav>

            <a href="<?= e(BASE_URL) ?>/index.php">
                Accueil
            </a>

            <a href="<?= e(BASE_URL) ?>/Controller/UserController.php?action=users">
                Utilisateurs
            </a>

            <a href="<?= e($base) ?>?action=admin"
               class="active">
                Suivi d'addiction
            </a>

            <a href="<?= e($base) ?>?action=statistiques">
                Statistiques
            </a>

        </nav>

    </header>

    <main class="container">

        <section class="hero">

            <span class="subtitle">INVISIBLE CYCLE</span>

            <h1>Administration du suivi d'addiction</h1>

            <p>
                Consultez les indicateurs globaux
                du module Invisible Cycle.
            </p>

            <a class="btn-primary"
               href="<?= e($base) ?>?action=statistiques">

                Consulter les statistiques

            </a>

        </section>

        <section class="stats-grid">

            <div class="stat-card">

                <span>Utilisateurs ayant un suivi</span>

                <h2>
                    <?= (int) $stats['total_utilisateurs'] ?>
                </h2>

            </div>

            <div class="stat-card">

                <span>Nombre total de suivis</span>

                <h2>
                    <?= (int) $stats['total_suivis'] ?>
                </h2>

            </div>

            <div class="stat-card">

                <span>Objectifs avec un suivi</span>

                <h2>
                    <?= (int) $stats['total_progressions'] ?>
                </h2>

            </div>

        </section>

        <section class="content-card">

            <h2>Gestion du module Invisible Cycle</h2>

            <div class="information">

                Cet espace permet de consulter
                les statistiques générales du module,
                tout en respectant la confidentialité
                des données personnelles des utilisateurs.

            </div>

            <a class="btn-primary"
               href="<?= e($base) ?>?action=statistiques">

                Voir les statistiques détaillées

            </a>

            <a class="btn-secondary"
               href="<?= e(BASE_URL) ?>/index.php">

                Retour à l'accueil

            </a>

        </section>

    </main>

    <footer>

        <p>The Quiet Storm | ESPRIT — Administration</p>

    </footer>

</body>

</html>