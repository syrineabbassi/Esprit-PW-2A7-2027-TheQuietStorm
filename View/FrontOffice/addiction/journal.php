<?php
require_once __DIR__ . '/../../../membre3_bootstrap.php';
requireLogin();

if (!isset($base, $progressions, $suivis)) {
    redirect(BASE_URL . '/Controller/SuiviController.php?action=journal');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mon journal - The Quiet Storm</title>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/addiction.css?v=3">

<style>
.j-progress {
    background:#E1EAD8;
    color:#3B5226;
    padding:24px;
    border-radius:15px;
    margin:20px 0;
}
.j-track {
    height:15px;
    background:#C9D2BA;
    border-radius:20px;
    overflow:hidden;
    margin:12px 0;
}
.j-fill {
    height:100%;
    background:#3B5226;
    border-radius:20px;
}
#passeport {
    background:#192F20;
    color:#F1EAD2;
    padding:25px;
    border-radius:20px;
    margin:30px 0;
    border:1px solid #C4A56B;
}
#passeport h2 {
    color:#F1EAD2;
    text-align:center;
    margin:12px 0;
}
.wp-paper {
    background:#F1EAD2;
    color:#350B1B;
    padding:22px;
    border-radius:15px;
    margin-top:20px;
}
.wp-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(115px,1fr));
    gap:15px;
    margin:20px 0;
}
.wp-stamp {
    text-align:center;
}
.wp-circle {
    width:85px;
    height:85px;
    border:3px double #3B5226;
    border-radius:50%;
    background:#E1EAD8;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    margin:0 auto 8px;
    color:#3B5226;
}
.wp-reward {
    background:#350B1B;
    color:#F1EAD2;
    padding:20px;
    border-radius:15px;
    display:flex;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
    margin-top:15px;
}
.wp-reward h3 {
    color:#F1EAD2;
}
.wp-choice {
    width:100%;
    background:#192F20;
    color:#F1EAD2;
    border:2px solid #C4A56B;
    border-radius:15px;
    min-height:150px;
    cursor:pointer;
    font:inherit;
}
</style>
<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/css/wellness-passport.css?v=1">
</head>

<body>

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
        <a href="<?= e($base) ?>?action=journal" class="active">Mon journal</a>
    </nav>
</header>

<main class="container">

<section class="hero">
    <span class="subtitle">INVISIBLE CYCLE</span>
    <h1>Mon journal personnel</h1>
    <p>Chaque expérience est une nouvelle page de votre histoire.</p>
</section>

<section class="stats-grid">
    <div class="stat-card">
        <span>Mes objectifs</span>
        <h2><?= count($progressions) ?></h2>
    </div>

    <div class="stat-card">
        <span>Mes activités enregistrées</span>
        <h2><?= count($suivis) ?></h2>
    </div>
</section>

<section class="content-card">

<h2>Mon parcours bien-être</h2>

<?php if (!empty($success)): ?>
    <div class="alert-success" role="status"><?= e($success) ?></div>
<?php endif; ?>

<?php if (!empty($errorMessage)): ?>
    <div class="alert-error" role="alert"><?= e($errorMessage) ?></div>
<?php endif; ?>

<?php if (empty($progressionChoisie)): ?>

    <p>Définissez un objectif personnel pour commencer.</p>

    <a class="btn-primary" href="<?= e($base) ?>?action=progression">
        Définir un objectif
    </a>

<?php else: ?>

<form method="GET" action="<?= e($base) ?>">
    <input type="hidden" name="action" value="journal">

    <label for="objectif-journal">Mon objectif personnel</label>

    <select id="objectif-journal" name="id_progression">
        <?php foreach ($progressions as $p): ?>

            <option value="<?= (int)$p['id_progression'] ?>"
                <?= $p['id_progression'] == $progressionChoisie['id_progression'] ? 'selected' : '' ?>>
                <?= e($p['objectif_personnel']) ?>
            </option>

        <?php endforeach; ?>
    </select>

    <button class="btn-primary" type="submit">Voir mes activités</button>
</form>

<?php foreach ([1,2] as $chapitre): ?>

<h2 style="margin-top:30px">
    <?= $chapitre === 1 ? 'Chapitre 01 — Mes nouvelles habitudes' : 'Chapitre 02 — Bien-être mental' ?>
</h2>

<?php if ($chapitre === 2 && !$chapitre1Termine): ?>

    <p>🔒 Terminez les activités du premier chapitre pour débloquer le suivant.</p>

<?php else: ?>

<?php
$n = $chapitre === 1 ? $nombreTerminees : $nombreChapitre2;
$pct = $chapitre === 1 ? $pourcentage : $pourcentageChapitre2;
?>

<div class="j-progress">
    <h3>Mon avancement</h3>
    <p><?= (int)$n ?> / 3 activités réalisées — <?= (int)$pct ?> %</p>

    <div class="j-track">
        <div class="j-fill" style="width:<?= (int)$pct ?>%"></div>
    </div>

    <p><?= $n === 3 ? 'Félicitations ! Ce chapitre est terminé.' : 'Chaque petit pas compte. Avancez à votre rythme.' ?></p>
</div>

<div class="stats-grid">

<?php foreach ($catalogue[$chapitre] as $activite): ?>

