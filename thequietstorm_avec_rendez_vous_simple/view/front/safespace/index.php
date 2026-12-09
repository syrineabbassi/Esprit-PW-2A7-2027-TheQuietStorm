<?php require_once __DIR__ . '/../../../config.php'; requireModuleAccess('safespace'); $m = modules()['safespace']; ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"></head><body class="<?= bodyClass() ?>">
<?php include __DIR__ . '/../_header.php'; ?>
<div class="container"><div class="card">
  <h2><?= e($m['titre']) ?> <small class="muted">— front office</small></h2>
  <p class="muted">Squelette à compléter par <strong>Sirine</strong>. Utilisateur connecté : id <?= (int)currentUser()['id'] ?> (<code>currentUser()['id']</code>).</p>
  <ul class="todo"><li>Entités : Catégorie (1) ─ (N) Exercice (respiration, relaxation, méditation…)</li><li>Lié au module 1 : exercice conseillé selon le sentiment</li></ul>
  <h4>À développer (front)</h4><ul class="todo"><li>Liste des exercices par catégorie, recherche</li><li>Page d’exercice guidé (minuteur 5 min, animation de respiration)</li><li>Favoris / exercices réalisés</li></ul>
</div></div></body></html>
