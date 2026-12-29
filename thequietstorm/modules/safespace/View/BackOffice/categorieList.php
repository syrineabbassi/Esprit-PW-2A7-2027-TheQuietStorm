<?php
// Catégories : CRUD (liste + suppression) + statistiques (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
exigerAdmin();

$categorieC = new CategorieC();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    verifierCsrf();
    $categorieC->deleteCategorie((int) $_POST['delete_id']);
    setFlash('success', 'Catégorie supprimée (avec ses exercices).');
    header('Location: categorieList.php');
    exit;
}
$list = $categorieC->listeCategories();

// ---------- STATISTIQUES ----------

$stats   = $categorieC->statistiquesCategories();
$globales = $categorieC->statistiquesGlobales();

// Valeur max pour calculer la longueur des barres
$max = 0;
foreach ($stats as $c) {
    $max = max($max, (int) $c['nb_exercices']);
}

// Couleurs de la charte (une par catégorie)
$couleurs = ['#3B5226', '#6B3A5B', '#B39F86', '#0B3C5D', '#6B2430', '#7E8D6B', '#451437', '#D8C79B'];

// Camembert : on construit un "conic-gradient" CSS avec les pourcentages cumulés
$parts = [];
$debut = 0;
foreach ($stats as $i => $c) {
    if ($c['nb_exercices'] == 0) {
        continue;
    }
    $fin = $debut + (float) $c['pourcentage'];
    $parts[] = $couleurs[$i % count($couleurs)] . " {$debut}% {$fin}%";
    $debut = $fin;
}
$camembert = $parts ? 'conic-gradient(' . implode(', ', $parts) . ')' : '#e2dccd';


$titre = '5 min de calme · Catégories';
$page  = 'categories';
require __DIR__ . '/header.php';
?>
<div class="card">
    <div class="card-head">
        <h2>Catégories (<?= count($list) ?>)</h2>
        <div class="category-list-actions">
            <a class="btn btn-small btn-ghost" href="exportCategories.php?format=pdf">PDF</a>
            <a class="btn btn-small btn-ghost" href="exportCategories.php?format=csv">CSV / Excel</a>
            <a class="btn list-add-button" href="addCategorie.php">+ Ajouter une catégorie</a>
        </div>
    </div>
    <table>
        <tr>
            <th></th>
            <th>Nom</th>
            <th>Description</th>
            <th>Nb exercices</th>
            <th>Actions</th>
        </tr>
        <?php if (empty($list)) { ?>
            <tr><td colspan="5" class="muted">Aucune catégorie.</td></tr>
        <?php } ?>
        <?php foreach ($list as $categorie) { ?>
        <tr>
            <td class="icon-cell"><?= htmlspecialchars($categorie['icone'] ?? '') ?></td>
            <td><strong><?= htmlspecialchars($categorie['nom_categorie']) ?></strong></td>
            <td><?= htmlspecialchars($categorie['description'] ?? '') ?></td>
            <td><?= (int) $categorie['nb_exercices'] ?></td>
            <td class="actions">
                <a class="btn btn-small btn-ghost" href="updateCategorie.php?id=<?= (int) $categorie['id_categorie'] ?>">Modifier</a>
                <form method="POST" class="confirm-delete"
                      data-message="Supprimer cette catégorie et ses <?= (int) $categorie['nb_exercices'] ?> exercice(s) ?">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                    <input type="hidden" name="delete_id" value="<?= (int) $categorie['id_categorie'] ?>">
                    <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- ================= STATISTIQUES ================= -->
<h2 class="section-title">Statistiques des catégories</h2>
<div class="stats-grid">

<div class="stat-card">
    <div class="label">Catégories</div>
    <div class="value"><?= (int) $globales['nb_categories'] ?></div>
</div>

<div class="stat-card">
    <div class="label">Exercices</div>
    <div class="value"><?= (int) $globales['nb_exercices'] ?></div>
</div>

<div class="stat-card">
    <div class="label">Catégories vides</div>
    <div class="value"><?= (int) $globales['nb_vides'] ?></div>
</div>

<div class="stat-card">
    <div class="label">Durée moyenne</div>
    <div class="value"><?= htmlspecialchars($globales['duree_moyenne']) ?> min</div>
</div>

<div class="stat-card">
    <div class="label">Catégorie la plus remplie</div>
    <div class="value small-value">
        <?= !empty($stats) && $stats[0]['nb_exercices'] > 0
            ? htmlspecialchars($stats[0]['nom_categorie'])
            : '—' ?>
    </div>
</div>

</div>
<div class="two-cols stat-cols">
    <!-- Camembert : répartition des exercices -->
    <div class="card">
        <h2>Répartition des exercices</h2>
        <?php if ((int) $globales['nb_exercices'] === 0) { ?>
            <p class="muted">Aucun exercice pour le moment.</p>
        <?php } else { ?>
            <div class="pie" style="background: <?= $camembert ?>;"></div>
            <ul class="legend">
                <?php foreach ($stats as $i => $c) { if ($c['nb_exercices'] == 0) continue; ?>
                    <li>
                        <span class="dot" style="background: <?= $couleurs[$i % count($couleurs)] ?>;"></span>
                        <?= htmlspecialchars($c['nom_categorie']) ?> : <strong><?= htmlspecialchars($c['pourcentage']) ?> %</strong>
                    </li>
                <?php } ?>
            </ul>
        <?php } ?>
    </div>

    <!-- Barres : nombre d'exercices par catégorie -->
    <div class="card">
        <h2>Nombre d’exercices par catégorie</h2>
        <?php foreach ($stats as $i => $c) {
            $largeur = $max > 0 ? round($c['nb_exercices'] * 100 / $max) : 0; ?>
            <div class="bar-row">
                <span class="bar-label"><?= htmlspecialchars(trim($c['icone'] . ' ' . $c['nom_categorie'])) ?></span>
                <div class="bar-track">
                    <div class="bar-fill" style="width: <?= $largeur ?>%; background: <?= $couleurs[$i % count($couleurs)] ?>;"></div>
                </div>
                <span class="bar-value"><?= (int) $c['nb_exercices'] ?></span>
            </div>
        <?php } ?>
    </div>
</div>

<!-- Tableau détaillé -->
<div class="card">
    <h2>Détail par catégorie</h2>
    <table>
        <tr>
            <th>Catégorie</th>
            <th>Nb exercices</th>
            <th>Pourcentage</th>
            <th>Durée moyenne</th>
            <th>Durée totale</th>
            <th>Débutant</th>
            <th>Intermédiaire</th>
            <th>Avancé</th>
        </tr>
        <?php foreach ($stats as $c) { ?>
        <tr>
            <td><strong><?= htmlspecialchars(trim($c['icone'] . ' ' . $c['nom_categorie'])) ?></strong></td>
            <td><?= (int) $c['nb_exercices'] ?></td>
            <td><?= htmlspecialchars($c['pourcentage']) ?> %</td>
            <td><?= htmlspecialchars($c['duree_moyenne']) ?> min</td>
            <td><?= (int) $c['duree_totale'] ?> min</td>
            <td><?= (int) $c['nb_debutant'] ?></td>
            <td><?= (int) $c['nb_intermediaire'] ?></td>
            <td><?= (int) $c['nb_avance'] ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>
