<?php
// Liste des exercices : recherche, filtres, tri, suppression (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/ExerciceC.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
exigerAdmin();

$exerciceC = new ExerciceC();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verifierCsrf();
    $exerciceC->deleteExercice((int) $_POST['delete_id']);
    setFlash('success', 'Exercice supprimé.');
    header('Location: exerciceList.php');
    exit;
}

$filtres = [
    'q'         => trim($_GET['q'] ?? ''),
    'categorie' => (int) ($_GET['categorie'] ?? 0),
    'niveau'    => $_GET['niveau'] ?? '',
    'tri'       => $_GET['tri'] ?? ''
];
$list       = $exerciceC->listeExercices($filtres);
$stats      = $exerciceC->statsParCategorie();
$categories = (new CategorieC())->listeCategories();

$titre = '5 min de calme · Exercices';
$page  = 'exercices';
require __DIR__ . '/header.php';
?>
<div class="stats-grid">
    <?php foreach ($stats as $s) { ?>
        <div class="stat-card">
            <div class="label"><?= htmlspecialchars($s['nom_categorie']) ?></div>
            <div class="value"><?= (int) $s['nb'] ?></div>
            <div class="small muted">durée moyenne : <?= htmlspecialchars($s['duree_moy']) ?> min</div>
        </div>
    <?php } ?>
</div>

<div class="card">
    <div class="card-head">
        <h2>Exercices (<?= count($list) ?>)</h2>
        <a class="btn list-add-button" href="addExercice.php">+ Ajouter un exercice</a>
    </div>

    <form method="GET" class="filters">
        <input type="text" name="q" placeholder="Rechercher un exercice" value="<?= htmlspecialchars($filtres['q']) ?>">
        <select name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $c) { ?>
                <option value="<?= (int) $c['id_categorie'] ?>" <?= $filtres['categorie'] === (int) $c['id_categorie'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['nom_categorie']) ?>
                </option>
            <?php } ?>
        </select>
        <select name="niveau">
            <option value="">Tous les niveaux</option>
            <?php foreach (ExerciceC::NIVEAUX as $cle => $libelle) { ?>
                <option value="<?= $cle ?>" <?= $filtres['niveau'] === $cle ? 'selected' : '' ?>><?= $libelle ?></option>
            <?php } ?>
        </select>
        <select name="tri">
            <option value="">Tri par catégorie</option>
            <option value="nom" <?= $filtres['tri'] === 'nom' ? 'selected' : '' ?>>Nom (A→Z)</option>
            <option value="duree" <?= $filtres['tri'] === 'duree' ? 'selected' : '' ?>>Durée</option>
            <option value="recent" <?= $filtres['tri'] === 'recent' ? 'selected' : '' ?>>Plus récents</option>
        </select>
        <button type="submit" class="btn btn-small">Filtrer</button>
        <a class="btn btn-small btn-ghost" href="exerciceList.php">Réinitialiser</a>
    </form>

    <table>
        <tr>
            <th>Image</th>
            <th>Nom</th>
            <th>Catégorie</th>
            <th>Durée</th>
            <th>Niveau</th>
            <th>Actions</th>
        </tr>
        <?php if (empty($list)) { ?>
            <tr><td colspan="6" class="muted">Aucun exercice trouvé.</td></tr>
        <?php } ?>
        <?php foreach ($list as $exercice) { ?>
        <tr>
            <td>
                <?php if ($exercice['image']) { ?>
                    <img class="thumb" src="../../assets/uploads/exercices/<?= htmlspecialchars($exercice['image']) ?>" alt="">
                <?php } else { ?>
                    <span class="thumb thumb-empty"><?= htmlspecialchars($exercice['icone'] ?? '') ?></span>
                <?php } ?>
            </td>
            <td>
                <strong><?= htmlspecialchars($exercice['nom_exercice']) ?></strong><br>
                <span class="small muted"><?= htmlspecialchars($exercice['description']) ?></span>
            </td>
            <td><?= htmlspecialchars($exercice['nom_categorie']) ?></td>
            <td><?= (int) $exercice['duree'] ?> min</td>
            <td><span class="badge badge-<?= $exercice['niveau'] ?>"><?= ExerciceC::NIVEAUX[$exercice['niveau']] ?></span></td>
            <td class="actions">
                <a class="btn btn-small btn-ghost" href="updateExercice.php?id=<?= (int) $exercice['id_exercice'] ?>">Modifier</a>
                <form method="POST" class="confirm-delete" data-message="Supprimer cet exercice ?">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                    <input type="hidden" name="delete_id" value="<?= (int) $exercice['id_exercice'] ?>">
                    <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>
