<?php require_once __DIR__ . '/../../../config.php'; requireModuleAccess('addiction'); $m = modules()['addiction']; ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"></head><body class="<?= bodyClass() ?>">
<?php include __DIR__ . '/../_header.php'; ?>
<div class="container"><div class="card">
  <h2><?= e($m['titre']) ?> <small class="muted">— front office</small></h2>
  <p class="muted">Squelette à compléter par <strong>Membre 3</strong>. Utilisateur connecté : id <?= (int)currentUser()['id'] ?> (<code>currentUser()['id']</code>).</p>
  <ul class="todo"><li>Entités : Addiction ─ Suivi (un suivi = date, niveau d’envie, rechute oui/non, note)</li><li>Données privées : visibles seulement par le propriétaire (et son médecin)</li></ul>
  <h4>À développer (front)</h4><ul class="todo"><li>Déclarer son addiction (type, date de début)</li><li>Faire son suivi quotidien, jours sans consommation, objectifs</li><li>Historique et courbe de progression</li></ul>
</div></div></body></html>
