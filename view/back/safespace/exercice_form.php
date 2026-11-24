<?php
/**
 * view/back/safespace/exercice_form.php : ajouter (sans ?id) ou modifier (?id=...) un exercice (Sirine).
 */
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../model/Exercice.php';
require_once __DIR__ . '/../../../model/Categorie.php';
requireAdmin();

$id      = (int) ($_GET['id'] ?? 0);
$editing = $id ? Exercice::find($id) : null;
if ($id && !$editing) {
    flash('error', 'Exercice introuvable.');
    redirect('view/back/safespace/exercices.php');
}

$categories = Categorie::all();
$errors     = $_SESSION['errors'] ?? [];
$old        = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
$val = $old ?: ($editing ?? []);

$title  = $editing ? 'Modifier un exercice' : 'Ajouter un exercice';
$active = 'exercices';
require __DIR__ . '/../_nav.php';
?>
<div class="card form-card">
    <?php if (!$categories): ?>
        <p class="flash flash-error">Créez d’abord une catégorie.</p>
    <?php endif; ?>

    <form id="exerciceForm" method="POST" enctype="multipart/form-data" novalidate
          action="<?= BASE_URL ?>/controller/ExerciceController.php?action=<?= $editing ? 'edit' : 'add' ?>">
        <?= csrfField() ?>
        <?php if ($editing): ?>
            <input type="hidden" name="id_exercice" value="<?= (int) $editing['id_exercice'] ?>">
        <?php endif; ?>

        <label for="nom_exercice">Nom de l’exercice *</label>
        <input type="text" id="nom_exercice" name="nom_exercice" value="<?= e($val['nom_exercice'] ?? '') ?>">
        <small class="error" id="nom_exerciceError"><?= e($errors['nom_exercice'] ?? '') ?></small>

        <label for="description">Description courte *</label>
        <input type="text" id="description" name="description" value="<?= e($val['description'] ?? '') ?>">
        <small class="error" id="descriptionError"><?= e($errors['description'] ?? '') ?></small>

        <div class="row">
            <div>
                <label for="id_categorie">Catégorie *</label>
                <select id="id_categorie" name="id_categorie">
                    <option value="">-- Choisir --</option>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= (int) $c['id_categorie'] ?>"
                            <?= (int) ($val['id_categorie'] ?? 0) === (int) $c['id_categorie'] ? 'selected' : '' ?>>
                            <?= e(($c['icone'] ? $c['icone'] . ' ' : '') . $c['nom_categorie']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="error" id="id_categorieError"><?= e($errors['id_categorie'] ?? '') ?></small>
            </div>
            <div>
                <label for="duree">Durée (minutes, 1 à 5) *</label>
                <input type="text" id="duree" name="duree" value="<?= e($val['duree'] ?? '') ?>">
                <small class="error" id="dureeError"><?= e($errors['duree'] ?? '') ?></small>
            </div>
            <div>
                <label for="niveau">Niveau *</label>
                <select id="niveau" name="niveau">
                    <option value="">-- Choisir --</option>
                    <?php foreach (Exercice::NIVEAUX as $k => $lib): ?>
                        <option value="<?= e($k) ?>" <?= ($val['niveau'] ?? '') === $k ? 'selected' : '' ?>><?= e($lib) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="error" id="niveauError"><?= e($errors['niveau'] ?? '') ?></small>
            </div>
        </div>

        <label for="instructions">Instructions * <span class="small muted">(une étape par ligne)</span></label>
        <textarea id="instructions" name="instructions" rows="6"><?= e($val['instructions'] ?? '') ?></textarea>
        <small class="error" id="instructionsError"><?= e($errors['instructions'] ?? '') ?></small>

        <label for="image">Image <span class="small muted">(JPG, PNG ou WEBP, 2 Mo max)</span></label>
        <?php if (!empty($editing['image'])): ?>
            <div class="current-image">
                <img class="thumb" src="<?= BASE_URL ?>/assets/uploads/exercices/<?= e($editing['image']) ?>" alt="">
                <label class="inline"><input type="checkbox" name="supprimer_image" value="1"> Supprimer l’image actuelle</label>
            </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
        <small class="error" id="imageError"><?= e($errors['image'] ?? '') ?></small>

        <div class="form-actions">
            <button type="submit" class="btn"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
            <a class="btn btn-ghost" href="<?= BASE_URL ?>/view/back/safespace/exercices.php">Annuler</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../_footer.php'; ?>
