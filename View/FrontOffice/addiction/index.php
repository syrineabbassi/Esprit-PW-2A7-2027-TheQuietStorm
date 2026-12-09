<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireLogin();

$success = flash('success');
$errorMessage = flash('error');

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Suivi d'addiction - The Quiet Storm</title>

    <link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/addiction.css?v=3">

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

            <a href="<?= e($base) ?>?action=index"
               class="active">
                Mes suivis
            </a>

            <a href="<?= e($base) ?>?action=progression">
                Ma progression
            </a>

            <a href="<?= e($base) ?>?action=historique">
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

            <h1>Suivi d'addiction</h1>

            <p>
                Chaque petit pas compte.
                Avancez à votre rythme et suivez votre évolution.
            </p>

            <a class="btn-primary"
               href="<?= e($base) ?>?action=ajouter">

                + Ajouter un suivi

            </a>

            <a class="btn-secondary"
               href="<?= e($base) ?>?action=progression">

                Définir un objectif

            </a>

        </section>


        <?php if ($success): ?>

            <div class="alert-success" role="status">
                <?= e($success) ?>
            </div>

        <?php endif; ?>


        <?php if ($errorMessage): ?>

            <div class="alert-error" role="alert">
                <?= e($errorMessage) ?>
            </div>

        <?php endif; ?>


        <section class="stats-grid">

            <div class="stat-card">

                <span>Mes objectifs</span>

                <h2><?= count($progressions) ?></h2>

            </div>

            <div class="stat-card">

                <span>Mes suivis</span>

                <h2><?= count($suivis) ?></h2>

            </div>

            <div class="stat-card">

                <span>Mon parcours</span>

                <h2>Un pas à la fois</h2>

            </div>

        </section>


        <section class="content-card">

            <h2>Mes suivis personnels</h2>

            <?php if (empty($suivis)): ?>

                <div class="empty-state">

                    <h3>Aucun suivi enregistré</h3>

                    <p>
                        Commencez votre parcours en définissant
                        un objectif personnel et en ajoutant
                        votre premier suivi.
                    </p>

                    <a class="btn-primary"
                       href="<?= e($base) ?>?action=progression">

                        Commencer mon parcours

                    </a>

                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table>

                        <thead>

                            <tr>
                                <th>Date</th>
                                <th>Activité</th>
                                <th>Objectif</th>
                                <th>Description</th>
                                <th>Ressenti</th>
                                <th>Actions</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach ($suivis as $suivi): ?>

                            <tr>

                                <td>
                                    <?= e($suivi['date_activite']) ?>
                                </td>

                                <td>
                                    <?= e($suivi['type_activite']) ?>
                                </td>

                                <td>
                                    <?= e($suivi['objectif_personnel']) ?>
                                </td>

                                <td>
                                    <?= e($suivi['description']) ?>
                                </td>

                                <td>
                                    <?= e($suivi['ressenti']) ?>
                                </td>

                                <td class="actions">

                                    <a class="btn-edit"
                                       href="<?= e($base) ?>?action=modifier&id=<?= (int) $suivi['id_suivi'] ?>">

                                        Modifier

                                    </a>

                                    <form method="POST"
                                          action="<?= e($base) ?>?action=supprimer"
                                          data-confirm="Voulez-vous supprimer ce suivi ?">

                                        <?= csrfField() ?>

                                        <input type="hidden"
                                               name="id_suivi"
                                               value="<?= (int) $suivi['id_suivi'] ?>">

                                        <button type="submit"
                                                class="btn-delete">

                                            Supprimer

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </section>

    </main>


    <footer>

        <p>The Quiet Storm | ESPRIT</p>

    </footer>

<script src="<?= e(BASE_URL) ?>/assets/js/membre3-confirm.js"></script>
</body>

</html>