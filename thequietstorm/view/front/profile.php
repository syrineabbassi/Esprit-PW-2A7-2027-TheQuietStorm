<?php require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controller/UserController.php';
requireLogin();
$uc = new UserController();
$action = (string)($_GET['action'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'updateProfile': $uc->updateProfile($_POST); break;
        case 'updatePhoto':   $uc->updatePhoto($_FILES['photo'] ?? null); break;
        case 'deleteAccount': $uc->deleteAccount($_POST); break;
        case 'deactivate':    $uc->deactivate($_POST); break;
        case 'exportMyData':  $uc->exportMyData((int)currentUser()['id']); break;
        default: redirect('view/front/profile.php');
    }
}
$u = $uc->findById((int)currentUser()['id']); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Mon profil - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="<?= bodyClass('profile') ?>">
<?php include __DIR__ . '/_header.php'; ?>
<div class="container"><?php showFlash(); ?>
<div class="card"><h2>Photo de profil</h2>
  <?php if ($u['photo']): ?><img class="avatar" src="<?= BASE_URL ?>/assets/uploads/<?= e($u['photo']) ?>" alt="photo">
  <?php else: ?><div class="avatar"></div><?php endif; ?>
  <form method="post" data-validate enctype="multipart/form-data" action="profile.php?action=updatePhoto">
    <?= csrfField() ?><input type="file" name="photo" accept="image/jpeg,image/png,image/webp" data-required="true">
    <button>Changer la photo</button>
  </form></div>

<div class="card"><h2>Mes informations</h2>
<form method="post" data-validate action="profile.php?action=updateProfile">
  <?= csrfField() ?>
  <div class="row">
    <div><label for="nom">Nom</label><input id="nom" name="nom" data-rule="name" value="<?= e($u['nom']) ?>" data-required="true"></div>
    <div><label for="prenom">Prénom</label><input id="prenom" name="prenom" data-rule="name" value="<?= e($u['prenom']) ?>" data-required="true"></div>
  </div>
  <?php if ($u['role'] === 'utilisateur'): ?>
    <label for="pseudo">Pseudo</label><input id="pseudo" name="pseudo" data-rule="pseudo" value="<?= e($u['pseudo']) ?>" data-required="true">
  <?php endif; ?>
  <label for="email">E-mail</label><input id="email" type="text" inputmode="email" name="email" data-rule="email" value="<?= e($u['email']) ?>" data-required="true">
  <div class="row">
    <div><label for="tel">Téléphone</label><input id="tel" name="telephone" data-rule="phone" value="<?= e($u['telephone']) ?>"></div>
    <div><label for="dn">Date de naissance</label><input id="dn" type="date" name="date_naissance" data-rule="date" value="<?= e($u['date_naissance']) ?>"></div>
  </div>
  <label for="sexe">Sexe</label><select id="sexe" name="sexe"><option value="">--</option>
    <option value="homme" <?= $u['sexe']==='homme'?'selected':'' ?>>Homme</option>
    <option value="femme" <?= $u['sexe']==='femme'?'selected':'' ?>>Femme</option></select>
  <?php if ($u['role'] === 'medecin'): ?>
  <div class="row">
    <div><label for="spe">Spécialité</label><input id="spe" name="specialite" data-rule="specialite" value="<?= e($u['specialite']) ?>" data-required="true"></div>
    <div><label for="ordre">N° d'ordre</label><input id="ordre" name="num_ordre" data-rule="ordre" value="<?= e($u['num_ordre']) ?>" data-required="true"></div>
  </div>
  <?php elseif ($u['role'] === 'utilisateur'): ?>
    <label for="urg">Contact d'urgence (téléphone)</label><input id="urg" name="contact_urgence" data-rule="phone" value="<?= e($u['contact_urgence']) ?>">
  <?php endif; ?>
  <hr><h4>Changer le mot de passe (optionnel)</h4>
  <div class="row">
    <div><label for="ancien">Ancien</label><input id="ancien" type="password" name="ancien_mdp" data-req-if="nouveau_mdp" autocomplete="current-password"></div>
    <div><label for="nouveau">Nouveau</label><input id="nouveau" type="password" name="nouveau_mdp" data-rule="password" autocomplete="new-password"></div>
  </div>
  <button>Enregistrer</button>
</form></div>

<div class="card"><h2>Mes données</h2>
  <p class="muted">Téléchargez une copie de vos informations personnelles et de vos dernières connexions (fichier JSON).</p>
  <form method="post" action="profile.php?action=exportMyData">
    <?= csrfField() ?><button class="btn-grey">Télécharger mes données</button>
  </form></div>

<?php if ($u['role'] !== 'admin'): ?>
<div class="card"><h2>Désactiver mon compte</h2>
  <p class="muted">Mettez votre compte en pause : vous serez déconnecté et votre profil ne sera plus actif. Il suffit de vous reconnecter avec votre mot de passe pour le réactiver.</p>
<form method="post" data-validate data-confirm="Désactiver votre compte ? Vous pourrez le réactiver en vous reconnectant." action="profile.php?action=deactivate">
  <?= csrfField() ?><label for="mdp-deact">Confirmez avec votre mot de passe</label><input id="mdp-deact" type="password" name="mot_de_passe" data-rule="filled" autocomplete="current-password" data-required="true">
  <button class="btn-orange">Désactiver temporairement</button>
</form></div>

<div class="card"><h2>Supprimer mon compte</h2>
<form method="post" data-validate data-confirm="Cette action est définitive. Continuer ?" action="profile.php?action=deleteAccount">
  <?= csrfField() ?><label for="mdp-del">Confirmez avec votre mot de passe</label><input id="mdp-del" type="password" name="mot_de_passe" data-rule="filled" autocomplete="current-password" data-required="true">
  <button class="btn-red">Supprimer définitivement</button>
</form></div>
<?php endif; ?>
</div></body></html>
