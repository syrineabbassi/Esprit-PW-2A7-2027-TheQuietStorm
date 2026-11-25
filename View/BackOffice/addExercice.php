<?php
// Ajouter un exercice (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/ExerciceC.php';
require_once __DIR__ . '/../../Controller/CategorieC.php';
require_once __DIR__ . '/../../Model/Exercice.php';
exigerAdmin();

$errors     = [];
$exerciceC  = new ExerciceC();
$categories = (new CategorieC())->listeCategories();

$v = ['nom_exercice' => '', 'description' => '', 'duree' => '', 'instructions' => '', 'niveau' => '', 'id_categorie' => 0];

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
    if (empty($errors)) {
        [$image, $erreurImage] = $exerciceC->uploadImage($_FILES['image'] ?? null);
        if ($erreurImage) {
            $errors['image'] = $erreurImage;
        }
    }

    if (empty($errors)) {
        $etapes = array_filter(array_map('trim', preg_split('/\R/', $v['instructions'])));
        $exercice = new Exercice(
            null,
            $v['nom_exercice'],
            $v['description'],
            (int) $v['duree'],
            implode("\n", $etapes),
            $image,
            $v['niveau'],
            $v['id_categorie']
        );
        $exerciceC->addExercice($exercice);
        setFlash('success', 'Exercice ajouté.');
        header('Location: exerciceList.php');
        exit;
    }
}

$imageActuelle = null;
$bouton = 'Ajouter';
$titre  = 'Ajouter un exercice';
$page   = 'exercices';
require __DIR__ . '/header.php';
require __DIR__ . '/exerciceForm.php';
require __DIR__ . '/footer.php';
