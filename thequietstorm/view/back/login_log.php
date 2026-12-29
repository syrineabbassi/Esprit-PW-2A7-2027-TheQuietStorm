<?php require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controller/LoginLogController.php';
requireAdmin(); $logs = (new LoginLogController())->latest(100); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Journal de connexions</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="admin">
<?php include __DIR__ . '/_nav.php'; ?>
<div class="container" style="max-width:1000px"><div class="card"><h2>Journal de connexions (100 dernières)</h2>
<table><tr><th>Date</th><th>E-mail saisi</th><th>IP</th><th>Résultat</th></tr>
<?php foreach ($logs as $l): ?>
<tr><td><?= e($l['date_log']) ?></td><td><?= e($l['email_saisi']) ?></td><td><?= e($l['ip']) ?></td>
<td><span class="badge <?= $l['succes'] ? 'b-actif' : 'b-bloque' ?>"><?= $l['succes'] ? 'succès' : 'échec' ?></span></td></tr>
<?php endforeach; ?></table></div></div></body></html>
