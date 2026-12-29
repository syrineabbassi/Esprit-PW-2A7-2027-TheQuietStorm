<?php require_once __DIR__ . '/../../config.php';
if (isLogged()) redirectIfLogged();   // déjà connecté : on va directement à son espace
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=5">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/front.css?v=4"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head>
<body>

<div class="barre">
  <a class="logo" href="accueil.php">⛈ The Quiet Storm</a>
  <a href="#espaces">Espaces</a>
  <a href="#contact">Contact</a>
  <span class="droite">
    <a href="login.php">Connexion</a>
    <a href="register.php">Inscription</a>
  </span>
</div>

<div class="hero">
  <svg class="deco" viewBox="0 0 400 400" aria-hidden="true">
    <g fill="#5A334A">
      <circle cx="140" cy="230" r="70"/>
      <circle cx="215" cy="170" r="95"/>
      <circle cx="305" cy="220" r="75"/>
      <rect x="140" y="230" width="165" height="75" rx="10"/>
    </g>
    <polygon points="225,215 175,300 215,300 195,370 270,265 228,265 250,215" fill="#F4EFE6"/>
  </svg>
  <span class="bulle"></span><span class="bulle"></span><span class="bulle"></span><span class="bulle"></span>
  <span class="bulle"></span><span class="bulle"></span><span class="bulle"></span><span class="bulle"></span>

  <h4>Bienvenue à The Quiet Storm</h4>
  <h1>Votre refuge au calme,<br>au cœur de la tempête</h1>
  <p>Rejoignez notre plateforme de soutien en santé mentale. Dites comment vous vous sentez, respirez cinq minutes, suivez votre parcours, échangez avec la communauté et prenez rendez-vous avec un professionnel. Prenez votre temps : avançons ensemble, à votre rythme.</p>
  <a class="bouton" href="#espaces">Explorer les espaces</a>
  <a class="bouton" style="margin-left:15px" href="login.php">Se connecter</a>
</div>

<div class="section" id="espaces">
  <h2>Nos espaces</h2>
  <div class="cartes">
    <?php foreach (modules() as $cle => $mod): ?>
      <a class="carte" href="login.php">
        <h3><?= e($mod['titre']) ?></h3>
        <p><?= e($mod['desc']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<div class="vagues">
  <svg viewBox="0 24 150 28" preserveAspectRatio="none" aria-hidden="true">
    <defs><path id="vague" d="M-160 44c30 0 58-18 88-18s58 18 88 18 58-18 88-18 58 18 88 18v44h-352z"/></defs>
    <use href="#vague" x="48" y="0" fill="rgba(90,51,74,0.25)"/>
    <use href="#vague" x="48" y="3" fill="rgba(90,51,74,0.4)"/>
    <use href="#vague" x="48" y="5" fill="rgba(90,51,74,0.6)"/>
    <use href="#vague" x="48" y="7" fill="#5A334A"/>
  </svg>
</div>

<div class="pied" id="contact">
  <div>
    <a class="logo-pied" href="accueil.php">The Quiet Storm</a>
    <p>Un espace calme pour prendre soin de votre santé mentale, à votre rythme.</p>
    <div class="reseaux">
      <a href="#">f</a><a href="#">ig</a><a href="#">in</a>
    </div>
  </div>
  <div>
    <h4>Navigation</h4>
    <a href="accueil.php">Accueil</a>
    <a href="#espaces">Espaces</a>
    <a href="login.php">Connexion</a>
    <a href="register.php">Inscription</a>
  </div>
  <div>
    <h4>Contact</h4>
    <a href="mailto:contact@thequietstorm.tn">✉ contact@thequietstorm.tn</a>
    <a href="#">✆ +216 00 000 000</a>
  </div>
  <div>
    <h4>Pourquoi nous choisir</h4>
    <div class="pourquoi">Écoute sans jugement</div>
    <div class="pourquoi">Professionnels validés</div>
    <div class="pourquoi">Pseudo anonyme</div>
  </div>
</div>
<div class="bas">
  <span>© <?= date('Y') ?> The Quiet Storm</span>
  <span class="liens">
    <a href="legal.php?page=confidentialite">Politique de confidentialité</a>
    <a href="legal.php?page=conditions">Conditions d'utilisation</a>
    <a href="legal.php?page=mentions">Mentions légales</a>
  </span>
</div>
<a class="haut" href="#" title="Haut de la page">↑</a>

</body>
</html>