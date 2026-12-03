<?php  ?>
<nav><strong>The Quiet Storm — Admin</strong><span>
  <a href="<?= BASE_URL ?>/view/back/forum/index.php">Forum</a>
  <a href="<?= BASE_URL ?>/view/front/forum/index.php">Front office</a>
  <a href="<?= BASE_URL ?>/controller/AuthController.php?action=logout">Déconnexion (<?= e(currentUser()['prenom']) ?>)</a></span></nav>
