<?php require_once __DIR__ . '/../../../config.php'; requireModuleAccess('forum');
require_once __DIR__ . '/../../../model/Forum.php';
$forum = new Forum();
$m = modules()['forum']; $me = (int)currentUser()['id'];


$id = (int)($_GET['id'] ?? 0); $post = null;
if ($id > 0) {
    $post = $forum->findPost($id);
    if (!$post || (int)$post['id_user'] !== $me) { flash('error', 'Publication introuvable.'); redirect('view/front/forum/index.php'); }
    if ($post['statut'] !== 'visible') { flash('error', 'Cette publication est masquée par la modération : elle ne peut plus être modifiée.'); redirect('view/front/forum/post.php?id=' . $id); }
}
$old = $_SESSION['forum_old'] ?? null; unset($_SESSION['forum_old']);
$v = $old ?? ($post ? ['titre' => $post['titre'], 'contenu' => $post['contenu'], 'categorie' => $post['categorie']] : ['titre' => '', 'contenu' => '', 'categorie' => 'general']);
$action = BASE_URL . '/controller/ForumController.php?action=' . ($post ? 'update' : 'create');
?>
<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8"><title><?= $post ? 'Modifier la publication' : 'Nouvelle publication' ?> - <?= e($m['titre']) ?></title>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4"><link rel="stylesheet" href="<?= BASE_URL ?>/assets/forum.css?v=2">
<script src="<?= BASE_URL ?>/assets/forum.js?v=2" defer></script><link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head><body class="<?= bodyClass('forum') ?>">
<?php include __DIR__ . '/../_header.php'; ?>
<div class="container"><?php showFlash(); include __DIR__ . '/_urgence.php'; ?>
<div class="card">
  <p class="muted"><a href="<?= $post ? 'post.php?id=' . (int)$post['id_post'] : 'index.php' ?>">← Retour</a></p>
  <h2><?= $post ? 'Modifier ma publication' : 'Nouvelle publication' ?></h2>
  <form method="post" data-forum action="<?= e($action) ?>"><?= csrfField() ?>
    <?php if ($post): ?><input type="hidden" name="id" value="<?= (int)$post['id_post'] ?>"><?php endif; ?>
    <label for="categorie">Catégorie</label>
    <select id="categorie" name="categorie" data-label="Catégorie" required>
      <?php foreach (forumCategories() as $k => $l): ?><option value="<?= e($k) ?>" <?= $v['categorie'] === $k ? 'selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
    </select>
    <label for="titre">Titre</label>
    <input id="titre" name="titre" data-dictee required data-single-line data-min="<?= FORUM_TITRE_MIN ?>" data-max="<?= FORUM_TITRE_MAX ?>" data-label="Le titre" value="<?= e($v['titre']) ?>" autocomplete="off">
    <span class="counter" data-counter-for="titre"></span>
    <label for="contenu">Message</label>
    <textarea id="contenu" name="contenu" class="forum-text" data-dictee required data-min="<?= FORUM_POST_MIN ?>" data-max="<?= FORUM_POST_MAX ?>" data-label="Le message"><?= e($v['contenu']) ?></textarea>
    <span class="counter" data-counter-for="contenu"></span>
    <p class="muted">Ne partagez pas d'informations qui permettraient de vous identifier (nom, adresse, téléphone).</p>
    <button><?= $post ? 'Enregistrer' : 'Publier' ?></button>
    <a class="btn btn-grey" href="<?= $post ? 'post.php?id=' . (int)$post['id_post'] : 'index.php' ?>">Annuler</a>
  </form>
</div></div></body></html>
