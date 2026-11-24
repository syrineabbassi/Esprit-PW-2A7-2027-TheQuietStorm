<?php
/**
 * view/back/safespace/exercices.php : liste des exercices, recherche, filtres, tri (Sirine).
 */
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../model/Exercice.php';
require_once __DIR__ . '/../../../model/Categorie.php';
requireAdmin();

$f = [
    'q'         => trim($_GET['q'] ?? ''),
    'categorie' => (int) ($_GET['categorie'] ?? 0),
    'niveau'    => $_GET['niveau'] ?? '',
    'tri'       => $_GET['tri'] ?? '',
];
$exercices  = Exercice::search($f);
$categories = Categorie::all();
$stats      = Exercice::statsParCategorie();

$title  = 'Safe Space · Exercices';
$active = 'exercices';
require __DIR__ . '/../_nav.php';
?>
<div class="stats-grid">
    <?php foreach ($stats as $s): ?>
        <div class="stat-card">
            <div class="label"><?= e($s['nom_categorie']) ?></div>
            <div class="value"><?= (int) $s['nb'] ?></div>
            <div class="small muted">durée moyenne : <?= e($s['duree_moy']) ?> min</div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-head">
        <h2>Exercices (<?= count($exercices) ?>)</h2>
        <a class="btn" href="<?= BASE_URL ?>/view/back/safespace/exercice_form.php">+ Ajouter un exercice</a>
    </div>

    <form method="GET" class="filters">
        <input type="text" name="q" placeholder="Rechercher un exercice" value="<?= e($f['q']) ?>">
        <select name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['id_categorie'] ?>" <?= $f['categorie'] === (int) $c['id_categorie'] ? 'selected' : '' ?>>
                    <?= e($c['nom_categorie']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="niveau">
            <option value="">Tous les niveaux</option>
            <?php foreach (Exercice::NIVEAUX as $k => $lib): ?>
                <option value="<?= e($k) ?>" <?= $f['niveau'] === $k ? 'selected' : '' ?>><?= e($lib) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="tri">
            <option value="">Tri par catégorie</option>
            <option value="nom" <?= $f['tri'] === 'nom' ? 'selected' : '' ?>>Nom (A→Z)</option>
            <option value="duree" <?= $f['tri'] === 'duree' ? 'selected' : '' ?>>Durée</option>
            <option value="recent" <?= $f['tri'] === 'recent' ? 'selected' : '' ?>>Plus récents</option>
        </select>
        <button type="submit" class="btn btn-small">Filtrer</button>
        <a class="btn btn-small btn-ghost" href="<?= BASE_URL ?>/view/back/safespace/exercices.php">Réinitialiser</a>
    </form>

    <table>
        <thead><tr><th>Image</th><th>Nom</th><th>Catégorie</th><th>Durée</th><th>Niveau</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (!$exercices): ?>
            <tr><td colspan="6" class="muted">Aucun exercice trouvé.</td></tr>
        <?php endif; ?>
        <?php foreach ($exercices as $x): ?>
            <tr>
                <td>
                    <?php if ($x['image']): ?>
                        <img class="thumb" src="<?= BASE_URL ?>/assets/uploads/exercices/<?= e($x['image']) ?>" alt="">
                    <?php else: ?>
                        <span class="thumb thumb-empty"><?= e($x['icone'] ?? '') ?></span>
                    <?php endif; ?>
                </td>
                <td><strong><?= e($x['nom_exercice']) ?></strong><br><span class="small muted"><?= e($x['description']) ?></span></td>
                <td><?= e($x['nom_categorie']) ?></td>
                <td><?= (int) $x['duree'] ?> min</td>
                <td><span class="badge badge-<?= e($x['niveau']) ?>"><?= e(Exercice::NIVEAUX[$x['niveau']]) ?></span></td>
                <td class="actions">
                    <a class="btn btn-small btn-ghost" href="<?= BASE_URL ?>/view/back/safespace/exercice_form.php?id=<?= (int) $x['id_exercice'] ?>">Modifier</a>
                    <form method="POST" class="confirm-delete" data-message="Supprimer l’exercice « <?= e($x['nom_exercice']) ?> » ?"
                          action="<?= BASE_URL ?>/controller/ExerciceController.php?action=delete">
                        <?= csrfField() ?>
                        <input type="hidden" name="id_exercice" value="<?= (int) $x['id_exercice'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../_footer.php'; ?>
