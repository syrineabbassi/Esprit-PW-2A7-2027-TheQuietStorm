<?php require_once __DIR__ . '/../../config.php'; redirectIfLogged();
require_once __DIR__ . '/../../controller/AuthController.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') (new AuthController())->login($_POST);
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Connexion - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="auth">
<nav><strong>The Quiet Storm</strong><span><a href="register.php">Inscription</a></span></nav>
<div class="container" style="max-width:420px"><div class="card">
<h2>Connexion</h2><?php showFlash(); ?>
<form method="post" data-validate action="login.php">
  <?= csrfField() ?>
  <label for="email">E-mail</label><input id="email" type="text" inputmode="email" name="email" data-rule="email" autocomplete="username" data-required="true">
  <label for="mdp">Mot de passe</label><input id="mdp" type="password" name="mot_de_passe" data-rule="filled" autocomplete="current-password" data-required="true">
  <button>Se connecter</button>
</form>
<p class="muted"><a href="forgot_password.php">Mot de passe oublié ?</a> · <a href="register.php">Créer un compte</a></p>
</div></div></body></html>
