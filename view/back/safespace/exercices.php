<?php
/**
 * view/back/safespace/exercices.php : liste des exercices, recherche, filtres, tri (Sirine).
 * Attend : $filtres, $exercices (ExerciceModel[]), $categories (CategorieModel[]), $stats, $csrfToken
 */
ob_start();
?>
<div class="stats-grid">
    <?php foreach ($stats as $s): ?>
        <div class="stat-card">
            <div class="label"><?= htmlspecialchars($s['nom_categorie'], ENT_QUOTES, 'UTF-8') ?></div>
            <div class="value"><?= (int) $s['nb'] ?></div>
            <div class="small muted">durée moyenne : <?= htmlspecialchars((string) $s['duree_moy'], ENT_QUOTES, 'UTF-8') ?> min</div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-head">
        <h2>Exercices (<?= count($exercices) ?>)</h2>
        <a class="btn" href="index.php?action=exercice_form">+ Ajouter un exercice</a>
    </div>

    <form method="GET" action="index.php" class="filters">
        <input type="hidden" name="action" value="admin_exercices">
        <input type="text" name="q" placeholder="Rechercher un exercice"
               value="<?= htmlspecialchars($filtres['q'], ENT_QUOTES, 'UTF-8') ?>">
        <select name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $c): /** @var CategorieModel $c */ ?>
                <option value="<?= $c->getId() ?>" <?= $filtres['categorie'] === $c->getId() ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="niveau">
            <option value="">Tous les niveaux</option>
            <?php foreach (ExerciceModel::NIVEAUX as $cle => $libelle): ?>
                <option value="<?= $cle ?>" <?= $filtres['niveau'] === $cle ? 'selected' : '' ?>><?= $libelle ?></option>
            <?php endforeach; ?>
        </select>
        <select name="tri">
            <option value="">Tri par catégorie</option>
            <option value="nom" <?= $filtres['tri'] === 'nom' ? 'selected' : '' ?>>Nom (A→Z)</option>
            <option value="duree" <?= $filtres['tri'] === 'duree' ? 'selected' : '' ?>>Durée</option>
            <option value="recent" <?= $filtres['tri'] === 'recent' ? 'selected' : '' ?>>Plus récents</option>
        </select>
        <button type="submit" class="btn btn-small">Filtrer</button>
        <a class="btn btn-small btn-ghost" href="index.php?action=admin_exercices">Réinitialiser</a>
    </form>

    <table>
        <thead><tr><th>Image</th><th>Nom</th><th>Catégorie</th><th>Durée</th><th>Niveau</th><th>Actions</th></tr></thead>
        <tbody>
        <?php if (empty($exercices)): ?>
            <tr><td colspan="6" class="muted">Aucun exercice trouvé.</td></tr>
        <?php endif; ?>
        <?php foreach ($exercices as $x): /** @var ExerciceModel $x */ ?>
            <tr>
                <td>
                    <?php if ($x->getImage()): ?>
                        <img class="thumb" src="assets/uploads/exercices/<?= htmlspecialchars($x->getImage(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                    <?php else: ?>
                        <span class="thumb thumb-empty"><?= htmlspecialchars($x->getIcone() ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?= htmlspecialchars($x->getNomExercice(), ENT_QUOTES, 'UTF-8') ?></strong><br>
                    <span class="small muted"><?= htmlspecialchars($x->getDescription(), ENT_QUOTES, 'UTF-8') ?></span>
                </td>
                <td><?= htmlspecialchars($x->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $x->getDuree() ?> min</td>
                <td><span class="badge badge-<?= $x->getNiveau() ?>"><?= ExerciceModel::NIVEAUX[$x->getNiveau()] ?></span></td>
                <td class="actions">
                    <a class="btn btn-small btn-ghost" href="index.php?action=exercice_form&amp;id=<?= $x->getId() ?>">Modifier</a>
                    <form method="POST" class="confirm-delete" action="index.php?action=exercice_delete"
                          data-message="Supprimer l’exercice « <?= htmlspecialchars($x->getNomExercice(), ENT_QUOTES, 'UTF-8') ?> » ?">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="id_exercice" value="<?= $x->getId() ?>">
                        <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
$content    = ob_get_clean();
$title      = 'Safe Space · Exercices';
$activePage = 'exercices';
require __DIR__ . '/../layout_admin.php';
