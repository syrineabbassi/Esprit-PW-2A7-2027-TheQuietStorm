<?php
// Front office : catalogue des exercices, filtres par catégorie / niveau / durée (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/ExerciceC.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
exigerConnexion();

$filtres = [
    'q'         => trim($_GET['q'] ?? ''),
    'categorie' => (int) ($_GET['categorie'] ?? 0),
    'niveau'    => $_GET['niveau'] ?? '',
    'duree_max' => (int) ($_GET['duree_max'] ?? 0)
];
$list       = (new ExerciceC())->listeExercices($filtres);
$categories = (new CategorieC())->listeCategories();

$titre = '5 min Safe Space';
require __DIR__ . '/header.php';
?>
<section class="hero hero-small">
    <p class="eyebrow">5 MINUTES SAFE SPACE</p>
    <h1>Découvrez ce qui vous fait du bien.</h1>
    <p class="muted">Des activités courtes à explorer selon vos envies et vos besoins.</p>
</section>

<div class="chips">
    <a class="chip <?= $filtres['categorie'] === 0 ? 'active' : '' ?>" href="safespace.php">Tout</a>
    <?php foreach ($categories as $c) { ?>
        <a class="chip <?= $filtres['categorie'] === (int) $c['id_categorie'] ? 'active' : '' ?>"
           href="safespace.php?categorie=<?= (int) $c['id_categorie'] ?>">
            <?= htmlspecialchars(trim($c['icone'] . ' ' . $c['nom_categorie'])) ?>
        </a>
    <?php } ?>
</div>

<form method="GET" class="filters">
    <?php if ($filtres['categorie']) { ?>
        <input type="hidden" name="categorie" value="<?= $filtres['categorie'] ?>">
    <?php } ?>
    <input type="text" name="q" placeholder="Rechercher…" value="<?= htmlspecialchars($filtres['q']) ?>">
    <select name="niveau">
        <option value="">Tous les niveaux</option>
        <?php foreach (ExerciceC::NIVEAUX as $cle => $libelle) { ?>
            <option value="<?= $cle ?>" <?= $filtres['niveau'] === $cle ? 'selected' : '' ?>><?= $libelle ?></option>
        <?php } ?>
    </select>
    <select name="duree_max">
        <option value="">Toutes les durées</option>
        <?php foreach ([2, 3, 5] as $d) { ?>
            <option value="<?= $d ?>" <?= $filtres['duree_max'] === $d ? 'selected' : '' ?>><?= $d ?> min ou moins</option>
        <?php } ?>
    </select>
    <button type="submit" class="btn btn-small">Filtrer</button>
</form>

<div class="cards">
    <?php if (empty($list)) { ?>
        <p class="muted">Aucun exercice ne correspond à votre recherche.</p>
    <?php } ?>
    <?php foreach ($list as $exercice) { ?>
        <a class="exo-card" href="exercice.php?id=<?= (int) $exercice['id_exercice'] ?>">
            <div class="exo-visual">
                <?php if ($exercice['image']) { ?>
                    <img src="../../assets/uploads/exercices/<?= htmlspecialchars($exercice['image']) ?>" alt="">
                <?php } else { ?>
                    <span class="rings"><?= htmlspecialchars($exercice['icone'] ?? '') ?></span>
                <?php } ?>
            </div>
            <div class="exo-body">
                <p class="eyebrow"><?= htmlspecialchars($exercice['nom_categorie']) ?> · <?= (int) $exercice['duree'] ?> min</p>
                <h3><?= htmlspecialchars($exercice['nom_exercice']) ?></h3>
                <p class="muted"><?= htmlspecialchars($exercice['description']) ?></p>
                <span class="badge badge-<?= $exercice['niveau'] ?>"><?= ExerciceC::NIVEAUX[$exercice['niveau']] ?></span>
            </div>
        </a>
    <?php } ?>
</div>
<?php require __DIR__ . '/footer.php'; ?>
