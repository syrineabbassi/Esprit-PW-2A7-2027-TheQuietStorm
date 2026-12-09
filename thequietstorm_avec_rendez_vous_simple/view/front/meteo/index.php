<?php require_once __DIR__ . '/../../../config.php'; requireModuleAccess('meteo'); $m = modules()['meteo']; ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"></head><body class="<?= bodyClass() ?>">
<?php include __DIR__ . '/../_header.php'; ?>
<div class="container"><div class="card">
  <h2><?= e($m['titre']) ?> <small class="muted">— front office</small></h2>
  <p class="muted">Squelette à compléter par <strong>Khalil</strong>. Utilisateur connecté : id <?= (int)currentUser()['id'] ?> (<code>currentUser()['id']</code>).</p>
  <ul class="todo"><li>Entités : Sentiment (1) ─ (N) Meteo — une entrée = date + sentiment + intensité + note</li><li>Lien avec le module 2 : un sentiment peut recommander un exercice</li></ul>
  <h4>À développer (front)</h4><ul class="todo"><li>Saisir sa météo du jour (sentiment, intensité, note)</li><li>Historique, modification et suppression de ses entrées</li><li>Statistiques / graphique de son humeur</li></ul>
</div></div></body></html>
