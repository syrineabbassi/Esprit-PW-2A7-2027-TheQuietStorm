<?php
require_once __DIR__ . '/../../../config.php';
requireAdmin();
require_once __DIR__ . '/../../../model/Forum.php';
$forum = new Forum();
require_once __DIR__ . '/../../../helpers/forum_validation.php';
$cible = ($_GET['cible'] ?? 'post') === 'reply' ? 'reply' : 'post';
$id = (int)($_GET['id'] ?? 0);
$row = $id > 0 ? ($cible === 'post' ? $forum->findPost($id) : $forum->findReply($id)) : null;
if ($id > 0 && !$row) { flash('error', 'Contenu introuvable.'); redirect('view/back/forum/index.php?tab=' . ($cible === 'post' ? 'posts' : 'replies')); }
$parentId = $cible === 'reply' ? (int)($row['id_post'] ?? $_GET['id_post'] ?? 0) : 0;
$parent = $parentId ? $forum->findPost($parentId) : null;
if ($cible === 'reply' && !$parent) { flash('error', 'Choisissez une publication valide.'); redirect('view/back/forum/index.php?tab=replies'); }
$v = $row ?: ['titre'=>'', 'contenu'=>'', 'categorie'=>'general'];
[$posts, $postTotal] = $forum->search('', '', 'recent', 1, (int)currentUser()['id'], true, 1000);
$action = BASE_URL . '/controller/ForumController.php?action=' . ($id ? 'adminUpdate' : 'adminCreate');
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= $id ? 'Modifier' : 'Ajouter' ?> <?= $cible === 'post' ? 'une publication' : 'une réponse' ?></title><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/forum.css?v=2"><script src="<?= BASE_URL ?>/assets/forum.js?v=2" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="admin forum">
<?php include __DIR__ . '/_nav.php'; ?><div class="container" style="max-width:1150px"><?php showFlash(); ?><div class="card">
<h2><?= $id ? 'Modifier' : 'Ajouter' ?> <?= $cible === 'post' ? 'une publication' : 'une réponse' ?></h2>
<form method="post" data-forum action="<?= e($action) ?>"><?= csrfField() ?><input type="hidden" name="cible" value="<?= e($cible) ?>">
<?php if ($id): ?><input type="hidden" name="id" value="<?= $id ?>"><?php endif; ?>
<?php if ($cible === 'reply'): ?>
<?php if ($id): ?><input type="hidden" name="id_post" value="<?= $parentId ?>"><p class="muted">Publication : <?= e($parent['titre']) ?></p><?php else: ?>
<label for="id_post">Publication</label><select id="id_post" name="id_post" required><option value="">Choisir une publication</option><?php foreach ($posts as $post): if ($post['statut'] !== 'visible') continue; ?><option value="<?= (int)$post['id_post'] ?>"><?= e($post['titre']) ?></option><?php endforeach; ?></select>
<?php endif; ?><?php else: ?>
<label for="categorie">Catégorie</label><select id="categorie" name="categorie" required><?php foreach (forumCategories() as $k=>$l): ?><option value="<?= e($k) ?>" <?= $v['categorie']===$k?'selected':'' ?>><?= e($l) ?></option><?php endforeach; ?></select>
<label for="titre">Titre</label><input id="titre" name="titre" required data-single-line data-min="<?= FORUM_TITRE_MIN ?>" data-max="<?= FORUM_TITRE_MAX ?>" data-label="Le titre" value="<?= e($v['titre']) ?>">
<?php endif; ?>
<label for="contenu">Contenu</label><textarea id="contenu" name="contenu" required data-min="<?= $cible==='post'?FORUM_POST_MIN:FORUM_REPLY_MIN ?>" data-max="<?= $cible==='post'?FORUM_POST_MAX:FORUM_REPLY_MAX ?>" data-label="Le contenu"><?= e($v['contenu']) ?></textarea>
<button><?= $id ? 'Enregistrer' : 'Ajouter' ?></button> <a class="btn btn-grey" href="<?= BASE_URL ?>/view/back/forum/index.php?tab=<?= $cible==='post'?'posts':'replies' ?>">Retour</a>
</form></div></div></body></html>
