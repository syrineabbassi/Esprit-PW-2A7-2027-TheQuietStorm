<?php
/**
 * controller/ExerciceController.php?action=add|edit|delete
 * Module 5 Minutes Safe Space (Sirine) : CRUD des exercices, réservé à l'admin.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/Exercice.php';
require_once __DIR__ . '/../model/Categorie.php';

requireAdmin();
$action = $_GET['action'] ?? '';
$list   = 'view/back/safespace/exercices.php';
$form   = 'view/back/safespace/exercice_form.php';

const UPLOAD_DIR = __DIR__ . '/../assets/uploads/exercices/';
const MAX_IMAGE  = 2 * 1024 * 1024; // 2 Mo

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($list);
}
checkCsrf();

/** Contrôle de saisie côté serveur : retourne [données propres, erreurs]. */
function validerExercice(array $post): array
{
    $d = [
        'nom_exercice' => trim($post['nom_exercice'] ?? ''),
        'description'  => trim($post['description'] ?? ''),
        'duree'        => trim($post['duree'] ?? ''),
        'instructions' => trim($post['instructions'] ?? ''),
        'niveau'       => $post['niveau'] ?? '',
        'id_categorie' => (int) ($post['id_categorie'] ?? 0),
    ];
    $err = [];

    if ($d['nom_exercice'] === '') {
        $err['nom_exercice'] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($d['nom_exercice']) < 3 || mb_strlen($d['nom_exercice']) > 100) {
        $err['nom_exercice'] = 'Le nom doit contenir entre 3 et 100 caractères.';
    }

    if ($d['description'] === '') {
        $err['description'] = 'La description est obligatoire.';
    } elseif (mb_strlen($d['description']) < 10 || mb_strlen($d['description']) > 255) {
        $err['description'] = 'La description doit contenir entre 10 et 255 caractères.';
    }

    if (!ctype_digit($d['duree']) || (int) $d['duree'] < 1 || (int) $d['duree'] > 5) {
        $err['duree'] = 'La durée doit être un nombre entier entre 1 et 5 minutes.';
    }
    $d['duree'] = (int) $d['duree'];

    $etapes = array_filter(array_map('trim', preg_split('/\R/', $d['instructions'])));
    if (count($etapes) < 2) {
        $err['instructions'] = 'Écrivez au moins 2 étapes (une étape par ligne).';
    }
    $d['instructions'] = implode("\n", $etapes);

    if (!isset(Exercice::NIVEAUX[$d['niveau']])) {
        $err['niveau'] = 'Choisissez un niveau.';
    }
    if (!Categorie::find($d['id_categorie'])) {
        $err['id_categorie'] = 'Choisissez une catégorie.';
    }
    return [$d, $err];
}

/**
 * Upload sécurisé de l'image : jpg, png ou webp, 2 Mo max, nom aléatoire.
 * Retourne [nomFichier|null, erreur|null]. null,null = pas d'image envoyée.
 */
function uploadImage(): array
{
    if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }
    $f = $_FILES['image'];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return [null, 'Erreur lors de l’envoi de l’image.'];
    }
    if ($f['size'] > MAX_IMAGE) {
        return [null, 'L’image ne doit pas dépasser 2 Mo.'];
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $info  = @getimagesize($f['tmp_name']);      // lit le vrai contenu, pas l'extension
    $mime  = $info['mime'] ?? '';
    if (!isset($types[$mime])) {
        return [null, 'Formats acceptés : JPG, PNG ou WEBP.'];
    }
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0775, true);
    }
    $nom = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $nom)) {
        return [null, 'Impossible d’enregistrer l’image.'];
    }
    return [$nom, null];
}

function supprimerImage(?string $nom): void
{
    if ($nom && is_file(UPLOAD_DIR . basename($nom))) {
        unlink(UPLOAD_DIR . basename($nom));
    }
}

// ---------------------------------------------------------------- ADD / EDIT
if ($action === 'add' || $action === 'edit') {
    $id      = (int) ($_POST['id_exercice'] ?? 0);
    $ancien  = null;
    if ($action === 'edit') {
        $ancien = Exercice::find($id);
        if (!$ancien) {
            flash('error', 'Exercice introuvable.');
            redirect($list);
        }
    }
    $retour = $form . ($action === 'edit' ? '?id=' . $id : '');

    [$d, $err] = validerExercice($_POST);
    if (!$err) {
        [$image, $errImg] = uploadImage();
        if ($errImg) {
            $err['image'] = $errImg;
        }
    }
    if ($err) {
        $_SESSION['errors'] = $err;
        $_SESSION['old']    = $_POST;
        flash('error', 'Le formulaire contient des erreurs.');
        redirect($retour);
    }

    if ($action === 'add') {
        $d['image'] = $image;
        Exercice::create($d);
        flash('success', 'Exercice ajouté.');
    } else {
        $d['image'] = $ancien['image'];
        if ($image) {                              // nouvelle image -> on remplace l'ancienne
            supprimerImage($ancien['image']);
            $d['image'] = $image;
        } elseif (!empty($_POST['supprimer_image'])) {
            supprimerImage($ancien['image']);
            $d['image'] = null;
        }
        Exercice::update($id, $d);
        flash('success', 'Exercice modifié.');
    }
    redirect($list);
}

// ---------------------------------------------------------------- DELETE
if ($action === 'delete') {
    $id  = (int) ($_POST['id_exercice'] ?? 0);
    $exo = Exercice::find($id);
    if (!$exo) {
        flash('error', 'Exercice introuvable.');
    } else {
        Exercice::delete($id);
        supprimerImage($exo['image']);
        flash('success', 'Exercice supprimé.');
    }
    redirect($list);
}

http_response_code(404);
echo 'Action inconnue.';
