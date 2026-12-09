<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireLogin();

$success = flash('success');
$flashError = flash('error');
$error = !empty($error) ? $error : $flashError;

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Ma progression - The Quiet Storm</title>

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

        <a href="<?= e($base) ?>?action=progression"
           class="active">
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

        <h1>Ma progression</h1>

        <p>
            Fixez vos objectifs personnels et avancez
            à votre propre rythme.
        </p>

    </section>

    <?php if ($success): ?>

        <div class="alert-success" role="status">
            <?= e($success) ?>
        </div>

    <?php endif; ?>

    <?php if (!empty($error)): ?>

        <div class="alert-error" role="alert">
            <?= e($error) ?>
        </div>

    <?php endif; ?>


    <section class="form-card">

        <h2>Définir un nouvel objectif</h2>

        <form method="POST"
              id="progressionForm"
              action="<?= e($base) ?>?action=progression">

            <?= csrfField() ?>

            <div class="form-group">

                <label for="date_debut">
                    Date de début
                </label>

                <input type="date"
                       id="date_debut"
                       name="date_debut"
                       value="<?= e($_POST['date_debut'] ?? date('Y-m-d')) ?>"
                       max="<?= date('Y-m-d') ?>"
                       required>

            </div>

            <div class="form-group">

                <label for="objectif_personnel">
                    Mon objectif personnel
                </label>

                <textarea id="objectif_personnel"
                          name="objectif_personnel"
                          rows="5"
                          maxlength="1000"
                          placeholder="Décrivez votre objectif personnel..."
                          required><?= e($_POST['objectif_personnel'] ?? '') ?></textarea>

            </div>

            <div class="information">

                Chaque objectif est une étape vers
                votre bien-être. Choisissez un objectif
                réaliste et adapté à votre situation.

            </div>

            <button type="submit" class="btn-primary">
                Enregistrer mon objectif
            </button>

        </form>

    </section>


    <section class="content-card">

        <h2>Mes objectifs personnels</h2>

        <?php if (empty($progressions)): ?>

            <div class="empty-state">

                <h3>Aucun objectif enregistré</h3>

                <p>
                    Définissez votre premier objectif
                    pour commencer votre parcours.
                </p>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>
                            <th>Objectif personnel</th>
                            <th>Date de début</th>
                            <th>Dernière mise à jour</th>
                            <th>Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($progressions as $p): ?>

                        <tr>

                            <td>
                                <?= e($p['objectif_personnel']) ?>
                            </td>

                            <td>
                                <?= e($p['date_debut']) ?>
                            </td>

                            <td>
                                <?= e($p['date_mise_a_jour']) ?>
                            </td>

                            <td>

                                <div class="actions">

                                    <details>

                                        <summary class="btn-edit">
                                            Modifier
                                        </summary>

                                        <form method="POST"
                                              action="<?= e($base) ?>?action=modifierProgression"
                                              style="margin-top: 15px;">

                                            <?= csrfField() ?>

                                            <input type="hidden"
                                                   name="id_progression"
                                                   value="<?= (int) $p['id_progression'] ?>">

                                            <div class="form-group">

                                                <label>
                                                    Date de début

                                                    <input type="date"
                                                           name="date_debut"
                                                           value="<?= e($p['date_debut']) ?>"
                                                           max="<?= date('Y-m-d') ?>"
                                                           required>

                                                </label>

                                            </div>

                                            <div class="form-group">

                                                <label>
                                                    Objectif personnel

                                                    <textarea name="objectif_personnel"
                                                              rows="4"
                                                              maxlength="1000"
                                                              required><?= e($p['objectif_personnel']) ?></textarea>

                                                </label>

                                            </div>

                                            <button type="submit"
                                                    class="btn-primary">
                                                Enregistrer
                                            </button>

                                        </form>

                                    </details>


                                    <form method="POST"
                                          action="<?= e($base) ?>?action=supprimerProgression"
                                          data-confirm="Voulez-vous supprimer cet objectif ? Tous les suivis associés seront également supprimés définitivement.">

                                        <?= csrfField() ?>

                                        <input type="hidden"
                                               name="id_progression"
                                               value="<?= (int) $p['id_progression'] ?>">

                                        <button type="submit"
                                                class="btn-delete">
                                            Supprimer
                                        </button>

                                    </form>

                                </div>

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

<script src="<?= e(BASE_URL) ?>/assets/js/addiction.js?v=4"></script>

<script src="<?= e(BASE_URL) ?>/assets/js/membre3-confirm.js"></script>
</body>

</html>