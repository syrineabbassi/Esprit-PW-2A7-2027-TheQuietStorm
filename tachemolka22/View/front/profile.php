<?php
require_once __DIR__ . '/../../Controller/UserC.php';

$userC = new UserC();
// Démonstration : remplacer cet identifiant fixe par $_SESSION['user_id'] après la connexion.
$idUser = 1;
$user = $userC->afficherProfil($idUser);
$message = '';
$erreurs = [];

if (!$user) {
    die('Profil introuvable. Vérifiez que la base de données a été importée et que l’utilisateur existe.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier'])) {
    $donnees = [
        'nom' => trim($_POST['nom'] ?? ''),
        'prenom' => trim($_POST['prenom'] ?? ''),
        'pseudo' => trim($_POST['pseudo'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''),
        'date_naissance' => trim($_POST['date_naissance'] ?? ''),
        'sexe' => trim($_POST['sexe'] ?? '')
    ];

    $erreurs = $userC->validerProfil($donnees);
    if (empty($erreurs) && $userC->emailExiste($donnees['email'], $idUser)) {
        $erreurs[] = 'Cette adresse email est déjà utilisée par un autre compte.';
    }

    if (empty($erreurs)) {
        $userModifie = new User(
            $idUser, $donnees['nom'], $donnees['prenom'], $donnees['pseudo'],
            $donnees['email'], $donnees['telephone'], $donnees['date_naissance'],
            $donnees['sexe'], $user->getPhoto(), $user->getRole()
        );
        if ($userC->modifierProfil($userModifie)) {
            $message = 'Profil modifié avec succès.';
            $user = $userC->afficherProfil($idUser);
        } else {
            $erreurs[] = 'La modification du profil a échoué.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changer_mdp'])) {
    $ancien = $_POST['ancien_mdp'] ?? '';
    $nouveau = $_POST['nouveau_mdp'] ?? '';
    $confirmation = $_POST['confirmation_mdp'] ?? '';

    if ($ancien === '' || !$userC->verifierAncienMotDePasse($idUser, $ancien)) {
        $erreurs[] = 'L’ancien mot de passe est incorrect.';
    } elseif (strlen($nouveau) < 8) {
        $erreurs[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
    } elseif ($nouveau !== $confirmation) {
        $erreurs[] = 'La confirmation du nouveau mot de passe ne correspond pas.';
    } elseif ($nouveau === $ancien) {
        $erreurs[] = 'Le nouveau mot de passe doit être différent de l’ancien.';
    } else {
        $userC->modifierMotDePasse($idUser, $nouveau);
        $message = 'Mot de passe modifié avec succès.';
        $user = $userC->afficherProfil($idUser);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['changer_photo'])) {
    if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
        $erreurs[] = 'Veuillez choisir une photo valide.';
    } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
        $erreurs[] = 'La photo ne doit pas dépasser 2 Mo.';
    } else {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $typeMime = $finfo->file($_FILES['photo']['tmp_name']);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

        if (!isset($extensions[$typeMime]) || @getimagesize($_FILES['photo']['tmp_name']) === false) {
            $erreurs[] = 'Format non accepté. Choisissez une image JPG ou PNG.';
        } else {
            $nomPhoto = bin2hex(random_bytes(16)) . '.' . $extensions[$typeMime];
            $dossier = __DIR__ . '/../../uploads/';
            if (!is_dir($dossier) && !mkdir($dossier, 0755, true)) {
                $erreurs[] = 'Impossible de créer le dossier des photos.';
            } elseif (move_uploaded_file($_FILES['photo']['tmp_name'], $dossier . $nomPhoto)) {
                if ($userC->modifierPhoto($idUser, $nomPhoto)) {
                    $anciennePhoto = $user->getPhoto();
                    if ($anciennePhoto && is_file($dossier . basename($anciennePhoto))) {
                        @unlink($dossier . basename($anciennePhoto));
                    }
                    $message = 'Photo modifiée avec succès.';
                    $user = $userC->afficherProfil($idUser);
                } else {
                    @unlink($dossier . $nomPhoto);
                    $erreurs[] = 'Impossible d’enregistrer la photo dans la base de données.';
                }
            } else {
                $erreurs[] = 'Erreur lors de l’enregistrement de la photo.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <h1>Mon profil</h1>

    <?php if ($message !== ''): ?>
        <p class="success"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <?php if (!empty($erreurs)): ?>
        <div class="errors">
            <?php foreach ($erreurs as $erreur): ?>
                <p><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2>Photo de profil</h2>
    <?php if ($user->getPhoto() && is_file(__DIR__ . '/../../uploads/' . basename($user->getPhoto()))): ?>
        <img src="../../uploads/<?= htmlspecialchars(basename($user->getPhoto()), ENT_QUOTES, 'UTF-8') ?>" width="120" alt="Photo de profil"><br><br>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data" novalidate>
        <input type="file" name="photo">
        <button type="submit" name="changer_photo">Changer la photo</button>
    </form>

    <h2>Modifier mes informations</h2>
    <form method="POST" novalidate>
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($user->getNom() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Prénom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($user->getPrenom() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Pseudo :</label>
        <input type="text" name="pseudo" value="<?= htmlspecialchars($user->getPseudo() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Email :</label>
        <input type="text" name="email" value="<?= htmlspecialchars($user->getEmail() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Téléphone :</label>
        <input type="text" name="telephone" value="<?= htmlspecialchars($user->getTelephone() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Date de naissance :</label>
        <input type="date" name="date_naissance" value="<?= htmlspecialchars($user->getDateNaissance() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

        <label>Sexe :</label>
        <select name="sexe">
            <option value="">Non précisé</option>
            <option value="homme" <?= $user->getSexe() === 'homme' ? 'selected' : '' ?>>Homme</option>
            <option value="femme" <?= $user->getSexe() === 'femme' ? 'selected' : '' ?>>Femme</option>
        </select><br><br>

        <button type="submit" name="modifier">Enregistrer</button>
    </form>

    <h2>Changer mon mot de passe</h2>
    <form method="POST" novalidate>
        <label>Ancien mot de passe :</label>
        <input type="password" name="ancien_mdp"><br><br>

        <label>Nouveau mot de passe :</label>
        <input type="password" name="nouveau_mdp"><br><br>

        <label>Confirmer le nouveau mot de passe :</label>
        <input type="password" name="confirmation_mdp"><br><br>

        <button type="submit" name="changer_mdp">Changer le mot de passe</button>
    </form>
</body>
</html>
