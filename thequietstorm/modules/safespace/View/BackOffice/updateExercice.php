<?php
// Modifier un exercice (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/ExerciceC.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
require_once __DIR__ . '/../../Model/Exercice.php';
exigerAdmin();

$errors     = [];
$exerciceC  = new ExerciceC();
$categories = (new CategorieC())->listeCategories();

$id = (int) ($_GET['id'] ?? 0);
$exerciceActuel = $exerciceC->getExercice($id);
if (!$exerciceActuel) {
    setFlash('error', 'Exercice introuvable.');
    header('Location: exerciceList.php');
    exit;
}

// Valeurs du formulaire : celles de la base au départ
$v = [
    'nom_exercice' => $exerciceActuel['nom_exercice'],
    'description'  => $exerciceActuel['description'],
    'duree'        => (string) $exerciceActuel['duree'],
    'instructions' => $exerciceActuel['instructions'],
    'niveau'       => $exerciceActuel['niveau'],
    'id_categorie' => (int) $exerciceActuel['id_categorie']
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $v = [
        'nom_exercice' => trim($_POST['nom_exercice'] ?? ''),
        'description'  => trim($_POST['description'] ?? ''),
        'duree'        => trim($_POST['duree'] ?? ''),
        'instructions' => trim($_POST['instructions'] ?? ''),
        'niveau'       => $_POST['niveau'] ?? '',
        'id_categorie' => (int) ($_POST['id_categorie'] ?? 0)
    ];

    $errors = $exerciceC->controleSaisie($_POST);
    $nouvelleImage = null;
    if (empty($errors)) {
        [$nouvelleImage, $erreurImage] = $exerciceC->uploadImage($_FILES['image'] ?? null);
        if ($erreurImage) {
            $errors['image'] = $erreurImage;
        }
    }

    if (empty($errors)) {
        // Image : nouvelle -> remplace l'ancienne ; case cochée -> supprimée ; sinon -> on garde
        $image = $exerciceActuel['image'];
        if ($nouvelleImage) {
            $exerciceC->supprimerImage($exerciceActuel['image']);
            $image = $nouvelleImage;
        } elseif (!empty($_POST['supprimer_image'])) {
            $exerciceC->supprimerImage($exerciceActuel['image']);
            $image = null;
        }

        $etapes = array_filter(array_map('trim', preg_split('/\R/', $v['instructions'])));
        $exercice = new Exercice(
            $id,
            $v['nom_exercice'],
            $v['description'],
            (int) $v['duree'],
            implode("\n", $etapes),
            $image,
            $v['niveau'],
            $v['id_categorie']
        );
        $exerciceC->updateExercice($exercice, $id);
        setFlash('success', 'Exercice modifié.');
        header('Location: exerciceList.php');
        exit;
    }
}

$imageActuelle = $exerciceActuel['image'];
$bouton = 'Enregistrer';
$titre  = 'Modifier un exercice';
$page   = 'exercices';
require __DIR__ . '/header.php';
require __DIR__ . '/exerciceForm.php';
require __DIR__ . '/footer.php';
