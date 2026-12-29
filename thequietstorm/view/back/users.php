<?php require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controller/UserController.php';
requireAdmin();
$uc = new UserController();
$action = (string)($_GET['action'] ?? '');
if ($action === 'export') $uc->exportCsv(trim((string)($_GET['q'] ?? '')), (string)($_GET['role'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action !== '') $uc->adminAction($action, $_POST);

$search = mb_substr(trim($_GET['q'] ?? ''), 0, 50); $role = in_array($_GET['role'] ?? '', roles(), true) ? $_GET['role'] : '';
$page = max(1, (int)($_GET['page'] ?? 1));
[$users, $total] = $uc->search($search, $role, $page, 10);
$pages = max(1, (int)ceil($total / 10)); $me = currentUser()['id'];
$qs = http_build_query(['q' => $search, 'role' => $role]); ?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title>Utilisateurs</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="admin">
<?php include __DIR__ . '/_nav.php'; ?>
<div class="container" style="max-width:1250px"><?php showFlash(); showDevLink(); ?>
<div class="card"><h2>Gestion des utilisateurs (<?= $total ?>)</h2>
<form method="get" data-validate class="row" style="grid-template-columns:2fr 1fr auto;align-items:end">
  <div><label for="q">Recherche</label><input id="q" name="q" data-rule="search" value="<?= e($search) ?>" placeholder="nom, prénom, pseudo, e-mail"></div>
  <div><label for="role">Rôle</label><select id="role" name="role"><option value="">Tous</option>
    <?php foreach (roles() as $r): ?><option value="<?= $r ?>" <?= $role===$r?'selected':'' ?>><?= $r ?></option><?php endforeach; ?></select></div>
  <button>Filtrer</button>
</form>
<a class="btn" href="user_form.php">+ Ajouter</a>
<a class="btn btn-grey" href="users.php?action=export&<?= e($qs) ?>">Exporter CSV</a>
<table style="margin-top:16px"><tr><th>ID</th><th>Nom</th><th>Pseudo</th><th>E-mail</th><th>Rôle</th><th>Statut</th><th>Dernière connexion</th><th>Actions</th></tr>
<?php foreach ($users as $u): $self = $u['id_user'] == $me; ?>
<tr>
  <td><?= (int)$u['id_user'] ?></td><td><?= e($u['prenom'] . ' ' . $u['nom']) ?></td><td><?= e($u['pseudo']) ?></td><td><?= e($u['email']) ?></td>
  <td><span class="badge b-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
  <td><span class="badge b-<?= e($u['statut'] ?: 'inconnu') ?>"><?= e(statusLabel($u['statut'] ?? '')) ?></span>
      <?php if ($u['est_verrouille']): ?><span class="badge b-verrouille">verrouillé</span><?php endif; ?></td>
  <td><?= e($u['derniere_connexion'] ?? '—') ?></td>
  <td><div class="actions">
    <a class="btn btn-grey btn-sm" href="user_view.php?id=<?= (int)$u['id_user'] ?>">Voir</a>
    <a class="btn btn-grey btn-sm" href="user_form.php?id=<?= (int)$u['id_user'] ?>">Modifier</a>

    <?php if ($u['statut'] === 'en_attente'): ?>
      <form method="post" action="users.php?action=approve"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>"><button class="btn-sm">Valider</button></form>
      <form method="post" data-validate action="users.php?action=refuse"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>">
        <input type="text" name="motif" data-rule="motif" placeholder="Motif du refus" aria-label="Motif du refus" data-required="true"><button class="btn-red btn-sm">Refuser</button></form>
    <?php endif; ?>

    <?php if ($u['est_verrouille']): ?>
      <form method="post" action="users.php?action=unlock"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>"><button class="btn-orange btn-sm">Déverrouiller</button></form>
    <?php endif; ?>

    <?php if (!in_array($u['statut'], ['bloque', 'refuse'], true)): ?>
      <form method="post" data-confirm="Envoyer un lien de réinitialisation du mot de passe à <?= e($u['email']) ?> ?" action="users.php?action=sendReset">
        <?= csrfField() ?><input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>"><button class="btn-grey btn-sm">Lien mot de passe</button></form>
    <?php endif; ?>

    <?php if (!$self): ?>
      <?php if (in_array($u['statut'], ['actif', 'bloque'], true)): ?>
      <form method="post" action="users.php?action=toggle"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>">
        <button class="btn-orange btn-sm"><?= $u['statut']==='bloque' ? 'Débloquer' : 'Bloquer' ?></button></form>
      <?php elseif ($u['statut'] === 'desactive'): ?>
      <form method="post" data-confirm="Réactiver ce compte ?" action="users.php?action=reactivate"><?= csrfField() ?><input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>"><button class="btn-orange btn-sm">Réactiver</button></form>
      <?php endif; ?>
      <form method="post" data-confirm="Supprimer définitivement cet utilisateur ?" action="users.php?action=delete">
        <?= csrfField() ?><input type="hidden" name="id_user" value="<?= (int)$u['id_user'] ?>"><button class="btn-red btn-sm">Supprimer</button></form>
    <?php endif; ?>
  </div></td>
</tr>
<?php endforeach; if (!$users): ?><tr><td colspan="8">Aucun résultat.</td></tr><?php endif; ?>
</table>
<p class="pager" style="margin-top:14px">
<?php for ($i = 1; $i <= $pages; $i++): ?><a class="<?= $i===$page?'cur':'' ?>" href="?page=<?= $i ?>&<?= e($qs) ?>"><?= $i ?></a><?php endfor; ?></p>
</div></div></body></html>
