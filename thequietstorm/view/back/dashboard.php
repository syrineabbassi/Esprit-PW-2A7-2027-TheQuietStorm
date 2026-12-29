<?php require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controller/UserController.php';
requireAdmin();
$s = (new UserController())->stats(); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Tableau de bord - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="admin">
<?php include __DIR__ . '/_nav.php'; ?>
<div class="container" style="max-width:1000px"><?php showFlash(); ?>
<div class="card"><h2>Utilisateurs</h2><div class="grid">
  <div class="stat"><?= $s['total'] ?><small>Total</small></div>
  <div class="stat"><?= $s['utilisateurs'] ?><small>Utilisateurs</small></div>
  <div class="stat"><?= $s['medecins'] ?><small>Médecins</small></div>
  <div class="stat"><?= $s['admins'] ?><small>Administrateurs</small></div>
  <div class="stat"><?= $s['en_attente'] ?><small>Médecins en attente</small></div>
  <div class="stat"><?= $s['bloques'] ?><small>Bloqués</small></div>
  <div class="stat"><?= $s['desactives'] ?><small>Désactivés</small></div>
  <div class="stat"><?= $s['refuses'] ?><small>Refusés</small></div>
</div></div>
<h3>Administration des modules</h3>
<div class="modules">
  <?php foreach (modules() as $k => $m): ?>
    <a class="module" href="<?= BASE_URL ?>/view/back/<?= $k ?>/index.php"><span class="ico" aria-hidden="true"><?= e($m['icone']) ?></span>
      <strong><?= e($m['titre']) ?></strong><small>Gérer cet espace</small></a>
  <?php endforeach; ?>
</div></div></body></html>
