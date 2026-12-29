<nav><strong>The Quiet Storm — Administration</strong><span>
  <a href="<?= BASE_URL ?>/view/back/dashboard.php">Tableau de bord</a>
  <a href="<?= BASE_URL ?>/view/back/users.php">Utilisateurs</a>
  <a href="<?= BASE_URL ?>/view/back/login_log.php">Connexions</a>
  <a href="<?= BASE_URL ?>/view/back/password_resets.php">Réinitialisations</a>
  <?php foreach (modules() as $__k => $__m): ?><a href="<?= BASE_URL ?>/view/back/<?= $__k ?>/index.php"><?= e($__m['titre']) ?></a><?php endforeach; ?>
  <a href="<?= BASE_URL ?>/view/front/home.php">Espace membre</a>
  <a href="<?= BASE_URL ?>/view/front/logout.php">Déconnexion (<?= e(currentUser()['prenom']) ?>)</a></span></nav>
