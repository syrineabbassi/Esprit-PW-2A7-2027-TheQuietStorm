<?php
require_once __DIR__ . '/../model/Forum.php';
$forum = new Forum();
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/../helpers/forum_validation.php';
$action = $_GET['action'] ?? '';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
const FORUM_HOME = 'view/front/forum/index.php';
const FORUM_ADMIN = 'view/back/forum/index.php';
function forumPostUrl(int $id, string $anchor = ''): string {
    return 'view/front/forum/post.php?id=' . $id . $anchor;
}
function forumCsrf(): void {
    if (empty($_SESSION['csrf']) || empty($_POST['csrf'])) {
        http_response_code(403);
        die('Requête invalide (CSRF).');
    }
    checkCsrf();
}
function postedCible(): string {
    $c = (string)($_POST['cible'] ?? '');
    return in_array($c, ['post', 'reply'], true) ? $c : '';
}
function adminBackUrl(): string {
    $tab = in_array($_POST['tab'] ?? '', ['posts', 'replies', 'reports', 'stats'], true) ? $_POST['tab'] : 'posts';
    $qs = ['tab' => $tab];
    if (($p = (int)($_POST['page'] ?? 1)) > 1) $qs['page'] = $p;
    if (($q = mb_substr(trim((string)($_POST['q'] ?? '')), 0, 50)) !== '') $qs['q'] = $q;
    if (in_array($_POST['statut'] ?? '', ['visible', 'masque', 'en_attente', 'traite', 'rejete', 'tous'], true)) $qs['statut'] = $_POST['statut'];
    return FORUM_ADMIN . '?' . http_build_query($qs);
}
if (!$isPost) redirect(FORUM_HOME);
if (str_starts_with($action, 'admin')) {
    requireAdmin();
    forumCsrf();
    $adminId = (int)currentUser()['id'];
    if ($action === 'adminCreate') {
        $cible = postedCible();
        if ($cible === 'post') {
            $d = postForumData();
            $err = validatePost($d);
            if ($err) {
                flashErrors($err);
                redirect('view/back/forum/form.php?cible=post');
            }
            $newId = $forum->createPost($adminId, $d);
            flash('success', 'Publication ajoutée.');
            redirect('view/front/forum/post.php?id=' . $newId);
        }
        if ($cible === 'reply') {
            $postId = (int)($_POST['id_post'] ?? 0);
            $post = $forum->findPost($postId);
            $contenu = cacherMotsInterdits(forumClean((string)($_POST['contenu'] ?? '')));
            $err = validateReply($contenu);
            if (!$post || $post['statut'] !== 'visible' || $err) {
                flashErrors($err ?: ['Publication invalide ou masquée.']);
                redirect('view/back/forum/form.php?cible=reply');
            }
            $newId = $forum->createReply($postId, $adminId, $contenu);
            flash('success', 'Réponse ajoutée.');
            redirect('view/front/forum/post.php?id=' . $postId . '#r' . $newId);
        }
    }
    $cible = postedCible();
    $id = (int)($_POST['id'] ?? 0);
    $row = $cible === '' || $id <= 0 ? null : ($cible === 'post' ? $forum->findPost($id) : $forum->findReply($id));
    if (!$row) {
        flash('error', 'Contenu introuvable (déjà supprimé ?).');
        redirect(adminBackUrl());
    }
    $what = $cible === 'post' ? 'La publication' : 'La réponse';
    switch ($action) {
        case 'adminUpdate':
        if ($cible === 'post') {
            $d = postForumData();
            $err = validatePost($d);
            if ($err) {
                flashErrors($err);
                redirect('view/back/forum/form.php?cible=post&id=' . $id);
            }
            $forum->adminUpdatePost($id, $d);
        }
        else {
            $contenu = cacherMotsInterdits(forumClean((string)($_POST['contenu'] ?? '')));
            $err = validateReply($contenu);
            if ($err) {
                flashErrors($err);
                redirect('view/back/forum/form.php?cible=reply&id=' . $id);
            }
            $forum->adminUpdateReply($id, $contenu);
        }
        flash('success', 'Contenu modifié.');
        redirect(adminBackUrl());
        case 'adminHide': $forum->hide($cible, $id);
        flash('success', "$what a été masquée.");
        break;
        case 'adminAccept': $forum->hide($cible, $id);
        flash('success', "Signalement accepté : $what est masquée.");
        break;
        case 'adminRestore': $forum->restore($cible, $id);
        flash('success', "$what est de nouveau visible.");
        break;
        case 'adminReject': $forum->rejectReports($cible, $id);
        flash('success', 'Signalement rejeté.');
        break;
        case 'adminDelete':
        $cible === 'post' ? $forum->deletePost($id) : $forum->deleteReply($id);
        flash('success', "$what a été supprimée définitivement.");
        break;
        default: flash('error', 'Action inconnue.');
    }
    redirect(adminBackUrl());
}
requireModuleAccess('forum');
forumCsrf();
$uid = (int)currentUser()['id'];
if ($action === 'create') {
    $d = postForumData();
    $err = validatePost($d);
    if (!$err && $forum->countRecent('post', $uid) >= FORUM_RATE_POSTS) $err[] = 'Vous publiez très vite : patientez quelques minutes avant de publier à nouveau.';
    if ($err) {
        $_SESSION['forum_old'] = $d;
        flashErrors($err);
        redirect('view/front/forum/form.php');
    }
    $id = $forum->createPost($uid, $d);
    flash('success', 'Votre publication a été ajoutée.');
    redirect(forumPostUrl($id));
}
if ($action === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $post = $id > 0 ? $forum->findPost($id) : null;
    if (!$post || (int)$post['id_user'] !== $uid) {
        flash('error', 'Publication introuvable.');
        redirect(FORUM_HOME);
    }
    if ($post['statut'] !== 'visible') {
        flash('error', 'Cette publication est masquée par la modération : elle ne peut plus être modifiée.');
        redirect(forumPostUrl($id));
    }
    $d = postForumData();
    $err = validatePost($d);
    if ($err) {
        $_SESSION['forum_old'] = $d;
        flashErrors($err);
        redirect('view/front/forum/form.php?id=' . $id);
    }
    $forum->updatePost($id, $uid, $d);
    flash('success', 'Publication modifiée.');
    redirect(forumPostUrl($id));
}
if ($action === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    $post = $id > 0 ? $forum->findPost($id) : null;
    if (!$post || (int)$post['id_user'] !== $uid) {
        flash('error', 'Publication introuvable.');
        redirect(FORUM_HOME);
    }
    $forum->deletePost($id);
    flash('success', 'Publication supprimée.');
    redirect(FORUM_HOME);
}
if ($action === 'reply') {
    $pid = (int)($_POST['id_post'] ?? 0);
    $post = $pid > 0 ? $forum->findPost($pid) : null;
    if (!$post || $post['statut'] !== 'visible') {
        flash('error', 'Publication introuvable ou indisponible.');
        redirect(FORUM_HOME);
    }
    $c = cacherMotsInterdits(forumClean((string)($_POST['contenu'] ?? '')));
    $err = validateReply($c);
    if (!$err && $forum->countRecent('reply', $uid) >= FORUM_RATE_REPLIES) $err[] = 'Vous répondez très vite : patientez quelques minutes.';
    if ($err) {
        $_SESSION['forum_old_reply'] = $c;
        flashErrors($err);
        redirect(forumPostUrl($pid, '#repondre'));
    }
    $rid = $forum->createReply($pid, $uid, $c);
    flash('success', 'Votre réponse a été ajoutée.');
    redirect(forumPostUrl($pid, '#r' . $rid));
}
if ($action === 'updateReply') {
    $rid = (int)($_POST['id'] ?? 0);
    $r = $rid > 0 ? $forum->findReply($rid) : null;
    if (!$r || (int)$r['id_user'] !== $uid) {
        flash('error', 'Réponse introuvable.');
        redirect(FORUM_HOME);
    }
    if ($r['statut'] !== 'visible') {
        flash('error', 'Cette réponse est masquée par la modération : elle ne peut plus être modifiée.');
        redirect(forumPostUrl((int)$r['id_post']));
    }
    $c = cacherMotsInterdits(forumClean((string)($_POST['contenu'] ?? '')));
    $err = validateReply($c);
    if ($err) {
        $_SESSION['forum_old_edit'] = ['id' => $rid, 'contenu' => $c];
        flashErrors($err);
        redirect(forumPostUrl((int)$r['id_post'], '#r' . $rid));
    }
    $forum->updateReply($rid, $uid, $c);
    flash('success', 'Réponse modifiée.');
    redirect(forumPostUrl((int)$r['id_post'], '#r' . $rid));
}
if ($action === 'deleteReply') {
    $rid = (int)($_POST['id'] ?? 0);
    $r = $rid > 0 ? $forum->findReply($rid) : null;
    if (!$r || (int)$r['id_user'] !== $uid) {
        flash('error', 'Réponse introuvable.');
        redirect(FORUM_HOME);
    }
    $forum->deleteReply($rid);
    flash('success', 'Réponse supprimée.');
    redirect(forumPostUrl((int)$r['id_post']));
}
if ($action === 'report') {
    $cible = postedCible();
    $id = (int)($_POST['id'] ?? 0);
    $row = $cible === '' || $id <= 0 ? null : ($cible === 'post' ? $forum->findPost($id) : $forum->findReply($id));
    if (!$row || $row['statut'] !== 'visible') {
        flash('error', 'Contenu introuvable ou déjà traité.');
        redirect(FORUM_HOME);
    }
    $pid = $cible === 'post' ? $id : (int)$row['id_post'];
    if ((int)$row['id_user'] === $uid) {
        flash('error', 'Vous ne pouvez pas signaler votre propre contenu.');
        redirect(forumPostUrl($pid));
    }
    [$err, $motif] = validateReport((string)($_POST['raison'] ?? ''), forumClean((string)($_POST['detail'] ?? '')));
    if (!$err && $forum->countRecent('report', $uid) >= FORUM_RATE_REPORTS) $err[] = 'Trop de signalements en peu de temps : patientez quelques minutes.';
    if ($err) {
        flashErrors($err);
        redirect(forumPostUrl($pid));
    }
    $res = $forum->report($cible, $id, $uid, $motif);
    if (!$res['ok']) flash('error', 'Vous avez déjà signalé ce contenu.');
    elseif ($res['masque']) {
        flash('success', 'Merci. Plusieurs personnes ont signalé ce contenu : il est masqué en attendant la vérification de l\'équipe.');
        redirect($cible === 'post' && !(currentUser()['role'] === 'admin') ? FORUM_HOME : forumPostUrl($pid));
    }
    else flash('success', 'Merci, votre signalement a été transmis à l\'équipe de modération.');
    redirect(forumPostUrl($pid));
}
if ($action === 'support') {
    $pid = (int)($_POST['id_post'] ?? 0);
    $post = $pid > 0 ? $forum->findPost($pid) : null;
    if (!$post || $post['statut'] !== 'visible') {
        flash('error', 'Publication introuvable ou indisponible.');
        redirect(FORUM_HOME);
    }
    if ((int)$post['id_user'] === $uid) {
        flash('error', 'Vous ne pouvez pas soutenir votre propre publication.');
        redirect(forumPostUrl($pid));
    }
    $forum->toggleSupport($pid, $uid);
    redirect(forumPostUrl($pid));
}
flash('error', 'Action inconnue.');
redirect(FORUM_HOME);
