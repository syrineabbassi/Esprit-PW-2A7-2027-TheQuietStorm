<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireLogin();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Historique - The Quiet Storm</title>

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

            <a href="<?= e(BASE_URL) ?>/index.php">
                Accueil
            </a>

            <a href="<?= e($base) ?>?action=index">
                Mes suivis
            </a>

            <a href="<?= e($base) ?>?action=progression">
                Ma progression
            </a>

            <a href="<?= e($base) ?>?action=historique"
               class="active">
                Historique
            </a>
            <a href="<?= e($base) ?>?action=journal">
    Mon journal
</a>

        </nav>

    </header>

    <main class="container">

        <section class="hero">

            <span class="subtitle">INVISIBLE CYCLE</span>

            <h1>Mon historique</h1>

            <p>
                Retrouvez vos activités et observez
                votre évolution au fil du temps.
            </p>

        </section>

        <section class="content-card">

            <h2>Historique de mes suivis</h2>

            <p class="description">

                Nombre total de suivis :
                <strong><?= count($suivis) ?></strong>

            </p>

            <?php if (empty($suivis)): ?>

                <div class="empty-state">

                    <h3>Aucun suivi dans votre historique</h3>

                    <p>
                        Vos activités enregistrées
                        apparaîtront ici.
                    </p>

                    <a class="btn-primary"
                       href="<?= e($base) ?>?action=ajouter">

                        Ajouter un suivi

                    </a>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table>

                        <thead>

                            <tr>

                                <th>Date</th>
                                <th>Objectif personnel</th>
                                <th>Activité</th>
                                <th>Description</th>
                                <th>Ressenti</th>

                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($suivis as $s): ?>

                                <tr>

                                    <td>
                                        <?= e($s['date_activite']) ?>
                                    </td>

                                    <td>
                                        <?= e($s['objectif_personnel']) ?>
                                    </td>

                                    <td>
                                        <?= e($s['type_activite']) ?>
                                    </td>

                                    <td>
                                        <?= e($s['description']) ?>
                                    </td>

                                    <td>
                                        <?= e($s['ressenti']) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

        <a class="btn-secondary"
           href="<?= e($base) ?>?action=index">

            Retour à mes suivis

        </a>

    </main>

    <footer>

        <p>The Quiet Storm | ESPRIT</p>

    </footer>

</body>

</html>