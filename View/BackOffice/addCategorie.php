<?php
// Ajouter une catégorie (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
require_once __DIR__ . '/../../Model/Categorie.php';
exigerAdmin(); //// Vérifier que l'utilisateur connecté est un administrateur.
// Si ce n'est pas un administrateur, il ne peut pas accéder à cette page. 

$errors = [];
$categorieC = new CategorieC();//// Créer un nouveau objet de la classe CategorieC.
//CategorieC est une classe.Avec new, on crée un objet de cette classe pour pouvoir utiliser ses méthodes.

$nom = $description = $icone = ''; //// Initialiser trois variables avec une chaîne vide.

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Cette condition vérifie si le formulaire a été envoyé
    verifierCsrf(); //// Vérifier le jeton CSRF pour protéger le formulaire
// contre certaines attaques provenant d'autres sites

    $nom = trim($_POST['nom_categorie'] ?? '');// Récupérer le nom saisi dans le formulaire.
   // $_POST['nom_categorie'] récupère la valeur du champ.
   // ?? '' signifie que si le champ n'existe pas,on utilise une chaîne vide.
   // trim() supprime les espaces au début et à la fin.
   
    $description = trim($_POST['description'] ?? '');
    $icone  = trim($_POST['icone'] ?? '');

    $errors = $categorieC->controleSaisie($nom, $description, $icone);//Elle vérifie si les informations saisies sont correctes.
    if (empty($errors)) {
        $categorie = new Categorie(null, $nom, $description !== '' ? $description : null, $icone !== '' ? $icone : null);//Cette instruction crée un nouvel objet de la classe Categorie.
        $categorieC->addCategorie($categorie);//Ajouter la catégorie dans la base de données
        setFlash('success', 'Catégorie ajoutée.');//Afficher un message de succès
        header('Location: categorieList.php');//// Rediriger l'administrateur vers la liste des catégories.
        exit;
    }
}

$titre = 'Ajouter une catégorie';
$page  = 'categories';
require __DIR__ . '/header.php';
?>
// Création du formulaire HTML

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
