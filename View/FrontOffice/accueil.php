<?php
// Accueil du front office (utilisateur connecté)
require_once __DIR__ . '/../../session.php';
exigerConnexion();

$titre = 'Accueil';
require __DIR__ . '/header.php';
?>
<section class="home-hero">
    <div class="home-hero-content">
        <h1>Aujourd’hui,<br>comment allez-vous&nbsp;?</h1>
        <p class="home-intro">Un espace pour prendre un moment pour vous, explorer ce qui vous aide et avancer à votre rythme.</p>
        <a class="btn home-cta" href="safespace.php">Découvrir le Safe Space <span aria-hidden="true">→</span></a>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
