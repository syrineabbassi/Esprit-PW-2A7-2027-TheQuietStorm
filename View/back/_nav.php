<nav aria-label="Administration">
  <strong>The Quiet Storm — Admin</strong>
  <span>
    <a href="<?= e(url('View/back/meteo.php?action=admin')) ?>">Cartes météo</a>
    <a href="<?= e(url('View/back/sentiments.php')) ?>">Sentiments</a>
    <a href="<?= e(url('View/back/pilotage.php')) ?>">Pilotage des métiers</a>
    <a href="<?= e(url('View/front/meteo.php')) ?>">Front office</a>
    <?php include __DIR__ . '/../app/deconnexion.php'; ?>
  </span>
</nav>
