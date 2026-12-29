<?php /* En-tête commun du front office : <?php include __DIR__.'/../_header.php'; ?> dans les pages de module */ ?>
<nav><strong><a href="<?= BASE_URL ?>/view/front/home.php" style="margin:0">The Quiet Storm</a></strong><span>
  <a href="<?= BASE_URL ?>/view/front/home.php">Accueil</a>
  <a href="<?= BASE_URL ?>/view/front/profile.php">Mon profil</a>
  <?php if (currentUser()['role'] === 'admin'): ?><a href="<?= BASE_URL ?>/view/back/dashboard.php">Administration</a><?php endif; ?>
  <a href="<?= BASE_URL ?>/view/front/logout.php">Déconnexion</a></span></nav>
