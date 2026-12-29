<?php require_once __DIR__ . '/../../config.php'; requireLogin();
$u = currentUser();
$visibles = array_filter(modules(), fn($m) => in_array($u['role'], $m['roles'], true) || $u['role'] === 'admin'); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Accueil - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=6"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="<?= bodyClass('home') ?>">
<?php include __DIR__ . '/_header.php'; ?>
<div class="container" style="max-width:1000px"><?php showFlash(); ?>
<div class="card">
  <h2>Bienvenue <?= e($u['role'] === 'utilisateur' ? ($u['pseudo'] ?: $u['prenom']) : $u['prenom'] . ' ' . $u['nom']) ?></h2>
  <p class="muted">Prenez votre temps. Choisissez ce dont vous avez besoin aujourd'hui.</p>
</div>
<div class="modules">
  <?php foreach ($visibles as $key => $m): ?>
    <a class="module" href="<?= BASE_URL ?>/view/front/<?= $key ?>/index.php">
      <span class="ico" aria-hidden="true"><?= e($m['icone']) ?></span><strong><?= e($m['titre']) ?></strong><small><?= e($m['desc']) ?></small>
    </a>
  <?php endforeach; ?>
</div></div></body></html>
