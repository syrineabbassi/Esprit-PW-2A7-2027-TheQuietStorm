<?php require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controller/PasswordResetController.php';
requireAdmin(); $rows = (new PasswordResetController())->latest(100); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Réinitialisations de mot de passe</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="admin">
<?php include __DIR__ . '/_nav.php'; ?>
<div class="container" style="max-width:1000px"><?php showFlash(); ?>
<div class="card"><h2>Demandes de réinitialisation (100 dernières)</h2>
<table><tr><th>Date</th><th>Utilisateur</th><th>Origine</th><th>Expire le</th><th>État</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['date_creation']) ?></td>
    <td><a href="user_view.php?id=<?= (int)$r['id_user'] ?>"><?= e($r['prenom'] . ' ' . $r['nom']) ?></a><br><small class="muted"><?= e($r['email']) ?></small></td>
    <td><?= $r['origine'] === 'admin' ? 'Administrateur' : 'Utilisateur' ?></td>
    <td><?= e($r['expire_le']) ?></td>
    <td><?php if ($r['en_cours']): ?><span class="badge b-actif">lien actif</span>
        <?php elseif ($r['utilise']): ?><span class="badge b-desactive">utilisé ou remplacé</span>
        <?php else: ?><span class="badge b-bloque">expiré</span><?php endif; ?></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="5">Aucune demande.</td></tr><?php endif; ?></table></div></div></body></html>
