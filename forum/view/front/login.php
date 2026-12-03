<?php require_once __DIR__ . '/../../config.php'; redirectIfLogged(); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Connexion - The Quiet Storm (Forum)</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script></head><body class="front">
<div class="container" style="max-width:520px"><?php showFlash(); ?>
<div class="card">
  <h2>Connexion <small class="muted">— démo du forum</small></h2>
  <form method="post" data-validate action="<?= BASE_URL ?>/controller/AuthController.php?action=login"><?= csrfField() ?>
    <label for="email">E-mail</label><input id="email" name="email" type="email" data-rule="email" required autocomplete="username">
    <label for="mot_de_passe">Mot de passe</label><input id="mot_de_passe" name="mot_de_passe" type="password" required autocomplete="current-password">
    <button>Se connecter</button>
  </form>
  <hr>
  <p class="muted"><strong>Comptes de démonstration</strong> (mot de passe : <code>Demo@1234</code>)</p>
  <table>
    <tr><th>Rôle</th><th>E-mail</th></tr>
    <tr><td>admin (modération)</td><td>admin@demo.tn</td></tr>
    <tr><td>utilisateur (alice_s)</td><td>alice@demo.tn</td></tr>
    <tr><td>utilisateur (bob_b)</td><td>bob@demo.tn</td></tr>
    <tr><td>utilisateur (carol_c)</td><td>carol@demo.tn</td></tr>
    <tr><td>médecin (Dr Sami Ben Salah)</td><td>medecin@demo.tn</td></tr>
  </table>
</div></div></body></html>
