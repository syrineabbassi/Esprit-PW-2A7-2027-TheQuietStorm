<?php
// Accueil du front office (utilisateur connecté)
require_once __DIR__ . '/../../session.php';
exigerConnexion();

$titre = 'Accueil';
require __DIR__ . '/header.php';
?>
<section class="hero">
    <p class="eyebrow">BONJOUR, ET BIENVENUE</p>
    <h1>Aujourd’hui, comment allez-vous, <?= htmlspecialchars($_SESSION['pseudo']) ?> ?</h1>
    <p class="muted">Un espace pour écouter ce que vous ressentez, comprendre et avancer.</p>
    <a class="btn" href="safespace.php">Prendre 5 minutes pour moi</a>
</section>
<?php require __DIR__ . '/footer.php'; ?>
