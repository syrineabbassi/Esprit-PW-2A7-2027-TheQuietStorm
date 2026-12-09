<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireLogin();

$activites = [
    'Réduction de consommation',
    'Journée sans consommation',
    'Activité sportive',
    'Méditation',
    'Gestion des envies',
    'Soutien psychologique',
    'Autre'
];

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

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Modifier un suivi - The Quiet Storm</title>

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

            <h1>Modifier mon suivi</h1>

            <p class="description">
                Mettez à jour votre activité,
                votre expérience et votre ressenti.
            </p>

            <?php if (!empty($error)): ?>

                <div class="alert-error" role="alert">

                    <?= e($error) ?>

                </div>

            <?php endif; ?>

            <form method="POST"
                  id="suiviForm"
                  action="<?= e($base) ?>?action=modifier&id=<?= (int) $suivi['id_suivi'] ?>">

                <?= csrfField() ?>

                <div class="form-group">

                    <label for="date_activite">
                        Date de l'activité
                    </label>

                    <input type="date"
                           id="date_activite"
                           name="date_activite"
                           value="<?= e($_POST['date_activite'] ?? $suivi['date_activite']) ?>"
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

                        <?php foreach ($activites as $activite): ?>

                            <option value="<?= e($activite) ?>"
                                <?= ($_POST['type_activite'] ?? $suivi['type_activite'])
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
                              maxlength="2000"><?= e($_POST['description'] ?? $suivi['description']) ?></textarea>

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

                        <?php foreach ($ressentis as $r): ?>

                            <option value="<?= e($r) ?>"
                                <?= ($_POST['ressenti'] ?? $suivi['ressenti'])
                                    === $r
                                    ? 'selected' : '' ?>>

                                <?= e($r) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="information">

                    Votre parcours vous appartient.
                    Vous pouvez modifier votre suivi
                    à tout moment.

                </div>

                <button type="submit"
                        class="btn-primary">

                    Enregistrer les modifications

                </button>

            </form>

            <a href="<?= e($base) ?>?action=index"
               class="back-link">

                Annuler et revenir à mes suivis

            </a>

        </section>

    </main>

    <footer>

        <p>The Quiet Storm | ESPRIT</p>

    </footer>

    <script src="<?= e(BASE_URL) ?>/assets/js/addiction.js?v=2"></script>

</body>

</html>