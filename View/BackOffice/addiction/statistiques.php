<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireAdmin();

$totalSuivis = (int) $stats['total_suivis'];
$totalUtilisateurs = (int) $stats['total_utilisateurs'];
$totalProgressions = (int) $stats['total_progressions'];

$moyenne = $totalUtilisateurs > 0
    ? round($totalSuivis / $totalUtilisateurs, 2)
    : 0;

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Statistiques - Invisible Cycle</title>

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

            <a href="<?= e($base) ?>?action=admin">
                Suivi d'addiction
            </a>

            <a href="<?= e($base) ?>?action=statistiques"
               class="active">
                Statistiques
            </a>

        </nav>

    </header>

    <main class="container">

        <section class="hero">

            <span class="subtitle">INVISIBLE CYCLE</span>

            <h1>Statistiques du module</h1>

            <p>
                Analysez les indicateurs globaux
                du suivi d'addiction.
            </p>

        </section>

        <section class="stats-grid">

            <div class="stat-card">

                <span>Nombre total de suivis</span>

                <h2><?= $totalSuivis ?></h2>

            </div>

            <div class="stat-card">

                <span>Utilisateurs ayant un suivi</span>

                <h2><?= $totalUtilisateurs ?></h2>

            </div>

            <div class="stat-card">

                <span>Objectifs avec un suivi</span>

                <h2><?= $totalProgressions ?></h2>

            </div>

        </section>

        <section class="content-card">

            <h2>Indicateurs de participation</h2>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>Indicateur</th>
                            <th>Valeur</th>
                        </tr>

                    </thead>

                    <tbody>

                        <tr>

                            <td>Nombre total de suivis</td>

                            <td><?= $totalSuivis ?></td>

                        </tr>

                        <tr>

                            <td>Utilisateurs ayant un suivi</td>

                            <td><?= $totalUtilisateurs ?></td>

                        </tr>

                        <tr>

                            <td>Objectifs avec un suivi</td>

                            <td><?= $totalProgressions ?></td>

                        </tr>

                        <tr>

                            <td>Moyenne de suivis par utilisateur participant</td>

                            <td><?= e($moyenne) ?></td>

                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="information">

                Les statistiques sont calculées
                automatiquement à partir des données
                enregistrées dans MySQL.

                Les informations personnelles et les
                ressentis des utilisateurs ne sont
                pas affichés.

            </div>

        </section>

        <a class="btn-secondary"
           href="<?= e($base) ?>?action=admin">

            Retour au tableau de bord

        </a>

    </main>

    <footer>

        <p>The Quiet Storm | ESPRIT — Administration</p>

    </footer>

</body>

</html>