
<?php

require_once __DIR__ . '/../../../membre3_bootstrap.php';

requireLogin();

if (!isset($base, $totalSemaine, $activitesParJour, $bilan)) {
    redirect(BASE_URL . '/Controller/SuiviController.php?action=weeklyBloom');
}

$jours = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
$maximum = max(1, max($activitesParJour));

?>

<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>The Weekly Bloom | The Quiet Storm</title>

    <link rel="stylesheet"
          href="<?= e(BASE_URL) ?>/assets/css/addiction.css?v=3">

    <link rel="stylesheet"
          href="<?= e(BASE_URL) ?>/assets/css/weekly-bloom.css?v=1">

</head>

<body class="bloom-page">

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

<main class="bloom-magazine">

    <!-- COUVERTURE DU MAGAZINE -->

    <section class="bloom-cover">

        <div class="bloom-cover-text">

            <p class="bloom-eyebrow">Mon magazine bien-être</p>

            <h1>The Weekly<br>Bloom</h1>

            <p class="bloom-intro">
                Une semaine pour grandir,
                un instant pour se retrouver.
            </p>

            <p class="bloom-date">
                Du <?= date('d/m/Y', strtotime($debutSemaine)) ?>
                au <?= date('d/m/Y', strtotime($finSemaine)) ?>
            </p>

            <?php if ($semaineSuivante === null): ?>
                <p>Semaine en cours</p>
            <?php endif; ?>

        </div>

        <img src="<?= e(BASE_URL) ?>/assets/images/addiction/marche.jpg"
             alt="Un chemin paisible dans la nature">

    </section>

    <!-- NAVIGATION ENTRE LES SEMAINES -->

    <section class="bloom-toolbar">

        <a href="<?= e($base) ?>?action=weeklyBloom&semaine=<?= e($debutPrecedente) ?>">
            ← Semaine précédente
        </a>

        <a href="<?= e($base) ?>?action=weeklyBloom">
            Cette semaine
        </a>

        <?php if ($semaineSuivante !== null): ?>
            <a href="<?= e($base) ?>?action=weeklyBloom&semaine=<?= e($semaineSuivante) ?>">
                Semaine suivante →
            </a>
        <?php endif; ?>

        <button type="button" id="bloomPrint">
            Enregistrer en PDF
        </button>

    </section>

    <!-- INDICATEURS -->

    <section class="bloom-stats">

        <article>
            <span>Activités réalisées</span>
            <strong><?= (int) $totalSemaine ?></strong>
            <small>
                <?= $variation > 0 ? '+' : '' ?>
                <?= (int) $variation ?>
                par rapport à la semaine précédente
            </small>
        </article>

        <article>
            <span>Jours actifs</span>
            <strong><?= (int) $joursActifs ?>/7</strong>
            <small>Jours avec une activité enregistrée</small>
        </article>

        <article>
            <span>Objectifs suivis</span>
            <strong><?= (int) $nombreObjectifsActifs ?></strong>
            <small>Objectifs associés aux activités de la semaine</small>
        </article>

        <article>
            <span>Récompenses obtenues</span>
            <strong><?= count($recompensesSemaine) ?></strong>
            <small>Pendant la semaine sélectionnée</small>
        </article>

    </section>

    <!-- GRAPHIQUE HEBDOMADAIRE -->

    <section class="bloom-panel">

        <h2>Ma semaine en un regard</h2>

        <p>Répartition quotidienne de mes activités.</p>

        <div class="bloom-chart">

            <?php $i = 0; ?>

            <?php foreach ($activitesParJour as $date => $nombre): ?>

                <?php
                    $hauteur = round(
                        $nombre / $maximum * 100
                    );
                ?>

                <div class="bloom-chart-day">

                    <strong><?= (int) $nombre ?></strong>

                    <div class="bloom-track">

                        <div class="bloom-bar"
                             style="height: <?= (int) $hauteur ?>%">
                        </div>

                    </div>

                    <span><?= e($jours[$i]) ?></span>

                    <small>
                        <?= date('d/m', strtotime($date)) ?>
                    </small>

                </div>

                <?php $i++; ?>

            <?php endforeach; ?>

        </div>

        <div class="bloom-comparison">

            <div>
                Semaine sélectionnée
                <strong><?= (int) $totalSemaine ?></strong>
            </div>

            <div>
                Semaine précédente
                <strong><?= (int) $totalPrecedente ?></strong>
            </div>

            <div>
                Évolution
                <strong>
                    <?php if ($pourcentageEvolution !== null): ?>

                        <?= $pourcentageEvolution > 0 ? '+' : '' ?>
                        <?= (int) $pourcentageEvolution ?> %

                    <?php else: ?>

                        Non calculable

                    <?php endif; ?>
                </strong>
            </div>

        </div>

        <?php if ($semaineSuivante === null): ?>
            <p class="bloom-note">
                La semaine actuelle est encore en cours.
                La comparaison porte sur les totaux enregistrés.
            </p>
        <?php endif; ?>

    </section>

    <!-- ACTIVITÉS ET BILAN -->

    <section class="bloom-columns">

        <article class="bloom-panel">

            <img class="bloom-editorial-image"
                 src="<?= e(BASE_URL) ?>/assets/images/addiction/lecture.jpg"
                 alt="Un livre ouvert">

            <h2>Mes activités</h2>

            <?php if (empty($typesActivites)): ?>

                <p>Aucune activité enregistrée pour cette semaine.</p>

            <?php else: ?>

                <?php foreach ($typesActivites as $type => $nombre): ?>

                    <div class="bloom-activity">

                        <span><?= e($type) ?></span>

                        <strong><?= (int) $nombre ?></strong>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </article>

        <article class="bloom-panel bloom-insight">

            <h2>Mon bilan personnalisé</h2>

            <p><?= e($bilan) ?></p>

            <hr>

            <h2>Mon prochain petit pas</h2>

            <p><?= e($recommandation) ?></p>

            <a class="bloom-button"
               href="<?= e($base) ?>?action=journal">

                Continuer mon parcours

            </a>

        </article>

    </section>

    <!-- RÉCOMPENSES -->

    <section class="bloom-panel bloom-rewards">

        <h2>Mes accomplissements de la semaine</h2>

        <?php if (empty($recompensesSemaine)): ?>

            <p>
                Aucune récompense obtenue cette semaine.
                Chaque effort reste précieux.
            </p>

        <?php else: ?>

            <?php foreach ($recompensesSemaine as $recompense): ?>

                <div class="bloom-reward">

                    <span class="bloom-star">✦</span>

                    <div>

                        <h3>Récompense obtenue</h3>

                        <p><?= e($recompense['objectif_personnel']) ?></p>

                        <small>
                            Le <?= date(
                                'd/m/Y',
                                strtotime($recompense['date_recompense'])
                            ) ?>
                        </small>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

    <!-- CITATION -->

    <blockquote class="bloom-quote">

        « Il n'est pas nécessaire d'aller vite pour aller loin. »

    </blockquote>

</main>

<footer>
    <p>The Quiet Storm | ESPRIT</p>
</footer>
<script src="<?= e(BASE_URL) ?>/assets/js/weekly-bloom.js?v=1"></script>

</body>
</html>
