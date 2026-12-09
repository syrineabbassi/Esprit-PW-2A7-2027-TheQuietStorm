<?php require_once __DIR__ . '/../../../config.php'; requireAdmin(); $m = modules()['forum']; ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"></head><body class="admin">
<?php include __DIR__ . '/../_nav.php'; ?>
<div class="container"><div class="card">
  <h2><?= e($m['titre']) ?> <small class="muted">— back office</small></h2>
  <p class="muted">Squelette à compléter par <strong>Fatma</strong>.</p>
  <h4>À développer (back)</h4><ul class="todo"><li>Modération : masquer / supprimer publications et réponses</li><li>Traitement des signalements</li><li>Statistiques (publications les plus actives)</li></ul>
</div></div></body></html>
