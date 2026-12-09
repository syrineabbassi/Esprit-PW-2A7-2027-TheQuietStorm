<nav><strong>The Quiet Storm — Admin</strong><span>
  <a href="<?= BASE_URL ?>/view/back/dashboard.php">Dashboard</a>
  <a href="<?= BASE_URL ?>/view/back/users.php">Utilisateurs</a>
  <a href="<?= BASE_URL ?>/view/back/login_log.php">Connexions</a>
  <a href="<?= BASE_URL ?>/view/back/password_resets.php">Réinitialisations</a>
  <?php foreach (modules() as $__k => $__m): ?><a href="<?= BASE_URL ?>/view/back/<?= $__k ?>/index.php"><?= e($__m['titre']) ?></a><?php endforeach; ?>
  <a href="<?= BASE_URL ?>/view/front/home.php">Front office</a>
  <a href="<?= BASE_URL ?>/view/front/logout.php">Déconnexion (<?= e(currentUser()['prenom']) ?>)</a></span></nav>
