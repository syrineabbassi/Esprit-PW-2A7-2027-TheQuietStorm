<?php require_once __DIR__ . '/../../../config.php'; requireModuleAccess('forum');
require_once __DIR__ . '/../../../model/Forum.php';
$forum = new Forum();
$m = modules()['forum']; $me = (int)currentUser()['id']; $isAdmin = currentUser()['role'] === 'admin';

$q    = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 50);
$cat  = array_key_exists($_GET['cat'] ?? '', forumCategories()) ? $_GET['cat'] : '';
$tri  = array_key_exists($_GET['tri'] ?? '', forumSorts()) ? $_GET['tri'] : 'recent';
$page = max(1, (int)($_GET['page'] ?? 1));
[$posts, $total] = $forum->search($q, $cat, $tri, $page, $me, $isAdmin);
$pages = max(1, (int)ceil($total / FORUM_PER_PAGE));
if ($page > $pages) { $page = $pages; [$posts, $total] = $forum->search($q, $cat, $tri, $page, $me, $isAdmin); }
$ctl = BASE_URL . '/controller/ForumController.php';
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= e($m['titre']) ?> - The Quiet Storm</title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/forum.css?v=2">
<script src="<?= BASE_URL ?>/assets/app.js" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="<?= bodyClass('forum') ?>">
<?php include __DIR__ . '/../_header.php'; ?>
<div class="container"><?php showFlash(); include __DIR__ . '/_urgence.php'; ?>
<div class="card">
  <div class="forum-head"><h2><?= e($m['titre']) ?></h2><a class="btn" href="form.php" style="margin:0">+ Nouvelle publication</a></div>
  <p class="muted">Écrivez, partagez, soutenez. Dans le Cercle d'entraide, chacun apparaît sous son pseudo.</p>
  <form method="get" data-validate class="forum-filters">
    <div><label for="q">Recherche</label><input id="q" name="q" data-rule="search" maxlength="50" value="<?= e($q) ?>" placeholder="mot-clé dans le titre ou le message"></div>
    <div><label for="cat">Catégorie</label><select id="cat" name="cat"><option value="">Toutes</option>
      <?php foreach (forumCategories() as $k => $l): ?><option value="<?= e($k) ?>" <?= $cat === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <div><label for="tri">Trier par</label><select id="tri" name="tri">
      <?php foreach (forumSorts() as $k => $l): ?><option value="<?= e($k) ?>" <?= $tri === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?></select></div>
    <button>Filtrer</button>
  </form>
</div>

<?php if (!$posts): ?>
  <div class="card forum-empty"><?= ($q !== '' || $cat !== '') ? 'Aucune publication ne correspond à votre recherche.' : 'Aucune publication pour le moment. Soyez la première personne à écrire.' ?></div>
<?php endif; ?>

<?php foreach ($posts as $p): $a = forumAuthor($p); ?>
  <article class="post-card">
    <h3><a href="post.php?id=<?= (int)$p['id_post'] ?>"><?= e($p['titre']) ?></a></h3>
    <div class="post-meta">
      <span class="badge b-cat"><?= e(forumCategories()[$p['categorie']] ?? $p['categorie']) ?></span>
      <?php if ($p['statut'] === 'masque'): ?><span class="badge b-masque">Masquée</span><?php endif; ?>
      <span>par <strong><?= e($a['nom']) ?></strong><?= forumBadgeHtml($a['badge']) ?></span>
      <span><?= e(forumDate($p['cree_le'])) ?></span>
    </div>
    <p><?= e(forumExcerpt($p['contenu'])) ?></p>
    <div class="post-stats"><span><?= (int)$p['nb_reponses'] ?> réponse<?= $p['nb_reponses'] > 1 ? 's' : '' ?></span><span><?= (int)$p['nb_soutiens'] ?> soutien<?= $p['nb_soutiens'] > 1 ? 's' : '' ?></span></div>
  </article>
<?php endforeach; ?>

<?= forumPager($page, $pages, ['q' => $q, 'cat' => $cat, 'tri' => $tri === 'recent' ? '' : $tri]) ?>
</div></body></html>
