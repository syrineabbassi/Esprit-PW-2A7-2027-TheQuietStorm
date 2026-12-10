<?php  ?>
<nav><strong><a href="<?= BASE_URL ?>/view/front/forum/index.php" style="margin:0">The Quiet Storm</a></strong><span>
  <a href="<?= BASE_URL ?>/view/front/forum/index.php">Forum</a>
  <?php if (currentUser()['role'] === 'admin'): ?><a href="<?= BASE_URL ?>/view/back/forum/index.php">Back office</a><?php endif; ?>
  <a href="<?= BASE_URL ?>/controller/AuthController.php?action=logout">Déconnexion (<?= e(currentUser()['pseudo'] ?: currentUser()['prenom']) ?>)</a></span></nav>
