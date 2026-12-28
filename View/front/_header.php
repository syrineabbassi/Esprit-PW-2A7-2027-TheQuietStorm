<nav aria-label="Navigation principale">
  <strong><a href="<?= e(url('index.php')) ?>">The Quiet Storm</a></strong>
  <?php if ($me): ?>
  <span>
    <a href="<?= e(url('View/front/meteo.php')) ?>">Ma météo</a>
    <a href="<?= e(url('View/front/catalogue.php?action=cartes')) ?>">Mes cartes météo</a>
    <a href="<?= e(url('View/front/catalogue.php')) ?>">Mes sentiments</a>
    <a href="<?= e(url('View/front/meteo.php?action=sentiments')) ?>">Les sentiments</a>
    <a href="<?= e(url('View/front/meteo.php#ma-semaine')) ?>">Mes statistiques</a>
    <a href="<?= e(url('View/front/reperes.php')) ?>">Mes repères</a>
    <a href="<?= e(url('View/front/propositions.php')) ?>">Mes propositions</a>
    <?php if ($me['role'] === 'admin'): ?>
      <a href="<?= e(url('View/back/meteo.php?action=admin')) ?>">Back office</a>
    <?php endif; ?>
    <?php include __DIR__ . '/../app/deconnexion.php'; ?>
  </span>
  <?php else: ?><span>Météo émotionnelle</span><?php endif; ?>
</nav>
