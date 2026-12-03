<?php
const FORUM_TITRE_MIN = 5;
const FORUM_TITRE_MAX = 120;
const FORUM_POST_MIN = 10;
const FORUM_POST_MAX = 5000;
const FORUM_REPLY_MIN = 2;
const FORUM_REPLY_MAX = 2000;
const FORUM_DETAIL_MAX = 200;
const FORUM_PER_PAGE = 10;
const FORUM_AUTOHIDE_AT = 3;
const FORUM_RATE_MINUTES = 10;
const FORUM_RATE_POSTS = 5;
const FORUM_RATE_REPLIES = 10;
const FORUM_RATE_REPORTS = 10;
const FORUM_URGENCE_TEXT = 'Le forum est un espace d\'entraide, pas un service d\'urgence. '
. 'En cas de danger immédiat pour vous ou pour quelqu\'un d\'autre, appelez le SAMU (190) ou rendez-vous aux urgences les plus proches.';
function forumCategories(): array {
    return [
    'general' => 'Général',
    'anxiete' => 'Anxiété',
    'depression' => 'Dépression',
    'addiction' => 'Addiction',
    'sommeil' => 'Sommeil',
    'relations' => 'Relations',
    'temoignage' => 'Témoignage',
    'pro' => 'Question aux professionnels',
    ];
}
function forumReportReasons(): array {
    return ['Contenu inapproprié', 'Harcèlement ou moquerie', 'Conseil médical dangereux', 'Spam ou publicité', 'Propos pouvant nuire à quelqu\'un', 'Autre'];
}
function forumSorts(): array {
    return ['recent' => 'Plus récentes', 'actifs' => 'Plus actives', 'soutenus' => 'Plus soutenues'];
}
function forumClean(string $s): string {
    $s = str_replace(["\r\n", "\r"], "\n", $s);
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $s) ?? '';
    $s = preg_replace("/\n{3,}/", "\n\n", $s) ?? '';
    return trim($s);
}
function forumLen(string $s): int {
    return mb_strlen($s, 'UTF-8');
}
function postForumData(): array {
    return [
    'titre' => preg_replace('/\s+/u', ' ', forumClean((string)($_POST['titre'] ?? ''))) ?? '',
    'contenu' => forumClean((string)($_POST['contenu'] ?? '')),
    'categorie' => (string)($_POST['categorie'] ?? ''),
    ];
}
function validatePost(array $d): array {
    $err = [];
    if (!array_key_exists($d['categorie'], forumCategories())) $err[] = 'Catégorie invalide.';
    $l = forumLen($d['titre']);
    if ($l < FORUM_TITRE_MIN || $l > FORUM_TITRE_MAX) $err[] = 'Le titre doit contenir de ' . FORUM_TITRE_MIN . ' à ' . FORUM_TITRE_MAX . ' caractères.';
    $l = forumLen($d['contenu']);
    if ($l < FORUM_POST_MIN || $l > FORUM_POST_MAX) $err[] = 'Le message doit contenir de ' . FORUM_POST_MIN . ' à ' . FORUM_POST_MAX . ' caractères.';
    if (!mb_check_encoding($d['titre'] . $d['contenu'], 'UTF-8')) $err[] = 'Texte invalide (encodage).';
    return $err;
}
function validateReply(string $c): array {
    $l = forumLen($c);
    if ($l < FORUM_REPLY_MIN || $l > FORUM_REPLY_MAX) return ['La réponse doit contenir de ' . FORUM_REPLY_MIN . ' à ' . FORUM_REPLY_MAX . ' caractères.'];
    if (!mb_check_encoding($c, 'UTF-8')) return ['Texte invalide (encodage).'];
    return [];
}
function validateReport(string $raison, string $detail): array {
    $err = [];
    if (!in_array($raison, forumReportReasons(), true)) $err[] = 'Choisissez une raison de signalement.';
    if (forumLen($detail) > FORUM_DETAIL_MAX) $err[] = 'La précision ne doit pas dépasser ' . FORUM_DETAIL_MAX . ' caractères.';
    $motif = $raison . ($detail !== '' ? ' — ' . $detail : '');
    return [$err, $motif];
}
function forumAuthor(array $row): array {
    if (empty($row['id_user']) || empty($row['auteur_role'])) return ['nom' => 'Utilisateur supprimé', 'badge' => null, 'supprime' => true];
    switch ($row['auteur_role']) {
        case 'medecin': return ['nom' => 'Dr ' . trim(($row['prenom'] ?? '') . ' ' . ($row['nom'] ?? '')), 'badge' => 'medecin', 'supprime' => false];
        case 'admin': return ['nom' => 'Équipe The Quiet Storm', 'badge' => 'admin', 'supprime' => false];
        default: return ['nom' => ($row['pseudo'] ?? '') !== '' ? $row['pseudo'] : 'Anonyme', 'badge' => null, 'supprime' => false];
    }
}
function forumBadgeHtml(?string $badge): string {
    if ($badge === 'medecin') return ' <span class="badge b-medecin" title="Compte médecin validé par l\'équipe">Professionnel vérifié</span>';
    if ($badge === 'admin') return ' <span class="badge b-admin">Modération</span>';
    return '';
}
function forumDate(?string $dt): string {
    if (!$dt) return '';
    $t = strtotime($dt);
    return $t ? date('d/m/Y à H:i', $t) : '';
}
function forumExcerpt(string $s, int $n = 180): string {
    $s = preg_replace('/\s+/u', ' ', $s) ?? $s;
    return forumLen($s) > $n ? rtrim(mb_substr($s, 0, $n, 'UTF-8')) . '…' : $s;
}
function forumText(string $s): string {
    return nl2br(e($s), false);
}
function forumUrl(string $path, array $params = []): string {
    return BASE_URL . '/' . ltrim($path, '/') . ($params ? '?' . http_build_query($params) : '');
}
function forumPager(int $page, int $pages, array $params): string {
    if ($pages <= 1) return '';
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    $out = '<p class="pager" style="margin-top:14px">';
    for ($i = 1;
    $i <= $pages;
    $i++) {
        if ($i !== 1 && $i !== $pages && abs($i - $page) > 3) {
            if (abs($i - $page) === 4) $out .= '… ';
            continue;
        }
        $href = '?' . http_build_query($params + ['page' => $i]);
        $out .= '<a href="' . e($href) . '"' . ($i === $page ? ' class="cur" aria-current="page"' : '') . '>' . $i . '</a>';
    }
    return $out . '</p>';
}
