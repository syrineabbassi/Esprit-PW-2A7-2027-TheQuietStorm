<?php
/**
 * view/back/safespace/exercice_form.php : ajouter ou modifier un exercice (Sirine).
 * Attend : $editing (?ExerciceModel), $categories (CategorieModel[]), $errors, $old, $csrfToken
 */
// Valeurs du formulaire : saisie précédente (si erreurs), sinon l'exercice modifié
$v = [
    'nom_exercice' => $old['nom_exercice'] ?? ($editing ? $editing->getNomExercice() : ''),
    'description'  => $old['description'] ?? ($editing ? $editing->getDescription() : ''),
    'duree'        => $old['duree'] ?? ($editing ? (string) $editing->getDuree() : ''),
    'instructions' => $old['instructions'] ?? ($editing ? $editing->getInstructions() : ''),
    'niveau'       => $old['niveau'] ?? ($editing ? $editing->getNiveau() : ''),
    'id_categorie' => (int) ($old['id_categorie'] ?? ($editing ? $editing->getIdCategorie() : 0)),
];
$err = fn(string $champ) => htmlspecialchars($errors[$champ] ?? '', ENT_QUOTES, 'UTF-8');
ob_start();
?>
<div class="card form-card">
    <?php if (empty($categories)): ?>
        <p class="flash flash-error">Créez d’abord une catégorie.</p>
    <?php endif; ?>
    <?php if (!empty($errors['global'])): ?>
        <p class="flash flash-error"><?= $err('global') ?></p>
    <?php endif; ?>

    <form id="exerciceForm" method="POST" enctype="multipart/form-data" novalidate
          action="index.php?action=<?= $editing ? 'exercice_edit' : 'exercice_add' ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($editing): ?>
            <input type="hidden" name="id_exercice" value="<?= $editing->getId() ?>">
        <?php endif; ?>

        <label for="nom_exercice">Nom de l’exercice *</label>
        <input type="text" id="nom_exercice" name="nom_exercice" value="<?= htmlspecialchars($v['nom_exercice'], ENT_QUOTES, 'UTF-8') ?>">
        <small class="error" id="nom_exerciceError"><?= $err('nom_exercice') ?></small>

        <label for="description">Description courte *</label>
        <input type="text" id="description" name="description" value="<?= htmlspecialchars($v['description'], ENT_QUOTES, 'UTF-8') ?>">
        <small class="error" id="descriptionError"><?= $err('description') ?></small>

        <div class="row">
            <div>
                <label for="id_categorie">Catégorie *</label>
                <select id="id_categorie" name="id_categorie">
                    <option value="">-- Choisir --</option>
                    <?php foreach ($categories as $c): /** @var CategorieModel $c */ ?>
                        <option value="<?= $c->getId() ?>" <?= $v['id_categorie'] === $c->getId() ? 'selected' : '' ?>>
                            <?= htmlspecialchars(trim(($c->getIcone() ?? '') . ' ' . $c->getNomCategorie()), ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small class="error" id="id_categorieError"><?= $err('id_categorie') ?></small>
            </div>
            <div>
                <label for="duree">Durée (minutes, 1 à 5) *</label>
                <input type="text" id="duree" name="duree" value="<?= htmlspecialchars($v['duree'], ENT_QUOTES, 'UTF-8') ?>">
                <small class="error" id="dureeError"><?= $err('duree') ?></small>
            </div>
            <div>
                <label for="niveau">Niveau *</label>
                <select id="niveau" name="niveau">
                    <option value="">-- Choisir --</option>
                    <?php foreach (ExerciceModel::NIVEAUX as $cle => $libelle): ?>
                        <option value="<?= $cle ?>" <?= $v['niveau'] === $cle ? 'selected' : '' ?>><?= $libelle ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="error" id="niveauError"><?= $err('niveau') ?></small>
            </div>
        </div>

        <label for="instructions">Instructions * <span class="small muted">(une étape par ligne)</span></label>
        <textarea id="instructions" name="instructions" rows="6"><?= htmlspecialchars($v['instructions'], ENT_QUOTES, 'UTF-8') ?></textarea>
        <small class="error" id="instructionsError"><?= $err('instructions') ?></small>

        <label for="image">Image <span class="small muted">(JPG, PNG ou WEBP, 2 Mo max)</span></label>
        <?php if ($editing && $editing->getImage()): ?>
            <div class="current-image">
                <img class="thumb" src="assets/uploads/exercices/<?= htmlspecialchars($editing->getImage(), ENT_QUOTES, 'UTF-8') ?>" alt="">
                <label class="inline"><input type="checkbox" name="supprimer_image" value="1"> Supprimer l’image actuelle</label>
            </div>
        <?php endif; ?>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
        <small class="error" id="imageError"><?= $err('image') ?></small>

        <div class="form-actions">
            <button type="submit" class="btn"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
            <a class="btn btn-ghost" href="index.php?action=admin_exercices">Annuler</a>
        </div>
    </form>
</div>
<?php
$content    = ob_get_clean();
$title      = $editing ? 'Modifier un exercice' : 'Ajouter un exercice';
$activePage = 'exercices';
require __DIR__ . '/../layout_admin.php';
