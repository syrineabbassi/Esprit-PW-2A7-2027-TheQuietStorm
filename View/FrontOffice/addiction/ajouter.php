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

    <title>Ajouter un suivi - The Quiet Storm</title>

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

        <section class="form-card">

            <span class="subtitle">INVISIBLE CYCLE</span>

            <h1>Ajouter un suivi</h1>

            <p class="description">
                Prenez un moment pour noter vos efforts,
                vos ressentis et votre évolution.
            </p>


            <?php if (!empty($error)): ?>

                <div class="alert-error" role="alert">

                    <?= e($error) ?>

                </div>

            <?php endif; ?>


            <?php if (empty($progressions)): ?>

                <div class="empty-state">

                    <h3>Aucun objectif personnel</h3>

                    <p>
                        Vous devez définir un objectif
                        avant d'ajouter un suivi.
                    </p>

                    <a class="btn-primary"
                       href="<?= e($base) ?>?action=progression">

                        Créer un objectif

                    </a>

                </div>

            <?php else: ?>

                <form method="POST"
                      id="suiviForm"
                      action="<?= e($base) ?>?action=ajouter">

                    <?= csrfField() ?>


                    <div class="form-group">

                        <label for="id_progression">

                            Objectif personnel

                        </label>

                        <select name="id_progression"
                                id="id_progression"
                                required>

                            <option value="">

                                Sélectionnez un objectif

                            </option>

                            <?php foreach ($progressions as $p): ?>

                                <option value="<?= (int) $p['id_progression'] ?>"
                                    <?= (int) ($_POST['id_progression'] ?? 0)
                                        === (int) $p['id_progression']
                                        ? 'selected' : '' ?>>

                                    <?= e($p['objectif_personnel']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="form-group">

                        <label for="date_activite">

                            Date de l'activité

                        </label>

                        <input type="date"
                               name="date_activite"
                               id="date_activite"
                               value="<?= e($_POST['date_activite'] ?? date('Y-m-d')) ?>"
                               max="<?= date('Y-m-d') ?>"
                               required>

                    </div>


                    <div class="form-group">

                        <label for="type_activite">

                            Type d'activité

                        </label>

                        <select name="type_activite"
                                id="type_activite"
                                required>

                            <option value="">
                                Sélectionnez une activité
                            </option>

                            <?php
                            $activites = [
                                'Réduction de consommation',
                                'Journée sans consommation',
                                'Activité sportive',
                                'Méditation',
                                'Gestion des envies',
                                'Soutien psychologique',
                                'Autre'
                            ];
                            ?>

                            <?php foreach ($activites as $activite): ?>

                                <option value="<?= e($activite) ?>"
                                    <?= ($_POST['type_activite'] ?? '')
                                        === $activite
                                        ? 'selected' : '' ?>>

                                    <?= e($activite) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="form-group">

                        <label for="description">

                            Description

                        </label>

                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  maxlength="2000"
                                  placeholder="Décrivez votre activité ou votre expérience..."><?= e($_POST['description'] ?? '') ?></textarea>

                    </div>


                    <div class="form-group">

                        <label for="ressenti">

                            Comment vous sentez-vous ?

                        </label>

                        <select name="ressenti"
                                id="ressenti">

                            <option value="">
                                Sélectionnez votre ressenti
                            </option>

                            <?php
                            $ressentis = [
                                'Très bien',
                                'Bien',
                                'Neutre',
                                'Stressé(e)',
                                'En difficulté',
                                'Motivé(e)',
                                'Fatigué(e)'
                            ];
                            ?>

                            <?php foreach ($ressentis as $r): ?>

                                <option value="<?= e($r) ?>"
                                    <?= ($_POST['ressenti'] ?? '')
                                        === $r
                                        ? 'selected' : '' ?>>

                                    <?= e($r) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <div class="information">

                        Chaque effort compte.
                        Soyez bienveillant envers vous-même
                        et avancez à votre rythme.

                    </div>


                    <button type="submit"
                            class="btn-primary">

                        Enregistrer mon suivi

                    </button>

                </form>

            <?php endif; ?>


            <a class="back-link"
               href="<?= e($base) ?>?action=index">

                Retour à mes suivis

            </a>

        </section>

    </main>


    <footer>

        <p>The Quiet Storm | ESPRIT</p>

    </footer>

    <script src="<?= e(BASE_URL) ?>/assets/js/addiction.js?v=2"></script>

</body>

</html>