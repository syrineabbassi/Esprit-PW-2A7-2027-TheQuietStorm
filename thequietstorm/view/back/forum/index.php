<?php require_once __DIR__ . '/../../../config.php'; requireAdmin();
require_once __DIR__ . '/../../../model/Forum.php';
$forum = new Forum();
$m = modules()['forum'];

$tabs = ['posts' => 'Publications', 'replies' => 'Réponses', 'reports' => 'Signalements', 'stats' => 'Statistiques'];
$tab  = array_key_exists($_GET['tab'] ?? '', $tabs) ? $_GET['tab'] : 'posts';
$q    = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 50);
$page = max(1, (int)($_GET['page'] ?? 1));
$statutRaw = (string)($_GET['statut'] ?? '');
if ($tab === 'reports') { if (!in_array($statutRaw, ['en_attente', 'traite', 'rejete', 'tous'], true)) $statutRaw = 'en_attente'; }
else { if (!in_array($statutRaw, ['visible', 'masque'], true)) $statutRaw = ''; }
$statut = $statutRaw === 'tous' ? '' : $statutRaw;
$pending = $forum->pendingReports();
$ctl = BASE_URL . '/controller/ForumController.php';

$rows = []; $groups = []; $total = 0; $stats = null;
if ($tab === 'posts')        [$rows, $total]   = $forum->adminPosts($q, $statut, $page);
elseif ($tab === 'replies')  [$rows, $total]   = $forum->adminReplies($q, $statut, $page);
elseif ($tab === 'reports')  [$groups, $total] = $forum->reportGroups($statut, $page);
else                         $stats = $forum->stats();
$pages = max(1, (int)ceil($total / 10));
if ($page > $pages && $tab !== 'stats') { $page = $pages; }


$act = function (string $action, string $cible, int $id, string $label, string $cls = '', string $confirm = '') use ($ctl, $tab, $page, $q, $statutRaw): string {
    return '<form method="post" action="' . $ctl . '?action=' . $action . '"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' . csrfField()
        . '<input type="hidden" name="cible" value="' . e($cible) . '"><input type="hidden" name="id" value="' . $id . '">'
        . '<input type="hidden" name="tab" value="' . e($tab) . '"><input type="hidden" name="page" value="' . $page . '">'
        . '<input type="hidden" name="q" value="' . e($q) . '"><input type="hidden" name="statut" value="' . e($statutRaw) . '">'
        . '<button class="btn-sm ' . $cls . '">' . e($label) . '</button></form>';
};
$who = function (array $r): string {   
    $a = forumAuthor($r);
    $s = e($a['nom']) . ($a['badge'] === 'medecin' ? ' <span class="badge b-medecin">médecin</span>' : '');
    return !empty($r['id_user']) ? $s . ' <a href="../user_view.php?id=' . (int)$r['id_user'] . '" title="Fiche utilisateur">#' . (int)$r['id_user'] . '</a>' : $s;
};
$badge = fn(string $st, ?string $par = null) => '<span class="badge b-' . e($st) . '">' . ($st === 'masque' ? 'Masqué' . ($par === 'auto' ? ' (auto)' : '') : ($st === 'visible' ? 'Visible' : e(['en_attente' => 'En attente', 'traite' => 'Traité', 'rejete' => 'Rejeté'][$st] ?? $st))) . '</span>';
$tabUrl = fn(string $t) => '?tab=' . $t;
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - Administration</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/forum.css?v=2">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="admin forum">
<?php include __DIR__ . '/../_nav.php'; ?>
<div class="container" style="max-width:1150px"><?php showFlash(); ?>
<div class="card">
  <h2><?= e($m['titre']) ?> <small class="muted">— modération</small></h2>
  <div class="forum-tabs" role="navigation" aria-label="Sections du Cercle d'entraide">
    <?php foreach ($tabs as $k => $l): ?><a href="<?= $tabUrl($k) ?>" class="<?= $tab === $k ? 'cur' : '' ?>"><?= e($l) ?><?= $k === 'reports' && $pending ? ' <span class="badge">' . $pending . '</span>' : '' ?></a><?php endforeach; ?>
  </div>

