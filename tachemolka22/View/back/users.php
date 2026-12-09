<?php
session_start();
require_once __DIR__ . '/../../Controller/UserC.php';

// Sécurité : la connexion du projet doit définir $_SESSION['role'] après authentification.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    exit('Accès refusé : cette page est réservée à l’administrateur.');
}

$userC = new UserC();
$message = '';
$erreurs = [];
$idSelectionne = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier_utilisateur'])) {
    $idPost = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $donnees = [
        'nom' => trim($_POST['nom'] ?? ''),
        'prenom' => trim($_POST['prenom'] ?? ''),
        'pseudo' => trim($_POST['pseudo'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'telephone' => trim($_POST['telephone'] ?? ''),
        'date_naissance' => trim($_POST['date_naissance'] ?? ''),
        'sexe' => trim($_POST['sexe'] ?? ''),
        'role' => trim($_POST['role'] ?? '')
    ];

    if (!$idPost) {
        $erreurs[] = 'Identifiant utilisateur invalide.';
    } else {
        $erreurs = $userC->validerProfil($donnees);
        if (!in_array($donnees['role'], ['utilisateur', 'medecin', 'admin'], true)) {
            $erreurs[] = 'Rôle invalide.';
        }
        if (empty($erreurs) && $userC->emailExiste($donnees['email'], $idPost)) {
            $erreurs[] = 'Cette adresse email est déjà utilisée par un autre compte.';
        }
        if (empty($erreurs)) {
            if ($userC->modifierUtilisateurAdmin($idPost, $donnees)) {
                $message = 'La fiche utilisateur a été modifiée avec succès.';
                $idSelectionne = $idPost;
            } else {
                $erreurs[] = 'La modification a échoué.';
            }
        }
    }
}

$utilisateurs = $userC->listerUtilisateurs();
$utilisateurSelectionne = null;
if ($idSelectionne) {
    $utilisateurSelectionne = $userC->afficherProfil($idSelectionne);
    if (!$utilisateurSelectionne) {
        $erreurs[] = 'Utilisateur introuvable.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Utilisateurs</title>
    <link rel="stylesheet" href="../../style.css">
</head>
<body>
    <h1>Gestion des utilisateurs</h1>
    <p>Back-office : consulter la fiche complète d’un utilisateur et modifier ses informations.</p>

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

    <h2>Liste des utilisateurs</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Email</th><th>Rôle</th><th>Action</th></tr>
        </thead>
        <tbody>
        <?php foreach ($utilisateurs as $u): ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= htmlspecialchars($u['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($u['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><a href="users.php?id=<?= (int) $u['id'] ?>">Voir / modifier</a></td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($utilisateurs)): ?>
            <tr><td colspan="6">Aucun utilisateur trouvé.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <?php if ($utilisateurSelectionne): ?>
        <h2>Fiche complète de l’utilisateur #<?= (int) $utilisateurSelectionne->getId() ?></h2>
        <?php if ($utilisateurSelectionne->getPhoto()): ?>
            <p>Photo enregistrée : <?= htmlspecialchars($utilisateurSelectionne->getPhoto(), ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form method="POST" novalidate>
            <input type="hidden" name="id" value="<?= (int) $utilisateurSelectionne->getId() ?>">
            <label>Nom :</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($utilisateurSelectionne->getNom() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

            <label>Prénom :</label>
            <input type="text" name="prenom" value="<?= htmlspecialchars($utilisateurSelectionne->getPrenom() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

            <label>Pseudo :</label>
            <input type="text" name="pseudo" value="<?= htmlspecialchars($utilisateurSelectionne->getPseudo() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

            <label>Email :</label>
            <input type="text" name="email" value="<?= htmlspecialchars($utilisateurSelectionne->getEmail() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

            <label>Téléphone :</label>
            <input type="text" name="telephone" value="<?= htmlspecialchars($utilisateurSelectionne->getTelephone() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

            <label>Date de naissance :</label>
            <input type="date" name="date_naissance" value="<?= htmlspecialchars($utilisateurSelectionne->getDateNaissance() ?? '', ENT_QUOTES, 'UTF-8') ?>"><br><br>

            <label>Sexe :</label>
            <select name="sexe">
                <option value="">Non précisé</option>
                <option value="homme" <?= $utilisateurSelectionne->getSexe() === 'homme' ? 'selected' : '' ?>>Homme</option>
                <option value="femme" <?= $utilisateurSelectionne->getSexe() === 'femme' ? 'selected' : '' ?>>Femme</option>
            </select><br><br>

            <label>Rôle :</label>
            <select name="role">
                <?php foreach (['utilisateur', 'medecin', 'admin'] as $role): ?>
                    <option value="<?= $role ?>" <?= $utilisateurSelectionne->getRole() === $role ? 'selected' : '' ?>><?= ucfirst($role) ?></option>
                <?php endforeach; ?>
            </select><br><br>

            <button type="submit" name="modifier_utilisateur">Enregistrer les modifications</button>
        </form>
    <?php endif; ?>
</body>
</html>
