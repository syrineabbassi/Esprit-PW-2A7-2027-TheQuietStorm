<?php
/**
 * view/back/safespace/categories.php : liste + formulaire ajout/modification (Sirine).
 * Attend : $categories (CategorieModel[]), $editing (?CategorieModel), $errors, $old, $csrfToken
 */
// Valeurs à afficher dans le formulaire : saisie précédente (si erreurs), sinon la catégorie modifiée
$valNom   = $old['nom_categorie'] ?? ($editing ? $editing->getNomCategorie() : '');
$valDesc  = $old['description'] ?? ($editing ? ($editing->getDescription() ?? '') : '');
$valIcone = $old['icone'] ?? ($editing ? ($editing->getIcone() ?? '') : '');
ob_start();
?>
<div class="two-cols">
    <div class="card">
        <h2><?= $editing ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h2>

        <?php if (!empty($errors['global'])): ?>
            <div class="flash flash-error"><?= htmlspecialchars($errors['global'], ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form id="categorieForm" method="POST" novalidate
              action="index.php?action=<?= $editing ? 'categorie_edit' : 'categorie_add' ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <?php if ($editing): ?>
                <input type="hidden" name="id_categorie" value="<?= $editing->getId() ?>">
            <?php endif; ?>

            <label for="nom_categorie">Nom *</label>
            <input type="text" id="nom_categorie" name="nom_categorie" value="<?= htmlspecialchars($valNom, ENT_QUOTES, 'UTF-8') ?>">
            <small class="error" id="nom_categorieError"><?= htmlspecialchars($errors['nom_categorie'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>

            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3"><?= htmlspecialchars($valDesc, ENT_QUOTES, 'UTF-8') ?></textarea>
            <small class="error" id="descriptionError"><?= htmlspecialchars($errors['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>

            <label for="icone">Icône (emoji)</label>
            <input type="text" id="icone" name="icone" value="<?= htmlspecialchars($valIcone, ENT_QUOTES, 'UTF-8') ?>" placeholder="🌿">
            <small class="error" id="iconeError"><?= htmlspecialchars($errors['icone'] ?? '', ENT_QUOTES, 'UTF-8') ?></small>

            <button type="submit" class="btn"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
            <?php if ($editing): ?>
                <a class="btn btn-ghost" href="index.php?action=admin_categories">Annuler</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Catégories (<?= count($categories) ?>)</h2>
        <table>
            <thead><tr><th></th><th>Nom</th><th>Description</th><th>Exercices</th><th>Actions</th></tr></thead>
            <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="5" class="muted">Aucune catégorie.</td></tr>
            <?php endif; ?>
            <?php foreach ($categories as $c): /** @var CategorieModel $c */ ?>
                <tr>
                    <td class="icon-cell"><?= htmlspecialchars($c->getIcone() ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><strong><?= htmlspecialchars($c->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?></strong></td>
                    <td><?= htmlspecialchars($c->getDescription() ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $c->getNbExercices() ?></td>
                    <td class="actions">
                        <a class="btn btn-small btn-ghost" href="index.php?action=admin_categories&amp;edit=<?= $c->getId() ?>">Modifier</a>
                        <form method="POST" class="confirm-delete" action="index.php?action=categorie_delete"
                              data-message="Supprimer cette catégorie et ses <?= $c->getNbExercices() ?> exercice(s) ?">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="id_categorie" value="<?= $c->getId() ?>">
                            <button type="submit" class="btn btn-small btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php
$content    = ob_get_clean();
$title      = 'Safe Space · Catégories';
$activePage = 'categories';
require __DIR__ . '/../layout_admin.php';
