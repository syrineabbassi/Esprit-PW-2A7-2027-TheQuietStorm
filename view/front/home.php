<?php
/**
 * view/front/home.php : accueil du front office.
 * Responsable : Fatma (version de départ pour pouvoir tester la connexion).
 */
require_once __DIR__ . '/../../config.php';
requireLogin();
$title = 'Accueil';
require __DIR__ . '/_header.php';
?>
<section class="hero">
    <p class="eyebrow">BONJOUR, ET BIENVENUE</p>
    <h1>Aujourd’hui, comment allez-vous ?</h1>
    <p class="muted">Un espace pour écouter ce que vous ressentez, comprendre et avancer.</p>
    <a class="btn" href="<?= BASE_URL ?>/view/front/safespace/index.php">Prendre 5 minutes pour moi</a>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
