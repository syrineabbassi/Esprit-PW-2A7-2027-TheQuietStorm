<?php
// Formulaire commun à addExercice.php et updateExercice.php
// Variables attendues : $v (valeurs), $errors, $categories, $imageActuelle, $bouton
?>
<div class="card form-card">
    <?php if (empty($categories)) { ?>
        <p class="flash flash-error">Créez d’abord une catégorie.</p>
    <?php } ?>

    <form id="exerciceForm" action="" method="POST" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

        <label for="nom_exercice">Nom de l’exercice *</label>
        <input type="text" id="nom_exercice" name="nom_exercice" value="<?= htmlspecialchars($v['nom_exercice']) ?>">
        <small class="error" id="nom_exerciceError"><?= htmlspecialchars($errors['nom_exercice'] ?? '') ?></small>

        <label for="description">Description courte *</label>
        <input type="text" id="description" name="description" value="<?= htmlspecialchars($v['description']) ?>">
        <small class="error" id="descriptionError"><?= htmlspecialchars($errors['description'] ?? '') ?></small>

        <div class="row">
            <div>
                <label for="id_categorie">Catégorie *</label>
                <select id="id_categorie" name="id_categorie">
                    <option value="">-- Choisir --</option>
                    <?php foreach ($categories as $c) { ?>
                        <option value="<?= (int) $c['id_categorie'] ?>" <?= (int) $v['id_categorie'] === (int) $c['id_categorie'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars(trim($c['icone'] . ' ' . $c['nom_categorie'])) ?>
                        </option>
                    <?php } ?>
                </select>
                <small class="error" id="id_categorieError"><?= htmlspecialchars($errors['id_categorie'] ?? '') ?></small>
            </div>
            <div>
                <label for="duree">Durée (minutes, 1 à 5) *</label>
                <input type="text" id="duree" name="duree" value="<?= htmlspecialchars($v['duree']) ?>">
                <small class="error" id="dureeError"><?= htmlspecialchars($errors['duree'] ?? '') ?></small>
            </div>
            <div>
                <label for="niveau">Niveau *</label>
                <select id="niveau" name="niveau">
                    <option value="">-- Choisir --</option>
                    <?php foreach (ExerciceC::NIVEAUX as $cle => $libelle) { ?>
                        <option value="<?= $cle ?>" <?= $v['niveau'] === $cle ? 'selected' : '' ?>><?= $libelle ?></option>
                    <?php } ?>
                </select>
                <small class="error" id="niveauError"><?= htmlspecialchars($errors['niveau'] ?? '') ?></small>
            </div>
        </div>

        <label for="instructions">Instructions * <span class="small muted">(une étape par ligne)</span></label>
        <textarea id="instructions" name="instructions" rows="6"><?= htmlspecialchars($v['instructions']) ?></textarea>
        <small class="error" id="instructionsError"><?= htmlspecialchars($errors['instructions'] ?? '') ?></small>

        <label for="image">Image <span class="small muted">(JPG, PNG ou WEBP, 2 Mo max)</span></label>
        <?php if (!empty($imageActuelle)) { ?>
            <div class="current-image">
                <img class="thumb" src="../../assets/uploads/exercices/<?= htmlspecialchars($imageActuelle) ?>" alt="">
                <label class="inline"><input type="checkbox" name="supprimer_image" value="1"> Supprimer l’image actuelle</label>
            </div>
        <?php } ?>
        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp">
        <small class="error" id="imageError"><?= htmlspecialchars($errors['image'] ?? '') ?></small>

        <div class="form-actions">
            <button type="submit" class="btn"><?= $bouton ?></button>
            <a class="btn btn-ghost" href="exerciceList.php">Retour</a>
        </div>
    </form>
</div>
