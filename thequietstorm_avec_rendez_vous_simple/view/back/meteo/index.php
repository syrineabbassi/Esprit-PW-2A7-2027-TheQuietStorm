<?php require_once __DIR__ . '/../../../config.php'; requireAdmin(); $m = modules()['meteo']; ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"></head><body class="admin">
<?php include __DIR__ . '/../_nav.php'; ?>
<div class="container"><div class="card">
  <h2><?= e($m['titre']) ?> <small class="muted">— back office</small></h2>
  <p class="muted">Squelette à compléter par <strong>Khalil</strong>.</p>
  <h4>À développer (back)</h4><ul class="todo"><li>CRUD des sentiments (nom, icône, couleur)</li><li>Liste et suppression des entrées météo</li><li>Statistiques globales (sentiments les plus fréquents)</li></ul>
</div></div></body></html>