<?php if ($tab === 'posts' || $tab === 'replies'): ?>
  <form method="get" data-validate class="forum-filters" style="grid-template-columns:2fr 1fr auto">
    <input type="hidden" name="tab" value="<?= e($tab) ?>">
    <div><label for="q">Recherche</label><input id="q" name="q" data-rule="search" maxlength="50" value="<?= e($q) ?>" placeholder="<?= $tab === 'posts' ? 'titre, message ou pseudo' : 'message ou pseudo' ?>"></div>
    <div><label for="statut">Statut</label><select id="statut" name="statut"><option value="">Tous</option>
      <option value="visible" <?= $statut === 'visible' ? 'selected' : '' ?>>Visibles</option><option value="masque" <?= $statut === 'masque' ? 'selected' : '' ?>>Masqués</option></select></div>
    <button>Filtrer</button>
  </form>
  <p class="muted"><?= (int)$total ?> résultat<?= $total > 1 ? 's' : '' ?></p>
  <?php if ($tab === 'posts'): ?><p><a class="btn btn-sm" href="<?= BASE_URL ?>/view/back/forum/form.php?cible=post">+ Ajouter une publication</a></p><?php endif; ?>

  <?php if ($tab === 'posts'): ?>
  <table><tr><th>ID</th><th>Publication</th><th>Auteur</th><th>Statut</th><th>Rép.</th><th>Date</th><th>Actions</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= (int)$r['id_post'] ?></td>
      <td><a href="<?= BASE_URL ?>/view/front/forum/post.php?id=<?= (int)$r['id_post'] ?>"><strong><?= e($r['titre']) ?></strong></a><br><span class="muted"><span class="badge b-cat"><?= e(forumCategories()[$r['categorie']] ?? $r['categorie']) ?></span> <?= e(forumExcerpt($r['contenu'], 90)) ?></span></td>
      <td><?= $who($r) ?></td><td><?= $badge($r['statut'], $r['masque_par']) ?></td><td><?= (int)$r['nb_reponses'] ?></td><td><?= e(forumDate($r['cree_le'])) ?></td>
      <td><div class="actions">
        <a class="btn btn-grey btn-sm" href="<?= BASE_URL ?>/view/back/forum/form.php?cible=post&id=<?= (int)$r['id_post'] ?>">Modifier</a>
        <?= $r['statut'] === 'visible' ? $act('adminHide', 'post', (int)$r['id_post'], 'Masquer', 'btn-orange') : $act('adminRestore', 'post', (int)$r['id_post'], 'Rétablir') ?>
        <?= $act('adminDelete', 'post', (int)$r['id_post'], 'Supprimer', 'btn-red', 'Supprimer définitivement cette publication, ses réponses et ses signalements ?') ?>
      </div></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="7" class="forum-empty">Aucune publication.</td></tr><?php endif; ?>
  </table>
  <?php else: ?>
  <table><tr><th>ID</th><th>Réponse</th><th>Auteur</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= (int)$r['id_reply'] ?></td>
      <td><?= e(forumExcerpt($r['contenu'], 140)) ?><br><span class="muted">dans <a href="<?= BASE_URL ?>/view/front/forum/post.php?id=<?= (int)$r['id_post'] ?>#r<?= (int)$r['id_reply'] ?>"><?= e(forumExcerpt($r['post_titre'], 60)) ?></a></span></td>
      <td><?= $who($r) ?></td><td><?= $badge($r['statut'], $r['masque_par']) ?></td><td><?= e(forumDate($r['cree_le'])) ?></td>
      <td><div class="actions">
        <a class="btn btn-grey btn-sm" href="<?= BASE_URL ?>/view/back/forum/form.php?cible=reply&id=<?= (int)$r['id_reply'] ?>">Modifier</a>
        <?= $r['statut'] === 'visible' ? $act('adminHide', 'reply', (int)$r['id_reply'], 'Masquer', 'btn-orange') : $act('adminRestore', 'reply', (int)$r['id_reply'], 'Rétablir') ?>
        <?= $act('adminDelete', 'reply', (int)$r['id_reply'], 'Supprimer', 'btn-red', 'Supprimer définitivement cette réponse ?') ?>
      </div></td></tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="6" class="forum-empty">Aucune réponse.</td></tr><?php endif; ?>
  </table>
  <?php endif; ?>
  <?= forumPager($page, $pages, ['tab' => $tab, 'q' => $q, 'statut' => $statut]) ?>