<article class="stat-card">

    <img src="<?= e(BASE_URL) ?>/assets/images/addiction/<?= e($activite['image']) ?>"
         alt="<?= e($activite['titre']) ?>"
         style="width:100%;height:200px;object-fit:cover;border-radius:12px">

    <h3><?= e($activite['titre']) ?></h3>

    <p><?= (int)$activite['duree'] ?> minutes</p>
    <p><?= e($activite['description']) ?></p>

    <?php if (in_array($activite['titre'], $activitesRealisees, true)): ?>

        <p class="j-progress">✓ Activité réalisée</p>

    <?php else: ?>

        <form method="POST" action="<?= e($base) ?>?action=terminerActivite"
              style="margin-top:20px">

            <?= csrfField() ?>

            <input type="hidden" name="id_progression"
                   value="<?= (int)$progressionChoisie['id_progression'] ?>">

            <input type="hidden" name="id_activite"
                   value="<?= e($activite['id']) ?>">

            <button type="submit" class="btn-primary">
                J'ai terminé cette activité
            </button>

        </form>

    <?php endif; ?>

</article>

<?php endforeach; ?>

</div>

<?php endif; ?>

<?php endforeach; ?>

<?php if ($parcoursTermine): ?>

<div class="j-progress">
    <h3>Votre parcours est accompli !</h3>
    <p>6 activités sur 6 réalisées.</p>
    <p>« Il n'est pas nécessaire d'aller vite pour aller loin. »</p>
    <a href="#passeport">Voir mon passeport</a>
</div>

<?php endif; ?>

<?php endif; ?>

</section>

<?php if (!empty($progressionChoisie)): ?>

<?php
$icones = [
    'pause' => '📵',
    'lecture' => '📖',
    'marche' => '🌿',
    'ecriture' => '✍️',
    'peinture' => '🎨',
    'relaxation' => '🪷',
    'mobilite' => '🧘',
    'plan_mouvement' => '📅',
    'etirements' => '🤸',
    'recuperation' => '🍃',
    'routine' => '🌙'
];

$recompenses = [
    1=>['🌟',"L'étoile du changement",'Chaque petit pas compte.'],
    2=>['🌸','La fleur de sérénité','Grandissez à votre propre rythme.'],
    3=>['🦋','La force intérieure','Chaque effort ouvre un nouveau chemin.']
];

$carte = (int)($progressionChoisie['carte_recompense'] ?? 0);

$tampons = array_merge($catalogue[1],$catalogue[2]);

$nombreTampons = count(array_filter(
    $tampons,
    function($a) use ($activitesRealisees) {
        return in_array($a['titre'],$activitesRealisees,true);
    }
));
?>

<section id="passeport" class="passport-modern">

    <header class="passport-cover">
        <span class="passport-emblem">✦</span>
        <h2>My Wellness Passport</h2>
        <p>Mon carnet d'accomplissements et de récompenses</p>
    </header>

    <div class="passport-paper">

        <div class="passport-progress-heading">
            <h3>Mes accomplissements</h3>
            <strong><?= (int) $nombreTampons ?>/<?= count($tampons) ?></strong>
        </div>

        <div class="passport-progress">
            <div style="width:<?= (int) round($nombreTampons / max(1, count($tampons)) * 100) ?>%"></div>
        </div>

        <p>Chaque activité réalisée ajoute un tampon à votre passeport.</p>

        <div class="passport-stamps">

            <?php foreach ($tampons as $a): ?>

                <?php $acquis = in_array($a['titre'], $activitesRealisees, true); ?>

                <article class="passport-stamp <?= $acquis ? 'is-earned' : 'is-locked' ?>">

                    <div class="passport-seal">

                        <span class="passport-symbol">
                            <?= $acquis ? e($icones[$a['id']] ?? '✦') : '🔒' ?>
                        </span>

                        <small><?= $acquis ? 'ACQUIS' : 'À FAIRE' ?></small>

                    </div>

                    <strong><?= e($a['titre']) ?></strong>

                </article>

            <?php endforeach; ?>

        </div>

        <div class="passport-divider"></div>

        <h3>Ma récompense personnelle</h3>

        <?php if (isset($recompenses[$carte])): ?>

            <?php $r = $recompenses[$carte]; ?>

            <article class="passport-reveal">

                <div class="passport-reward-icon">
                    <?= e($r[0]) ?>
                </div>

                <div class="passport-reward-content">

                    <small>Récompense enregistrée</small>

                    <h3><?= e($r[1]) ?></h3>

                    <p><?= e($r[2]) ?></p>

                    <?php if (!empty($progressionChoisie['date_recompense'])): ?>
                        <p>
                            Obtenue le
                            <?= date('d/m/Y', strtotime($progressionChoisie['date_recompense'])) ?>
                        </p>
                    <?php endif; ?>

                    <small>Votre choix est définitif pour cet objectif.</small>

                </div>

            </article>

        <?php elseif (!$parcoursTermine): ?>

            <div class="passport-locked-reward">
                <span>🔒</span>
                <h3>Votre récompense vous attend</h3>
                <p>Terminez les six activités pour découvrir vos cartes mystères.</p>
            </div>

        <?php else: ?>

            <p>Choisissez une seule carte mystère. Votre choix est définitif.</p>

            <div class="passport-cards">

                <?php for ($i = 1; $i <= 3; $i++): ?>

                    <form method="POST" action="<?= e($base) ?>?action=choisirRecompense">

                        <?= csrfField() ?>

                        <input type="hidden" name="id_progression"
                               value="<?= (int) $progressionChoisie['id_progression'] ?>">

                        <input type="hidden" name="carte" value="<?= $i ?>">

                        <button type="submit" class="passport-card">

                            <span class="passport-card-decoration">✦</span>

                            <span class="passport-card-symbol">?</span>

                            <strong>Carte mystère <?= $i ?></strong>

                            <span>Découvrir ma récompense</span>

                            <span class="passport-card-decoration">✦</span>

                        </button>

                    </form>

                <?php endfor; ?>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php endif; ?>

</main>

<footer>
    <p>The Quiet Storm | ESPRIT</p>
</footer>

</body>
</html>