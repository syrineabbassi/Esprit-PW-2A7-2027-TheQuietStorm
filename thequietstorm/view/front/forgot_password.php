<?php require_once __DIR__ . '/../../config.php'; redirectIfLogged();
require_once __DIR__ . '/../../controller/AuthController.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') (new AuthController())->forgot($_POST);
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Mot de passe oublié - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="auth">
<nav><strong>The Quiet Storm</strong><span><a href="login.php">Connexion</a></span></nav>
<div class="container" style="max-width:420px"><div class="card">
<h2>Mot de passe oublié</h2><?php showFlash(); showDevLink(); ?>
<p class="muted">Saisissez votre e-mail : si un compte existe, vous recevrez un lien valable <?= RESET_TOKEN_MINUTES ?> minutes.</p>
<form method="post" data-validate action="forgot_password.php">
  <?= csrfField() ?>
  <label for="email">E-mail</label><input id="email" type="text" inputmode="email" name="email" data-rule="email" data-required="true">
  <button>Envoyer le lien</button>
</form></div></div></body></html>
