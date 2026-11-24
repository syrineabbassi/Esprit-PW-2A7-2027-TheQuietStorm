<?php
/**
 * view/front/safespace/list.php : catalogue des exercices (Sirine).
 * Attend : $filtres, $exercices (ExerciceModel[]), $categories (CategorieModel[])
 */
ob_start();
?>
<section class="hero hero-small">
    <p class="eyebrow">5 MINUTES SAFE SPACE</p>
    <h1>Respirer, se poser.</h1>
    <p class="muted">Des exercices courts de respiration, de relaxation et de méditation. Choisissez celui qui vous fait du bien maintenant.</p>
</section>

<div class="chips">
    <a class="chip <?= !$filtres['categorie'] ? 'active' : '' ?>" href="index.php?action=safespace">Tout</a>
    <?php foreach ($categories as $c): /** @var CategorieModel $c */ ?>
        <a class="chip <?= $filtres['categorie'] === $c->getId() ? 'active' : '' ?>"
           href="index.php?action=safespace&amp;categorie=<?= $c->getId() ?>">
            <?= htmlspecialchars(trim(($c->getIcone() ?? '') . ' ' . $c->getNomCategorie()), ENT_QUOTES, 'UTF-8') ?>
        </a>
    <?php endforeach; ?>
</div>

<form method="GET" action="index.php" class="filters filters-front">
    <input type="hidden" name="action" value="safespace">
    <?php if ($filtres['categorie']): ?>
        <input type="hidden" name="categorie" value="<?= (int) $filtres['categorie'] ?>">
    <?php endif; ?>
    <input type="text" name="q" placeholder="Rechercher…" value="<?= htmlspecialchars($filtres['q'], ENT_QUOTES, 'UTF-8') ?>">
    <select name="niveau">
        <option value="">Tous les niveaux</option>
        <?php foreach (ExerciceModel::NIVEAUX as $cle => $libelle): ?>
            <option value="<?= $cle ?>" <?= $filtres['niveau'] === $cle ? 'selected' : '' ?>><?= $libelle ?></option>
        <?php endforeach; ?>
    </select>
    <select name="duree_max">
        <option value="">Toutes les durées</option>
        <?php foreach ([2, 3, 5] as $d): ?>
            <option value="<?= $d ?>" <?= $filtres['duree_max'] === $d ? 'selected' : '' ?>><?= $d ?> min ou moins</option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-small">Filtrer</button>
</form>

<div class="cards">
    <?php if (empty($exercices)): ?>
        <p class="muted">Aucun exercice ne correspond à votre recherche.</p>
    <?php endif; ?>
    <?php foreach ($exercices as $x): /** @var ExerciceModel $x */ ?>
        <a class="exo-card" href="index.php?action=exercice&amp;id=<?= $x->getId() ?>">
            <div class="exo-visual">
                <?php if ($x->getImage()): ?>
                    <img src="assets/uploads/exercices/<?= htmlspecialchars($x->getImage(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                <?php else: ?>
                    <span class="rings"><?= htmlspecialchars($x->getIcone() ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                <?php endif; ?>
            </div>
            <div class="exo-body">
                <p class="eyebrow"><?= htmlspecialchars($x->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?> · <?= $x->getDuree() ?> min</p>
                <h3><?= htmlspecialchars($x->getNomExercice(), ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="muted"><?= htmlspecialchars($x->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>
                <span class="badge badge-<?= $x->getNiveau() ?>"><?= ExerciceModel::NIVEAUX[$x->getNiveau()] ?></span>
            </div>
        </a>
    <?php endforeach; ?>
</div>
<?php
$content = ob_get_clean();
$title   = '5 min Safe Space';
require __DIR__ . '/../layout.php';
