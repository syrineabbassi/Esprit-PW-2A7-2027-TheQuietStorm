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
const FORUM_URGENCE_TEXT = 'Le Cercle d\'entraide est un espace d\'échange, pas un service d\'urgence. '
. 'En cas de danger immédiat pour vous ou pour quelqu\'un d\'autre, appelez le SAMU (190) ou rendez-vous aux urgences les plus proches.';
function forumCategories() {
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

function forumReportReasons() {
    return ['Contenu inapproprié', 'Harcèlement ou moquerie', 'Conseil médical dangereux', 'Spam ou publicité', 'Propos pouvant nuire à quelqu\'un', 'Autre'];
}

function forumSorts() {
    return ['recent' => 'Plus récentes', 'actifs' => 'Plus actives', 'soutenus' => 'Plus soutenues'];
}

function motsInterdits() {
    return ['merde', 'putain', 'putains', 'connard', 'connards', 'connasse', 'salope', 'salopes', 'pute', 'putes', 'enculé', 'encule', 'bordel', 'con', 'cons', 'conne', 'fdp', 'fuck', 'shit', 'bitch', 'asshole'];
}

function cacherMotsInterdits($texte) {
    foreach (motsInterdits() as $mot) {
        $etoiles = str_repeat('*', mb_strlen($mot));
        $texte = preg_replace('/\b' . $mot . '\b/iu', $etoiles, $texte) ?? $texte;
    }
    return $texte;
}

function forumClean($s) {
    $s = str_replace("\r\n", "\n", $s);
    $s = str_replace("\r", "\n", $s);
    $s = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $s);
    $s = preg_replace("/\n{3,}/", "\n\n", $s);
    return trim($s);
}

function forumLen($s) {
    return mb_strlen($s, 'UTF-8');
}

function postForumData() {
    $titre = forumClean((string)($_POST['titre'] ?? ''));
    $titre = preg_replace('/\s+/u', ' ', $titre) ?? '';
    $contenu = forumClean((string)($_POST['contenu'] ?? ''));
    $categorie = (string)($_POST['categorie'] ?? '');

    return [
        'titre' => cacherMotsInterdits($titre),
        'contenu' => cacherMotsInterdits($contenu),
        'categorie' => $categorie,
    ];
}

function validatePost($d) {
    $err = [];

    if (!array_key_exists($d['categorie'], forumCategories())) {
        $err[] = 'Catégorie invalide.';
    }

    $l = forumLen($d['titre']);
    if ($l < FORUM_TITRE_MIN || $l > FORUM_TITRE_MAX) {
        $err[] = 'Le titre doit contenir de ' . FORUM_TITRE_MIN . ' à ' . FORUM_TITRE_MAX . ' caractères.';
    }

    $l = forumLen($d['contenu']);
    if ($l < FORUM_POST_MIN || $l > FORUM_POST_MAX) {
        $err[] = 'Le message doit contenir de ' . FORUM_POST_MIN . ' à ' . FORUM_POST_MAX . ' caractères.';
    }

    if (!mb_check_encoding($d['titre'] . $d['contenu'], 'UTF-8')) {
        $err[] = 'Texte invalide (encodage).';
    }

    return $err;
}

function validateReply($c) {
    $l = forumLen($c);
    if ($l < FORUM_REPLY_MIN || $l > FORUM_REPLY_MAX) {
        return ['La réponse doit contenir de ' . FORUM_REPLY_MIN . ' à ' . FORUM_REPLY_MAX . ' caractères.'];
    }
    if (!mb_check_encoding($c, 'UTF-8')) {
        return ['Texte invalide (encodage).'];
    }
    return [];
}

function validateReport($raison, $detail) {
    $err = [];

    if (!in_array($raison, forumReportReasons(), true)) {
        $err[] = 'Choisissez une raison de signalement.';
    }
    if (forumLen($detail) > FORUM_DETAIL_MAX) {
        $err[] = 'La précision ne doit pas dépasser ' . FORUM_DETAIL_MAX . ' caractères.';
    }

    $motif = $raison;
    if ($detail !== '') {
        $motif = $raison . ' — ' . $detail;
    }

    return [$err, $motif];
}

function forumAuthor($row) {
    if (empty($row['id_user']) || empty($row['auteur_role'])) {
        return ['nom' => 'Utilisateur supprimé', 'badge' => null, 'supprime' => true];
    }

    if ($row['auteur_role'] == 'medecin') {
        $nom = 'Dr ' . trim(($row['prenom'] ?? '') . ' ' . ($row['nom'] ?? ''));
        return ['nom' => $nom, 'badge' => 'medecin', 'supprime' => false];
    }

    if ($row['auteur_role'] == 'admin') {
        return ['nom' => 'Équipe The Quiet Storm', 'badge' => 'admin', 'supprime' => false];
    }

    $nom = 'Anonyme';
    if (isset($row['pseudo']) && $row['pseudo'] != '') {
        $nom = $row['pseudo'];
    }
    return ['nom' => $nom, 'badge' => null, 'supprime' => false];
}

function forumBadgeHtml($badge) {
    if ($badge == 'medecin') {
        return ' <span class="badge b-medecin" title="Compte médecin validé par l\'équipe">Professionnel vérifié</span>';
    }
    if ($badge == 'admin') {
        return ' <span class="badge b-admin">Modération</span>';
    }
    return '';
}

function forumDate($dt) {
    if (!$dt) {
        return '';
    }
    $t = strtotime($dt);
    if (!$t) {
        return '';
    }
    return date('d/m/Y à H:i', $t);
}

function forumExcerpt($s, $n = 180) {
    $s = preg_replace('/\s+/u', ' ', $s) ?? $s;
    if (forumLen($s) > $n) {
        return rtrim(mb_substr($s, 0, $n, 'UTF-8')) . '…';
    }
    return $s;
}

function forumText($s) {
    return nl2br(e($s), false);
}

function forumUrl($path, $params = []) {
    $url = BASE_URL . '/' . ltrim($path, '/');
    if ($params) {
        $url = $url . '?' . http_build_query($params);
    }
    return $url;
}

function forumPager($page, $pages, $params) {
    if ($pages <= 1) {
        return '';
    }

    $autres = [];
    foreach ($params as $cle => $valeur) {
        if ($valeur !== '' && $valeur !== null) {
            $autres[$cle] = $valeur;
        }
    }

    $out = '<p class="pager" style="margin-top:14px">';
    for ($i = 1; $i <= $pages; $i++) {
        $autres['page'] = $i;
        $href = '?' . http_build_query($autres);
        $classe = '';
        if ($i == $page) {
            $classe = ' class="cur" aria-current="page"';
        }
        $out = $out . '<a href="' . e($href) . '"' . $classe . '>' . $i . '</a>';
    }
    return $out . '</p>';
}
