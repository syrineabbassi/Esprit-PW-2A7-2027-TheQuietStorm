<?php
/**
 * controller/CategorieController.php?action=add|edit|delete
 * Module 5 Minutes Safe Space (Sirine) : CRUD des catégories, réservé à l'admin.
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/Categorie.php';

requireAdmin();
$action = $_GET['action'] ?? '';
$back   = 'view/back/safespace/categories.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($back);
}
checkCsrf();

/** Contrôle de saisie : retourne [données propres, erreurs]. */
function validerCategorie(array $post, int $id = 0): array
{
    $d = [
        'nom_categorie' => trim($post['nom_categorie'] ?? ''),
        'description'   => trim($post['description'] ?? ''),
        'icone'         => trim($post['icone'] ?? ''),
    ];
    $err = [];

    if ($d['nom_categorie'] === '') {
        $err['nom_categorie'] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($d['nom_categorie']) < 3 || mb_strlen($d['nom_categorie']) > 50) {
        $err['nom_categorie'] = 'Le nom doit contenir entre 3 et 50 caractères.';
    } elseif (!preg_match('/^[\p{L}\s\'-]+$/u', $d['nom_categorie'])) {
        $err['nom_categorie'] = 'Le nom ne peut contenir que des lettres, espaces, apostrophes ou tirets.';
    } elseif (Categorie::nameExists($d['nom_categorie'], $id)) {
        $err['nom_categorie'] = 'Cette catégorie existe déjà.';
    }
    if (mb_strlen($d['description']) > 255) {
        $err['description'] = 'La description ne doit pas dépasser 255 caractères.';
    }
    if (mb_strlen($d['icone']) > 10) {
        $err['icone'] = 'L’icône doit être un emoji (10 caractères max).';
    }
    $d['description'] = $d['description'] === '' ? null : $d['description'];
    $d['icone']       = $d['icone'] === '' ? null : $d['icone'];
    return [$d, $err];
}

// ---------------------------------------------------------------- ADD
if ($action === 'add') {
    [$d, $err] = validerCategorie($_POST);
    if ($err) {
        $_SESSION['errors'] = $err;
        $_SESSION['old']    = $_POST;
        flash('error', 'Le formulaire contient des erreurs.');
        redirect($back);
    }
    Categorie::create($d);
    flash('success', 'Catégorie ajoutée.');
    redirect($back);
}

// ---------------------------------------------------------------- EDIT
if ($action === 'edit') {
    $id = (int) ($_POST['id_categorie'] ?? 0);
    if (!Categorie::find($id)) {
        flash('error', 'Catégorie introuvable.');
        redirect($back);
    }
    [$d, $err] = validerCategorie($_POST, $id);
    if ($err) {
        $_SESSION['errors'] = $err;
        $_SESSION['old']    = $_POST;
        flash('error', 'Le formulaire contient des erreurs.');
        redirect($back . '?edit=' . $id);
    }
    Categorie::update($id, $d);
    flash('success', 'Catégorie modifiée.');
    redirect($back);
}

// ---------------------------------------------------------------- DELETE
if ($action === 'delete') {
    $id = (int) ($_POST['id_categorie'] ?? 0);
    if (!Categorie::find($id)) {
        flash('error', 'Catégorie introuvable.');
    } else {
        Categorie::delete($id);
        flash('success', 'Catégorie supprimée (avec ses exercices).');
    }
    redirect($back);
}

http_response_code(404);
echo 'Action inconnue.';
