<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireAdmin();

if (!isset($stats['repartition'], $base)) {
    redirect(BASE_URL . '/Controller/SuiviController.php?action=statistiques');
    exit;
}

$total = (int) $stats['total_parcours'];

$totalGlobal = array_sum($stats['repartition']);

$moyenne = $stats['total_utilisateurs'] > 0
    ? round($stats['total_suivis'] / $stats['total_utilisateurs'], 2)
    : 0;

$etats = [
    'termines' => 'Parcours terminés',
    'en_cours' => 'Parcours en cours',
    'non_commences' => 'Parcours non commencés'
];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Statistiques | Invisible Cycle</title>

    <link rel="stylesheet"
          href="<?= e(BASE_URL) ?>/assets/css/addiction.css?v=3">

    <link rel="stylesheet"
          href="<?= e(BASE_URL) ?>/assets/css/addiction-admin.css?v=1">
</head>

<body class="admin-stats">

<header class="navbar">
    <div class="brand">
        <h2>The Quiet Storm</h2>
        <p>Espace administration</p>
    </div>

    <nav>
        <a href="<?= e(BASE_URL) ?>/index.php">Accueil</a>

        <a href="<?= e(BASE_URL) ?>/Controller/UserController.php?action=users">
            Utilisateurs
        </a>

        <a href="<?= e($base) ?>?action=admin">
            Suivi d'addiction
        </a>

        <a href="<?= e($base) ?>?action=statistiques" class="active">
            Statistiques
        </a>
    </nav>
</header>

<main class="container">

    <section class="stats-intro">
        <span class="subtitle">INVISIBLE CYCLE — ADMINISTRATION</span>

        <h1>Tableau de bord statistique</h1>

        <p>Analyse de la participation et de l'avancement des parcours.</p>
    </section>

    <section class="stats-toolbar">

        <form method="GET" action="<?= e($base) ?>">

            <input type="hidden" name="action" value="statistiques">

            <label for="profil">Type de parcours</label>

            <select name="profil" id="profil">

                <option value="tous">Tous les parcours</option>

                <?php foreach ($stats['libelles_profils'] as $cle => $libelle): ?>

                    <option value="<?= e($cle) ?>"
                        <?= $stats['filtre'] === $cle ? 'selected' : '' ?>>

                        <?= e($libelle) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit" class="btn-primary">
                Filtrer
            </button>

            <a href="<?= e($base) ?>?action=statistiques"
               class="btn-secondary">
                Réinitialiser
            </a>

        </form>

        <a class="btn-primary"
           href="<?= e($base) ?>?action=statistiques&amp;format=csv&amp;profil=<?= e($stats['filtre']) ?>">
            Télécharger CSV
        </a>

    </section>

    <section class="admin-kpis">

        <article class="admin-kpi">
            <span>Utilisateurs participants</span>
            <strong><?= (int) $stats['total_utilisateurs'] ?></strong>
        </article>

        <article class="admin-kpi">
            <span>Activités enregistrées</span>
            <strong><?= (int) $stats['total_suivis'] ?></strong>
        </article>

        <article class="admin-kpi">
            <span>Parcours personnels</span>
            <strong><?= $total ?></strong>
        </article>

        <article class="admin-kpi">
            <span>Récompenses obtenues</span>
            <strong><?= (int) $stats['recompenses'] ?></strong>
        </article>

    </section>

    <section class="admin-chart-grid">

        <article class="admin-panel">

            <h2>Répartition des parcours</h2>
            <p>Toutes les catégories du module.</p>

            <?php foreach ($stats['repartition'] as $cle => $nombre): ?>

                <div class="chart-row">

                    <div class="chart-label">
                        <span><?= e($stats['libelles_profils'][$cle]) ?></span>
                        <strong><?= (int) $nombre ?></strong>
                    </div>

                    <progress
                        aria-label="<?= e($stats['libelles_profils'][$cle]) ?>"
                        max="<?= max(1, $totalGlobal) ?>"
                        value="<?= (int) $nombre ?>">
                    </progress>

                </div>

            <?php endforeach; ?>

        </article>

        <article class="admin-panel">

            <h2>État des parcours sélectionnés</h2>

            <div class="completion-indicator">
                <strong><?= e($stats['taux_completion']) ?> %</strong>
                <span>Taux de parcours terminés</span>
            </div>

            <?php foreach ($etats as $cle => $libelle): ?>

                <div class="chart-row">

                    <div class="chart-label">
                        <span><?= e($libelle) ?></span>
                        <strong><?= (int) $stats[$cle] ?></strong>
                    </div>

                    <progress
                        aria-label="<?= e($libelle) ?>"
                        max="<?= max(1, $total) ?>"
                        value="<?= (int) $stats[$cle] ?>">
                    </progress>

                </div>

            <?php endforeach; ?>

        </article>

    </section>

    <section class="admin-panel">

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
                        <td>Objectifs avec au moins un suivi</td>
                        <td><?= (int) $stats['total_progressions'] ?></td>
                    </tr>

                    <tr>
                        <td>Moyenne de suivis par participant</td>
                        <td><?= e($moyenne) ?></td>
                    </tr>

                    <tr>
                        <td>Parcours terminés</td>
                        <td><?= (int) $stats['termines'] ?></td>
                    </tr>

                    <tr>
                        <td>Récompenses obtenues</td>
                        <td><?= (int) $stats['recompenses'] ?></td>
                    </tr>
                </tbody>
            </table>

        </div>

        <div class="information">
            Les indicateurs sont calculés automatiquement à partir de MySQL.
            Aucun nom, email, objectif personnel en texte libre ou ressenti
            individuel n'est affiché dans ce tableau de bord.
        </div>

    </section>

    <a class="btn-secondary"
       href="<?= e($base) ?>?action=admin">
        Retour à la gestion du module
    </a>

</main>

<footer>
    <p>The Quiet Storm | ESPRIT — Administration</p>
</footer>

</body>
</html>