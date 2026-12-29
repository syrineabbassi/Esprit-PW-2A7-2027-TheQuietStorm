<?php require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controller/UserController.php';
require_once __DIR__ . '/../../controller/LoginLogController.php';
requireAdmin();
$uc = new UserController();
$id = (int)($_GET['id'] ?? 0);
$action = (string)($_GET['action'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action !== '') $uc->adminAction($action, $_POST);

$u = $id ? $uc->findById($id) : null;
if (!$u) { flash('error', 'Utilisateur introuvable.'); redirect('view/back/users.php'); }
$logs = (new LoginLogController())->forUser($id, 10);
$locked = !empty($u['verrouille_jusqua']) && strtotime($u['verrouille_jusqua']) > time();
$rows = ['ID' => $u['id_user'], 'Nom' => $u['nom'], 'Prénom' => $u['prenom'], 'Pseudo' => $u['pseudo'], 'Email' => $u['email'],
         'Téléphone' => $u['telephone'], 'Date de naissance' => $u['date_naissance'], 'Sexe' => $u['sexe'],
         'Contact d\'urgence' => $u['contact_urgence'], 'Spécialité' => $u['specialite'], 'N° d\'ordre' => $u['num_ordre'],
         'Inscription' => $u['date_inscription'], 'Dernière connexion' => $u['derniere_connexion']]; ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Fiche utilisateur</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="admin">
<?php include __DIR__ . '/_nav.php'; ?>
<div class="container" style="max-width:900px"><?php showFlash(); showDevLink(); ?>
<div class="card"><h2>Fiche de <?= e($u['prenom'] . ' ' . $u['nom']) ?></h2>
  <?php if ($u['photo']): ?><img class="avatar" src="<?= BASE_URL ?>/assets/uploads/<?= e($u['photo']) ?>" alt="photo"><?php endif; ?>
  <p><span class="badge b-<?= e($u['role']) ?>"><?= e($u['role']) ?></span>
     <span class="badge b-<?= e($u['statut'] ?: 'inconnu') ?>"><?= e(statusLabel($u['statut'] ?? '')) ?></span>
     <?php if ($locked): ?><span class="badge b-verrouille">verrouillé jusqu'à <?= e($u['verrouille_jusqua']) ?></span><?php endif; ?></p>
  <?php if ($u['statut'] === 'refuse' && $u['motif_refus']): ?><p class="muted">Motif du refus : <?= e($u['motif_refus']) ?></p><?php endif; ?>
  <dl class="fiche"><?php foreach ($rows as $label => $val): ?><dt><?= e($label) ?></dt><dd><?= e((string)($val ?? '')) ?: '—' ?></dd><?php endforeach; ?></dl>
  <div class="actions" style="margin-top:14px">
    <?php if ($u['statut'] === 'actif' && (int)$u['id_user'] !== (int)currentUser()['id']): ?>
    <form method="post" action="user_view.php?action=toggle&id=<?= $id ?>"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= $id ?>"><input type="hidden" name="back" value="view"><button class="btn-orange btn-sm">Bloquer</button></form>
    <?php elseif ($u['statut'] === 'bloque'): ?>
    <form method="post" action="user_view.php?action=toggle&id=<?= $id ?>"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= $id ?>"><input type="hidden" name="back" value="view"><button class="btn-orange btn-sm">Débloquer</button></form>
    <?php elseif ($u['statut'] === 'desactive'): ?>
    <form method="post" data-confirm="Réactiver ce compte ?" action="user_view.php?action=reactivate&id=<?= $id ?>"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= $id ?>"><input type="hidden" name="back" value="view"><button class="btn-orange btn-sm">Réactiver</button></form>
    <?php endif; ?>
    <a class="btn btn-sm" href="user_form.php?id=<?= (int)$u['id_user'] ?>">Modifier</a>
    <?php if ($locked): ?>
    <form method="post" action="user_view.php?action=unlock&id=<?= $id ?>"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= $id ?>"><input type="hidden" name="back" value="view"><button class="btn-orange btn-sm">Déverrouiller</button></form>
    <?php endif; ?>
    <?php if (!in_array($u['statut'], ['bloque', 'refuse'], true)): ?>
    <form method="post" data-confirm="Envoyer un lien de réinitialisation à <?= e($u['email']) ?> ?" action="user_view.php?action=sendReset&id=<?= $id ?>"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= $id ?>"><input type="hidden" name="back" value="view"><button class="btn-grey btn-sm">Envoyer un lien de mot de passe</button></form>
    <?php endif; ?>
    <a class="btn btn-grey btn-sm" href="users.php">← Retour à la liste</a>
  </div>
</div>
<div class="card"><h3>10 dernières connexions</h3>
  <table><tr><th>Date</th><th>IP</th><th>Résultat</th></tr>
  <?php foreach ($logs as $l): ?><tr><td><?= e($l['date_log']) ?></td><td><?= e($l['ip']) ?></td>
    <td><span class="badge <?= $l['succes'] ? 'b-actif' : 'b-bloque' ?>"><?= $l['succes'] ? 'succès' : 'échec' ?></span></td></tr>
  <?php endforeach; if (!$logs): ?><tr><td colspan="3">Aucune connexion enregistrée.</td></tr><?php endif; ?></table></div>
</div></body></html>
