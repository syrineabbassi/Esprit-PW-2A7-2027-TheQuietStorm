<?php
// Ajouter une catégorie (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
require_once __DIR__ . '/../../Model/Categorie.php';
exigerAdmin();

$errors = [];
$categorieC = new CategorieC();

$nom = $description = $icone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $nom         = trim($_POST['nom_categorie'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $icone       = trim($_POST['icone'] ?? '');

    $errors = $categorieC->controleSaisie($nom, $description, $icone);
    if (empty($errors)) {
        $categorie = new Categorie(null, $nom, $description !== '' ? $description : null, $icone !== '' ? $icone : null);
        $categorieC->addCategorie($categorie);
        setFlash('success', 'Catégorie ajoutée.');
        header('Location: categorieList.php');
        exit;
    }
}

$titre = 'Ajouter une catégorie';
$page  = 'categories';
require __DIR__ . '/header.php';
?>
<div class="card form-card">
    <form id="categorieForm" action="" method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

        <label for="nom_categorie">Nom *</label>
        <input type="text" id="nom_categorie" name="nom_categorie" value="<?= htmlspecialchars($nom) ?>">
        <small class="error" id="nom_categorieError"><?= htmlspecialchars($errors['nom_categorie'] ?? '') ?></small>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3"><?= htmlspecialchars($description) ?></textarea>
        <small class="error" id="descriptionError"><?= htmlspecialchars($errors['description'] ?? '') ?></small>

        <label for="icone">Icône (emoji)</label>
        <input type="text" id="icone" name="icone" value="<?= htmlspecialchars($icone) ?>" placeholder="🌿">
        <small class="error" id="iconeError"><?= htmlspecialchars($errors['icone'] ?? '') ?></small>

        <div class="form-actions">
            <button type="submit" class="btn">Ajouter</button>
            <a class="btn btn-ghost" href="categorieList.php">Retour</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/footer.php'; ?>
