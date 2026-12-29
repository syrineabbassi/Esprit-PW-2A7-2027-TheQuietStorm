<?php require_once __DIR__ . '/../../config.php'; redirectIfLogged();
require_once __DIR__ . '/../../controller/AuthController.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') (new AuthController())->register($_POST);
$old = $_SESSION['old'] ?? []; unset($_SESSION['old']);
$v = fn($k) => e($old[$k] ?? ''); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Inscription - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="auth">
<nav><strong>The Quiet Storm</strong><span><a href="login.php">Connexion</a></span></nav>
<div class="container"><div class="card">
<h2>Créer un compte</h2><?php showFlash(); ?>
<form method="post" data-validate action="register.php">
  <?= csrfField() ?>
  <label for="role">Je suis</label>
  <select name="role" id="role">
    <option value="utilisateur" <?= ($old['role'] ?? '') !== 'medecin' ? 'selected' : '' ?>>Une personne qui cherche du soutien</option>
    <option value="medecin" <?= ($old['role'] ?? '') === 'medecin' ? 'selected' : '' ?>>Un professionnel de santé</option>
  </select>
  <div class="row">
    <div><label for="nom">Nom</label><input id="nom" name="nom" data-rule="name" value="<?= $v('nom') ?>" data-required="true"></div>
    <div><label for="prenom">Prénom</label><input id="prenom" name="prenom" data-rule="name" value="<?= $v('prenom') ?>" data-required="true"></div>
  </div>
  <div id="blocPseudo"><label for="pseudo">Pseudo (anonyme, visible dans le Cercle d'entraide)</label><input id="pseudo" name="pseudo" data-rule="pseudo" data-req-role="utilisateur" value="<?= $v('pseudo') ?>"></div>
  <label for="email">E-mail</label><input id="email" type="text" inputmode="email" name="email" data-rule="email" value="<?= $v('email') ?>" data-required="true">
  <div class="row">
    <div><label for="mdp">Mot de passe</label><input id="mdp" type="password" name="mot_de_passe" data-rule="password" autocomplete="new-password" data-required="true"></div>
    <div><label for="confirm">Confirmer</label><input id="confirm" type="password" name="confirm" data-match="mot_de_passe" autocomplete="new-password" data-required="true"></div>
  </div>
  <p class="muted">8 caractères minimum, une majuscule et un chiffre.</p>
  <div class="row">
    <div><label for="tel">Téléphone</label><input id="tel" name="telephone" data-rule="phone" value="<?= $v('telephone') ?>"></div>
    <div><label for="dn">Date de naissance</label><input id="dn" type="date" name="date_naissance" data-rule="date" value="<?= $v('date_naissance') ?>"></div>
  </div>
  <label for="sexe">Sexe</label><select id="sexe" name="sexe"><option value="">--</option>
    <option value="homme" <?= ($old['sexe'] ?? '') === 'homme' ? 'selected' : '' ?>>Homme</option>
    <option value="femme" <?= ($old['sexe'] ?? '') === 'femme' ? 'selected' : '' ?>>Femme</option></select>
  <div id="blocUser"><label for="urg">Contact d'urgence (téléphone, optionnel)</label><input id="urg" name="contact_urgence" data-rule="phone" value="<?= $v('contact_urgence') ?>"></div>
  <div id="blocMedecin" class="row hidden">
    <div><label for="spe">Spécialité (psychiatre, psychologue, addictologue…)</label><input id="spe" name="specialite" data-rule="specialite" data-req-role="medecin" value="<?= $v('specialite') ?>"></div>
    <div><label for="ordre">N° d'ordre</label><input id="ordre" name="num_ordre" data-rule="ordre" data-req-role="medecin" value="<?= $v('num_ordre') ?>"></div>
  </div>
  <button>S'inscrire</button>
</form></div></div></body></html>
