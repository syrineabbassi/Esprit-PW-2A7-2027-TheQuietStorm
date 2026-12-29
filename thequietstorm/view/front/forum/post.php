<?php require_once __DIR__ . '/../../../config.php'; requireModuleAccess('forum');
require_once __DIR__ . '/../../../model/Forum.php';
$forum = new Forum();
$m = modules()['forum']; $me = (int)currentUser()['id']; $isAdmin = currentUser()['role'] === 'admin';

$id = (int)($_GET['id'] ?? 0); $p = $id > 0 ? $forum->findPost($id) : null;
if (!$p || !$forum->canView($p, $me, $isAdmin)) { flash('error', 'Publication introuvable.'); redirect('view/front/forum/index.php'); }
$replies = $forum->replies($id, $me, $isAdmin);
$a = forumAuthor($p); $own = (int)$p['id_user'] === $me; $visible = $p['statut'] === 'visible';
$supported = $visible && !$own && $forum->hasSupport($id, $me);
$oldReply = $_SESSION['forum_old_reply'] ?? ''; unset($_SESSION['forum_old_reply']);
$oldEdit  = $_SESSION['forum_old_edit'] ?? null; unset($_SESSION['forum_old_edit']);
$ctl = BASE_URL . '/controller/ForumController.php';
$why = $p['masque_par'] === 'auto' ? 'masquée automatiquement après plusieurs signalements, en attendant la vérification de l\'équipe' : 'masquée par la modération';
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($p['titre']) ?> - <?= e($m['titre']) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/forum.css?v=2">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><script src="<?= BASE_URL ?>/assets/forum.js?v=2" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="<?= bodyClass('forum') ?>">
<?php include __DIR__ . '/../_header.php'; ?>
<div class="container"><?php showFlash(); include __DIR__ . '/_urgence.php'; ?>

<div class="card">
  <p class="muted"><a href="index.php">← Retour au Cercle d'entraide</a></p>
  <h2><?= e($p['titre']) ?></h2>
  <div class="post-meta">
    <span class="badge b-cat"><?= e(forumCategories()[$p['categorie']] ?? $p['categorie']) ?></span>
    <span>par <strong><?= e($a['nom']) ?></strong><?= forumBadgeHtml($a['badge']) ?></span>
    <span><?= e(forumDate($p['cree_le'])) ?></span>
    <?php if ($p['modifie_le']): ?><span>(modifiée le <?= e(forumDate($p['modifie_le'])) ?>)</span><?php endif; ?>
  </div>
  <?php if (!$visible): ?><div class="forum-note">Cette publication est <?= e($why) ?>. Seuls son auteur et l'équipe la voient.</div><?php endif; ?>
  <div class="post-body"><?= forumText($p['contenu']) ?></div>

  <div class="forum-actions">
    <?php if ($visible && !$own): ?>
      <form method="post" action="<?= $ctl ?>?action=support"><?= csrfField() ?><input type="hidden" name="id_post" value="<?= $id ?>">
        <button class="btn-sm <?= $supported ? '' : 'btn-grey' ?>" aria-pressed="<?= $supported ? 'true' : 'false' ?>"><?= $supported ? 'Soutien ajouté ✓' : 'Je soutiens' ?> (<?= (int)$p['nb_soutiens'] ?>)</button></form>
    <?php else: ?><span class="muted"><?= (int)$p['nb_soutiens'] ?> soutien<?= $p['nb_soutiens'] > 1 ? 's' : '' ?></span><?php endif; ?>
    <?php if ($own): ?>
      <?php if ($visible): ?><a class="btn btn-grey btn-sm" href="form.php?id=<?= $id ?>">Modifier</a><?php endif; ?>
      <form method="post" data-confirm="Supprimer définitivement cette publication et ses réponses ?" action="<?= $ctl ?>?action=delete"><?= csrfField() ?><input type="hidden" name="id" value="<?= $id ?>"><button class="btn-red btn-sm">Supprimer</button></form>
    <?php endif; ?>
    <?php if ($isAdmin): ?><a class="btn btn-grey btn-sm" href="<?= BASE_URL ?>/view/back/forum/index.php?tab=posts&q=<?= urlencode($p['titre']) ?>">Modérer</a><?php endif; ?>
  </div>
  <?php if ($visible && !$own) { $rpCible = 'post'; $rpId = $id; include __DIR__ . '/_report.php'; } ?>