<?php elseif ($tab === 'reports'): ?>
  <form method="get" class="forum-filters" style="grid-template-columns:1fr auto;max-width:420px">
    <input type="hidden" name="tab" value="reports">
    <div><label for="statut">Afficher</label><select id="statut" name="statut">
      <?php foreach (['en_attente' => 'En attente', 'traite' => 'Traités (contenu masqué)', 'rejete' => 'Rejetés', 'tous' => 'Tous'] as $k => $l): ?><option value="<?= $k ?>" <?= $statutRaw === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <button>Filtrer</button>
  </form>
  <p class="muted"><?= (int)$total ?> contenu<?= $total > 1 ? 's' : '' ?> signalé<?= $total > 1 ? 's' : '' ?>. Un contenu est masqué automatiquement dès <?= FORUM_AUTOHIDE_AT ?> signalements en attente.</p>

  <?php foreach ($groups as $g): $t = $g['target']; $isPost = $g['cible'] === 'post';
        $hasPending = (bool)array_filter($g['reports'], fn($r) => $r['statut'] === 'en_attente'); ?>
    <div class="report-group">
      <div class="post-meta"><span class="badge b-cat"><?= $isPost ? 'Publication' : 'Réponse' ?> #<?= (int)$g['id_cible'] ?></span>
        <?php if ($t): ?><?= $badge($t['statut'], $t['masque_par']) ?><span>par <?= $who($t) ?></span><?php endif; ?>
        <strong><?= (int)$g['nb'] ?> signalement<?= $g['nb'] > 1 ? 's' : '' ?></strong></div>
      <?php if ($t): ?>
        <div class="quote"><?php if ($isPost): ?><strong><?= e($t['titre']) ?></strong><br><?php endif; ?><?= e(forumExcerpt($t['contenu'], 300)) ?></div>
        <a class="muted" href="<?= BASE_URL ?>/view/front/forum/post.php?id=<?= (int)$t['id_post'] ?><?= $isPost ? '' : '#r' . (int)$g['id_cible'] ?>">Voir la discussion →</a>
      <?php endif; ?>
      <ul><?php foreach ($g['reports'] as $r): $ra = forumAuthor($r); ?>
        <li><?= e($r['motif']) ?> <span class="muted">— <?= e($ra['nom']) ?>, <?= e(forumDate($r['cree_le'])) ?> <?= $badge($r['statut']) ?></span></li><?php endforeach; ?></ul>
      <?php if ($hasPending && $t): ?><div class="actions">
        <?= $act('adminAccept', $g['cible'], (int)$g['id_cible'], 'Accepter (masquer le contenu)', 'btn-orange') ?>
        <?= $act('adminReject', $g['cible'], (int)$g['id_cible'], 'Rejeter le signalement') ?>
        <?= $act('adminDelete', $g['cible'], (int)$g['id_cible'], 'Supprimer le contenu', 'btn-red', 'Supprimer définitivement ce contenu ?') ?>
      </div><?php endif; ?>
    </div>
  <?php endforeach; if (!$groups): ?><p class="forum-empty">Aucun signalement dans cette catégorie.</p><?php endif; ?>
  <?= forumPager($page, $pages, ['tab' => 'reports', 'statut' => $statutRaw === 'en_attente' ? '' : $statutRaw]) ?>

<?php else: $s = $stats; $maxDay = max(1, max($s['activite'])); $maxCat = max(1, ...array_column($s['categories'] ?: [['n' => 1]], 'n')); ?>
  <div class="grid">
    <div class="stat"><?= $s['posts'] ?><small>publications</small></div>
    <div class="stat"><?= $s['replies'] ?><small>réponses</small></div>
    <div class="stat"><?= $s['soutiens'] ?><small>soutiens</small></div>
    <div class="stat"><?= $s['membres'] ?><small>membres actifs</small></div>
    <div class="stat"><?= $s['posts_masques'] + $s['replies_masquees'] ?><small>contenus masqués</small></div>
    <div class="stat"><?= $s['signalements'] ?><small>signalements en attente</small></div>
  </div>
  <h4>Activité des 7 derniers jours (publications + réponses)</h4>
  <?php foreach ($s['activite'] as $d => $n): ?>
    <div class="bar-row"><span><?= e(date('d/m', strtotime($d))) ?></span><span class="bar"><i style="width:<?= round($n / $maxDay * 100) ?>%"></i></span><strong><?= $n ?></strong></div>
  <?php endforeach; ?>
  <h4>Publications par catégorie</h4>
  <?php foreach ($s['categories'] as $c): ?>
    <div class="bar-row"><span><?= e(forumCategories()[$c['categorie']] ?? $c['categorie']) ?></span><span class="bar"><i style="width:<?= round($c['n'] / $maxCat * 100) ?>%"></i></span><strong><?= (int)$c['n'] ?></strong></div>
  <?php endforeach; if (!$s['categories']): ?><p class="muted">Pas encore de données.</p><?php endif; ?>
  <div class="row" style="margin-top:10px">
    <div><h4>Publications les plus actives</h4>
      <?php foreach ($s['top_posts'] as $p): ?><p><a href="<?= BASE_URL ?>/view/front/forum/post.php?id=<?= (int)$p['id_post'] ?>"><?= e(forumExcerpt($p['titre'], 60)) ?></a><br><span class="muted"><?= (int)$p['nb_reponses'] ?> réponses · <?= (int)$p['nb_soutiens'] ?> soutiens</span></p>
      <?php endforeach; if (!$s['top_posts']) echo '<p class="muted">Pas encore de données.</p>'; ?></div>
    <div><h4>Membres les plus actifs</h4>
      <?php foreach ($s['top_membres'] as $u): ?><p><?= $who($u) ?><br><span class="muted"><?= (int)$u['n'] ?> contribution<?= $u['n'] > 1 ? 's' : '' ?></span></p>
      <?php endforeach; if (!$s['top_membres']) echo '<p class="muted">Pas encore de données.</p>'; ?></div>
  </div>
<?php endif; ?>
</div></div></body></html>
