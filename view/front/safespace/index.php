<?php
/**
 * view/front/safespace/index.php : catalogue des exercices pour l'utilisateur (Sirine).
 */
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../model/Exercice.php';
require_once __DIR__ . '/../../../model/Categorie.php';
requireLogin();

$f = [
    'q'         => trim($_GET['q'] ?? ''),
    'categorie' => (int) ($_GET['categorie'] ?? 0),
    'niveau'    => $_GET['niveau'] ?? '',
    'duree_max' => (int) ($_GET['duree_max'] ?? 0),
];
$exercices  = Exercice::search($f);
$categories = Categorie::all();

$title = '5 min Safe Space';
require __DIR__ . '/../_header.php';
?>
<section class="hero hero-small">
    <p class="eyebrow">5 MINUTES SAFE SPACE</p>
    <h1>Respirer, se poser.</h1>
    <p class="muted">Des exercices courts de respiration, de relaxation et de méditation. Choisissez celui qui vous fait du bien maintenant.</p>
</section>

<!-- Filtre rapide par catégorie -->
<div class="chips">
    <a class="chip <?= !$f['categorie'] ? 'active' : '' ?>" href="?">Tout</a>
    <?php foreach ($categories as $c): ?>
        <a class="chip <?= $f['categorie'] === (int) $c['id_categorie'] ? 'active' : '' ?>"
           href="?categorie=<?= (int) $c['id_categorie'] ?>">
            <?= e(($c['icone'] ? $c['icone'] . ' ' : '') . $c['nom_categorie']) ?>
        </a>
    <?php endforeach; ?>
</div>

<form method="GET" class="filters filters-front">
    <?php if ($f['categorie']): ?>
        <input type="hidden" name="categorie" value="<?= $f['categorie'] ?>">
    <?php endif; ?>
    <input type="text" name="q" placeholder="Rechercher…" value="<?= e($f['q']) ?>">
    <select name="niveau">
        <option value="">Tous les niveaux</option>
        <?php foreach (Exercice::NIVEAUX as $k => $lib): ?>
            <option value="<?= e($k) ?>" <?= $f['niveau'] === $k ? 'selected' : '' ?>><?= e($lib) ?></option>
        <?php endforeach; ?>
    </select>
    <select name="duree_max">
        <option value="">Toutes les durées</option>
        <?php foreach ([2, 3, 5] as $d): ?>
            <option value="<?= $d ?>" <?= $f['duree_max'] === $d ? 'selected' : '' ?>><?= $d ?> min ou moins</option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-small">Filtrer</button>
</form>

<div class="cards">
    <?php if (!$exercices): ?>
        <p class="muted">Aucun exercice ne correspond à votre recherche.</p>
    <?php endif; ?>
    <?php foreach ($exercices as $x): ?>
        <a class="exo-card" href="<?= BASE_URL ?>/view/front/safespace/exercice.php?id=<?= (int) $x['id_exercice'] ?>">
            <div class="exo-visual">
                <?php if ($x['image']): ?>
                    <img src="<?= BASE_URL ?>/assets/uploads/exercices/<?= e($x['image']) ?>" alt="">
                <?php else: ?>
                    <span class="rings"><?= e($x['icone'] ?? '') ?></span>
                <?php endif; ?>
            </div>
            <div class="exo-body">
                <p class="eyebrow"><?= e($x['nom_categorie']) ?> · <?= (int) $x['duree'] ?> min</p>
                <h3><?= e($x['nom_exercice']) ?></h3>
                <p class="muted"><?= e($x['description']) ?></p>
                <span class="badge badge-<?= e($x['niveau']) ?>"><?= e(Exercice::NIVEAUX[$x['niveau']]) ?></span>
            </div>
        </a>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../_footer.php'; ?>
