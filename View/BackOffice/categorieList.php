<?php
// LEFT JOIN : toutes les catégories + nombre d'exercices (0 si vide) (Sirine)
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

$titre = 'Safe Space · Catégories';
$page  = 'categories';
require __DIR__ . '/header.php';
?>
<div class="card">
    <div class="card-head">
        <h2>Catégories (<?= count($list) ?>)</h2>
        <a class="btn" href="addCategorie.php">+ Ajouter une catégorie</a>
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
<?php require __DIR__ . '/footer.php'; ?>
