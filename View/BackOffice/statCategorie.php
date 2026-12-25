<?php
// Statistiques des catégories du module 5 Minutes Safe Space (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
exigerAdmin();
//Récupération des statistiques
$categorieC = new CategorieC();
$list    = $categorieC->statistiquesCategories();

// Appelle la fonction statistiquesCategories()
// Elle récupère les statistiques de chaque catégorie

$globales = $categorieC->statistiquesGlobales();// Appelle statistiquesGlobales()
// Elle récupère les statistiques générales de toutes les catégories

// Catégorie la plus remplie (la liste est déjà triée par nombre d'exercices)
$top = (!empty($list) && $list[0]['nb_exercices'] > 0) ? $list[0] : null;

// Valeur max pour calculer la longueur des barres
$max = 0;
foreach ($list as $c) { //Parcourt toutes les catégories.À chaque tour, $c représente une catégorie
    $max = max($max, (int) $c['nb_exercices']);// Compare la valeur actuelle de $max avec le nombre d'exercices de la catégorie actuelle
    // Conserve la plus grande valeur
}

// Couleurs de la charte (une par catégorie)
$couleurs = ['#3B5226', '#6B3A5B', '#B39F86', '#0B3C5D', '#6B2430', '#7E8D6B', '#451437', '#D8C79B'];

// Camembert : on construit un "conic-gradient" CSS avec les pourcentages cumulés
$parts = [];
$debut = 0;
foreach ($list as $i => $c) {
    if ($c['nb_exercices'] == 0) {
        continue;
    }
    $fin = $debut + (float) $c['pourcentage'];
    $parts[] = $couleurs[$i % count($couleurs)] . " {$debut}% {$fin}%";
    $debut = $fin;
}
$camembert = $parts ? 'conic-gradient(' . implode(', ', $parts) . ')' : '#e2dccd';

$titre = 'Safe Space · Statistiques des catégories';
$page  = 'statCategorie';
require __DIR__ . '/header.php';
?>
<!-- Chiffres globaux -->
<div class="stats-grid">
    <div class="stat-card"><div class="label">Catégories</div><div class="value"><?= (int) $globales['nb_categories'] ?></div></div>
    <div class="stat-card"><div class="label">Exercices</div><div class="value"><?= (int) $globales['nb_exercices'] ?></div></div>
    <div class="stat-card"><div class="label">Catégories vides</div><div class="value ko"><?= (int) $globales['nb_vides'] ?></div></div>
    <div class="stat-card"><div class="label">Durée moyenne</div><div class="value"><?= htmlspecialchars($globales['duree_moyenne']) ?> min</div></div>
    <div class="stat-card">
        <div class="label">Catégorie la plus remplie</div>
        <div class="value ok small-value">
            <?= $top ? htmlspecialchars(trim($top['icone'] . ' ' . $top['nom_categorie'])) : '—' ?>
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
                <?php foreach ($list as $i => $c) { if ($c['nb_exercices'] == 0) continue; ?>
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
        <?php foreach ($list as $i => $c) {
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
        <?php foreach ($list as $c) { ?>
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
