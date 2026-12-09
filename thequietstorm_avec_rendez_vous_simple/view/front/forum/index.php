<?php require_once __DIR__ . '/../../../config.php'; requireModuleAccess('forum'); $m = modules()['forum']; ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"></head><body class="<?= bodyClass() ?>">
<?php include __DIR__ . '/../_header.php'; ?>
<div class="container"><div class="card">
  <h2><?= e($m['titre']) ?> <small class="muted">— front office</small></h2>
  <p class="muted">Squelette à compléter par <strong>Fatma</strong>. Utilisateur connecté : id <?= (int)currentUser()['id'] ?> (<code>currentUser()['id']</code>).</p>
  <ul class="todo"><li>Entités : Forum (publication) ─ Réponse (commentaire)</li><li>Auteur affiché = pseudo (anonymat)</li></ul>
  <h4>À développer (front)</h4><ul class="todo"><li>Créer / modifier / supprimer ses publications</li><li>Répondre aux publications, recherche par mot-clé</li><li>Signaler un contenu inapproprié</li></ul>
</div></div></body></html>