</div>

<div class="card">
  <?php $nbVis = count(array_filter($replies, fn($r) => $r['statut'] === 'visible')); ?>
  <h3><?= $nbVis ?> réponse<?= $nbVis > 1 ? 's' : '' ?></h3>
  <?php if (!$replies): ?><p class="muted">Pas encore de réponse. Un mot bienveillant peut aider.</p><?php endif; ?>

  <?php foreach ($replies as $r): $ra = forumAuthor($r); $rOwn = (int)$r['id_user'] === $me; $rVisible = $r['statut'] === 'visible'; ?>
    <div class="reply <?= $ra['badge'] === 'medecin' ? 'is-medecin' : '' ?> <?= $r['cache'] ? 'is-cachee' : '' ?>" id="r<?= (int)$r['id_reply'] ?>">
      <div class="post-meta"><span><strong><?= e($ra['nom']) ?></strong><?= forumBadgeHtml($ra['badge']) ?></span>
        <span><?= e(forumDate($r['cree_le'])) ?></span><?php if ($r['modifie_le']): ?><span>(modifiée)</span><?php endif; ?></div>
      <?php if ($r['cache']): ?>
        <div class="reply-body">Cette réponse a été masquée par la modération.</div>
      <?php else: ?>
        <?php if (!$rVisible): ?><div class="forum-note">Réponse <?= $r['masque_par'] === 'auto' ? 'masquée automatiquement (signalements)' : 'masquée par la modération' ?> : seuls son auteur et l'équipe la voient.</div><?php endif; ?>
        <div class="reply-body"><?= forumText($r['contenu']) ?></div>
        <div class="forum-actions">
          <?php if ($rOwn && $rVisible): ?>
            <details class="forum-box" <?= $oldEdit && $oldEdit['id'] == $r['id_reply'] ? 'open' : '' ?>><summary>Modifier</summary>
              <form method="post" data-forum action="<?= $ctl ?>?action=updateReply"><?= csrfField() ?><input type="hidden" name="id" value="<?= (int)$r['id_reply'] ?>">
                <label for="edit-<?= (int)$r['id_reply'] ?>">Votre réponse</label>
                <textarea id="edit-<?= (int)$r['id_reply'] ?>" name="contenu" data-dictee required data-min="<?= FORUM_REPLY_MIN ?>" data-max="<?= FORUM_REPLY_MAX ?>" data-label="La réponse"><?= e($oldEdit && $oldEdit['id'] == $r['id_reply'] ? $oldEdit['contenu'] : $r['contenu']) ?></textarea>
                <span class="counter" data-counter-for="edit-<?= (int)$r['id_reply'] ?>"></span>
                <button class="btn-sm">Enregistrer</button></form></details>
          <?php endif; ?>
          <?php if ($rOwn): ?>
            <form method="post" data-confirm="Supprimer cette réponse ?" action="<?= $ctl ?>?action=deleteReply"><?= csrfField() ?><input type="hidden" name="id" value="<?= (int)$r['id_reply'] ?>"><button class="btn-link">Supprimer</button></form>
          <?php endif; ?>
        </div>
        <?php if ($rVisible && !$rOwn) { $rpCible = 'reply'; $rpId = (int)$r['id_reply']; include __DIR__ . '/_report.php'; } ?>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>

  <?php if ($visible): ?>
    <hr>
    <form method="post" data-forum id="repondre" action="<?= $ctl ?>?action=reply"><?= csrfField() ?><input type="hidden" name="id_post" value="<?= $id ?>">
      <label for="contenu">Votre réponse</label>
      <textarea id="contenu" name="contenu" data-dictee required data-min="<?= FORUM_REPLY_MIN ?>" data-max="<?= FORUM_REPLY_MAX ?>" data-label="La réponse" placeholder="Écrivez avec bienveillance…"><?= e($oldReply) ?></textarea>
      <span class="counter" data-counter-for="contenu"></span>
      <button>Répondre</button>
    </form>
  <?php else: ?><p class="muted">Les réponses sont fermées tant que la publication est masquée.</p><?php endif; ?>
</div>
</div></body></html>
