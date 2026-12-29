<?php require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controller/UserController.php';
requireAdmin();
$uc = new UserController();
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') $uc->save($_POST, $id);
$u = $id ? $uc->findById($id) : null;
if ($id && !$u) { flash('error', 'Utilisateur introuvable.'); redirect('view/back/users.php'); }
$old = $_SESSION['old'] ?? []; unset($_SESSION['old']);
$g = fn($k) => e($u[$k] ?? $old[$k] ?? '');
$curRole = $u['role'] ?? $old['role'] ?? 'utilisateur'; $curSexe = $u['sexe'] ?? $old['sexe'] ?? ''; ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= $u ? 'Modifier' : 'Ajouter' ?> un utilisateur</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="admin">
<?php include __DIR__ . '/_nav.php'; ?>
<div class="container"><div class="card">
<h2><?= $u ? 'Modifier' : 'Ajouter' ?> un utilisateur</h2><?php showFlash(); ?>
<form method="post" data-validate action="user_form.php<?= $id ? '?id=' . $id : '' ?>">
  <?= csrfField() ?><input type="hidden" name="id_user" value="<?= $id ?>">
  <div class="row">
    <div><label for="nom">Nom</label><input id="nom" name="nom" data-rule="name" value="<?= $g('nom') ?>" data-required="true"></div>
    <div><label for="prenom">Prénom</label><input id="prenom" name="prenom" data-rule="name" value="<?= $g('prenom') ?>" data-required="true"></div>
  </div>
  <div class="row">
    <div><label for="pseudo">Pseudo (obligatoire pour un utilisateur)</label><input id="pseudo" name="pseudo" data-rule="pseudo" data-req-role="utilisateur" value="<?= $g('pseudo') ?>"></div>
    <div><label for="email">E-mail</label><input id="email" type="text" inputmode="email" name="email" data-rule="email" value="<?= $g('email') ?>" data-required="true"></div>
  </div>
  <div class="row">
    <div><label for="role">Rôle</label><select id="role" name="role"><?php foreach (roles() as $r): ?>
      <option value="<?= $r ?>" <?= $curRole === $r ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?></select></div>
    <div><label for="statut">Statut</label><select id="statut" name="statut"><?php foreach (statuts() as $s): ?>
      <option value="<?= $s ?>" <?= ($u['statut'] ?? 'actif') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></div>
  </div>
  <?php if (!$u): ?>
  <div class="row">
    <div><label for="mdp">Mot de passe</label><input id="mdp" type="password" name="mot_de_passe" data-rule="password" autocomplete="new-password" data-required="true"></div>
    <div><label for="confirm">Confirmer</label><input id="confirm" type="password" name="confirm" data-match="mot_de_passe" autocomplete="new-password" data-required="true"></div>
  </div>
  <?php else: ?>
  <label for="nouveau">Nouveau mot de passe (laisser vide pour ne pas changer)</label><input id="nouveau" type="password" name="nouveau_mdp" data-rule="password" autocomplete="new-password">
  <?php endif; ?>
  <div class="row">
    <div><label for="tel">Téléphone</label><input id="tel" name="telephone" data-rule="phone" value="<?= $g('telephone') ?>"></div>
    <div><label for="dn">Date de naissance</label><input id="dn" type="date" name="date_naissance" data-rule="date" value="<?= $g('date_naissance') ?>"></div>
  </div>
  <div class="row">
    <div><label for="sexe">Sexe</label><select id="sexe" name="sexe"><option value="">--</option>
      <option value="homme" <?= $curSexe==='homme'?'selected':'' ?>>Homme</option>
      <option value="femme" <?= $curSexe==='femme'?'selected':'' ?>>Femme</option></select></div>
    <div><label for="urg">Contact d'urgence</label><input id="urg" name="contact_urgence" data-rule="phone" value="<?= $g('contact_urgence') ?>"></div>
  </div>
  <div class="row">
    <div><label for="spe">Spécialité (médecin)</label><input id="spe" name="specialite" data-rule="specialite" data-req-role="medecin" value="<?= $g('specialite') ?>"></div>
    <div><label for="ordre">N° d'ordre (médecin)</label><input id="ordre" name="num_ordre" data-rule="ordre" data-req-role="medecin" value="<?= $g('num_ordre') ?>"></div>
  </div>
  <button>Enregistrer</button> <a class="btn btn-grey" href="users.php">Annuler</a>
</form></div></div></body></html>
