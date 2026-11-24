<?php
/**
 * view/back/safespace/categories.php : liste + formulaire ajout/modification (Sirine).
 */
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../model/Categorie.php';
requireAdmin();

$categories = Categorie::all();
$errors     = $_SESSION['errors'] ?? [];
$old        = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);

// Mode modification ?
$editId  = (int) ($_GET['edit'] ?? 0);
$editing = $editId ? Categorie::find($editId) : null;
$val     = $old ?: ($editing ?? []);

$title  = 'Safe Space · Catégories';
$active = 'categories';
require __DIR__ . '/../_nav.php';
?>
<div class="two-cols">
    <div class="card">
        <h2><?= $editing ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h2>
        <form id="categorieForm" method="POST" novalidate
              action="<?= BASE_URL ?>/controller/CategorieController.php?action=<?= $editing ? 'edit' : 'add' ?>">
            <?= csrfField() ?>
            <?php if ($editing): ?>
                <input type="hidden" name="id_categorie" value="<?= (int) $editing['id_categorie'] ?>">
            <?php endif; ?>

            <label for="nom_categorie">Nom *</label>
            <input type="text" id="nom_categorie" name="nom_categorie" value="<?= e($val['nom_categorie'] ?? '') ?>">
            <small class="error" id="nom_categorieError"><?= e($errors['nom_categorie'] ?? '') ?></small>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"><?= e($val['description'] ?? '') ?></textarea>
            <small class="error" id="descriptionError"><?= e($errors['description'] ?? '') ?></small>

            <label for="icone">Icône (emoji)</label>
            <input type="text" id="icone" name="icone" value="<?= e($val['icone'] ?? '') ?>" placeholder="🌿">
            <small class="error" id="iconeError"><?= e($errors['icone'] ?? '') ?></small>

            <button type="submit" class="btn"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
            <?php if ($editing): ?>
                <a class="btn btn-ghost" href="<?= BASE_URL ?>/view/back/safespace/categories.php">Annuler</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Catégories (<?= count($categories) ?>)</h2>
        <table>
            <thead><tr><th></th><th>Nom</th><th>Description</th><th>Exercices</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (!$categories): ?>
                <tr><td colspan="5" class="muted">Aucune catégorie.</td></tr>
            <?php endif; ?>
            <?php foreach ($categories as $c): ?>
                <tr>
                    <td class="icon-cell"><?= e($c['icone'] ?? '') ?></td>
                    <td><strong><?= e($c['nom_categorie']) ?></strong></td>
                    <td><?= e($c['description'] ?? '') ?></td>
                    <td><?= (int) $c['nb_exercices'] ?></td>
                    <td class="actions">
                        <a class="btn btn-small btn-ghost" href="?edit=<?= (int) $c['id_categorie'] ?>">Modifier</a>
                        <form method="POST" class="confirm-delete"
                              data-message="Supprimer cette catégorie et ses <?= (int) $c['nb_exercices'] ?> exercice(s) ?"
                              action="<?= BASE_URL ?>/controller/CategorieController.php?action=delete">
                            <?= csrfField() ?>
                            <input type="hidden" name="id_categorie" value="<?= (int) $c['id_categorie'] ?>">
                            <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require __DIR__ . '/../_footer.php'; ?>
