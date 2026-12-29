<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireModuleAccess('addiction');
addictionView('historique');

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Historique - The Quiet Storm</title>

    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css?v=6">
<link rel="stylesheet"
          href="<?= e(ADDICTION_BASE_URL) ?>/assets/css/addiction.css?v=3">

<link rel="stylesheet" href="<?= e(ADDICTION_BASE_URL) ?>/assets/css/integration-theme.css?v=1">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head>

<body class="front home addiction-page">

    <?php $icAction = 'historique'; include __DIR__ . '/../../_navigation.php'; ?>

    <main class="container">

        <section class="hero">

            <span class="subtitle">CYCLE INVISIBLE</span>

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