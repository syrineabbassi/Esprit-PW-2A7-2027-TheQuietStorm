<?php require_once __DIR__ . '/../../config.php'; redirectIfLogged();
require_once __DIR__ . '/../../controller/AuthController.php';
require_once __DIR__ . '/../../controller/PasswordResetController.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') (new AuthController())->reset($_POST);
$token = (string)($_GET['token'] ?? '');
$valid = preg_match('/^[a-f0-9]{64}$/', $token) && (new PasswordResetController())->findValid(hash('sha256', $token)); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Nouveau mot de passe - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="auth">
<nav><strong>The Quiet Storm</strong><span><a href="login.php">Connexion</a></span></nav>
<div class="container" style="max-width:420px"><div class="card">
<h2>Nouveau mot de passe</h2><?php showFlash(); ?>
<?php if (!$valid): ?>
  <p>Ce lien est invalide ou a expiré.</p><a class="btn" href="forgot_password.php">Refaire une demande</a>
<?php else: ?>
<form method="post" data-validate action="reset_password.php?token=<?= e(urlencode($token)) ?>">
  <?= csrfField() ?><input type="hidden" name="token" value="<?= e($token) ?>">
  <label for="mdp">Nouveau mot de passe</label><input id="mdp" type="password" name="mot_de_passe" data-rule="resetPassword" autocomplete="new-password" data-required="true">
  <label for="confirm">Confirmer</label><input id="confirm" type="password" name="confirm" data-match="mot_de_passe" autocomplete="new-password" data-required="true">
  <p class="muted">8 à 72 caractères, une majuscule, une minuscule, un chiffre et un symbole.</p>
  <button>Enregistrer</button>
</form>
<?php endif; ?>
</div></div></body></html>
