<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../helpers/forum_validation.php';
class Forum {
    private $database;
    private $postSelect = "SELECT p.*, u.pseudo, u.prenom, u.nom, u.role AS auteur_role,
            (SELECT COUNT(*) FROM forum_reply r WHERE r.id_post = p.id_post AND r.statut = 'visible') AS nb_reponses,
            (SELECT COUNT(*) FROM forum_soutien s WHERE s.id_post = p.id_post) AS nb_soutiens,
            COALESCE((SELECT MAX(r2.cree_le) FROM forum_reply r2 WHERE r2.id_post = p.id_post AND r2.statut = 'visible'), p.cree_le) AS derniere_activite
            FROM forum_post p LEFT JOIN user u ON u.id_user = p.id_user";
    public function __construct() {
        $this->database = (new Database())->getConnection();
    }

    private function db(): PDO {
        return $this->database;
    }

    private function now(): string {
        return date('Y-m-d H:i:s');
    }

    private function target(string $cible): array {
        return $cible === 'reply' ? ['forum_reply', 'id_reply'] : ['forum_post', 'id_post'];
    }

    public function canView(array $row, int $viewerId, bool $isAdmin): bool {
        return $row['statut'] === 'visible' || $isAdmin || ((int)($row['id_user'] ?? 0) === $viewerId && $viewerId > 0);
    }

    private function like(string $q): string {
        return '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q) . '%';
    }

    public function search(string $q, string $cat, string $tri, int $page, int $viewerId, bool $isAdmin, int $perPage = FORUM_PER_PAGE): array {
        $where = ' WHERE 1';
        $p = [];
        if (!$isAdmin) {
            $where .= " AND (p.statut = 'visible' OR p.id_user = ?)";
            $p[] = $viewerId;
        }
        if ($q !== '') {
            $where .= " AND (p.titre LIKE ? ESCAPE '!' OR p.contenu LIKE ? ESCAPE '!')";
            $p[] = $this->like($q);
            $p[] = $this->like($q);
        }
        if ($cat !== '') {
            $where .= ' AND p.categorie = ?';
            $p[] = $cat;
        }
        $order = ['actifs' => 'derniere_activite DESC, p.id_post DESC', 'soutenus' => 'nb_soutiens DESC, p.cree_le DESC'][$tri] ?? 'p.cree_le DESC, p.id_post DESC';
        $c = $this->db()->prepare('SELECT COUNT(*) FROM forum_post p' . $where);
        $c->execute($p);
        $total = (int)$c->fetchColumn();
        $off = max(0, ($page - 1) * $perPage);
        $st = $this->db()->prepare($this->postSelect . $where . ' ORDER BY ' . $order . ' LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$off);
        $st->execute($p);
        return [$st->fetchAll(), $total];
    }

    public function findPost(int $id): ?array {
        $st = $this->db()->prepare($this->postSelect . ' WHERE p.id_post = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function createPost(int $uid, array $d): int {
        $st = $this->db()->prepare('INSERT INTO forum_post (id_user, titre, contenu, categorie, statut, cree_le) VALUES (?, ?, ?, ?, ?, ?)');
        $st->execute([$uid, $d['titre'], $d['contenu'], $d['categorie'], 'visible', $this->now()]);
        return (int)$this->db()->lastInsertId();
    }

    public function updatePost(int $id, int $uid, array $d): void {
        $st = $this->db()->prepare('UPDATE forum_post SET titre = ?, contenu = ?, categorie = ?, modifie_le = ? WHERE id_post = ? AND id_user = ?');
        $st->execute([$d['titre'], $d['contenu'], $d['categorie'], $this->now(), $id, $uid]);
    }

    public function adminUpdatePost(int $id, array $d): void {
        $st = $this->db()->prepare('UPDATE forum_post SET titre = ?, contenu = ?, categorie = ?, modifie_le = ? WHERE id_post = ?');
        $st->execute([$d['titre'], $d['contenu'], $d['categorie'], $this->now(), $id]);
    }

    public function deletePost(int $id): void {
        $db = $this->db();
        $db->beginTransaction();
        try {
            $db->prepare("DELETE FROM forum_report WHERE cible = 'reply' AND id_cible IN (SELECT id_reply FROM forum_reply WHERE id_post = ?)")->execute([$id]);
            $db->prepare("DELETE FROM forum_report WHERE cible = 'post' AND id_cible = ?")->execute([$id]);
            $db->prepare('DELETE FROM forum_post WHERE id_post = ?')->execute([$id]);
            $db->commit();
        }
        catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function replies(int $postId, int $viewerId, bool $isAdmin): array {
        $st = $this->db()->prepare("SELECT r.*, u.pseudo, u.prenom, u.nom, u.role AS auteur_role
                    FROM forum_reply r LEFT JOIN user u ON u.id_user = r.id_user
                    WHERE r.id_post = ? ORDER BY r.cree_le ASC, r.id_reply ASC");
        $st->execute([$postId]);
        $rows = $st->fetchAll();
        foreach ($rows as &$r) {
            $r['cache'] = !$this->canView($r, $viewerId, $isAdmin);
            if ($r['cache']) $r['contenu'] = '';
        }
        return $rows;
    }

    public function findReply(int $id): ?array {
        $st = $this->db()->prepare('SELECT r.*, u.pseudo, u.prenom, u.nom, u.role AS auteur_role FROM forum_reply r LEFT JOIN user u ON u.id_user = r.id_user WHERE r.id_reply = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function createReply(int $postId, int $uid, string $contenu): int {
        $st = $this->db()->prepare('INSERT INTO forum_reply (id_post, id_user, contenu, statut, cree_le) VALUES (?, ?, ?, ?, ?)');
        $st->execute([$postId, $uid, $contenu, 'visible', $this->now()]);
        return (int)$this->db()->lastInsertId();
    }

    public function updateReply(int $id, int $uid, string $contenu): void {
        $st = $this->db()->prepare('UPDATE forum_reply SET contenu = ?, modifie_le = ? WHERE id_reply = ? AND id_user = ?');
        $st->execute([$contenu, $this->now(), $id, $uid]);
    }

    public function adminUpdateReply(int $id, string $contenu): void {
        $st = $this->db()->prepare('UPDATE forum_reply SET contenu = ?, modifie_le = ? WHERE id_reply = ?');
        $st->execute([$contenu, $this->now(), $id]);
    }

    public function deleteReply(int $id): void {
        $db = $this->db();
        $db->beginTransaction();
        try {
            $db->prepare("DELETE FROM forum_report WHERE cible = 'reply' AND id_cible = ?")->execute([$id]);
            $db->prepare('DELETE FROM forum_reply WHERE id_reply = ?')->execute([$id]);
            $db->commit();
        }
        catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public function hasSupport(int $postId, int $uid): bool {
        $st = $this->db()->prepare('SELECT COUNT(*) FROM forum_soutien WHERE id_post = ? AND id_user = ?');
        $st->execute([$postId, $uid]);
        return (bool)$st->fetchColumn();
    }

    public function toggleSupport(int $postId, int $uid): bool {
        if ($this->hasSupport($postId, $uid)) {
            $this->db()->prepare('DELETE FROM forum_soutien WHERE id_post = ? AND id_user = ?')->execute([$postId, $uid]);
            return false;
        }
        try {
            $this->db()->prepare('INSERT INTO forum_soutien (id_post, id_user, cree_le) VALUES (?, ?, ?)')->execute([$postId, $uid, $this->now()]);
        }
        catch (PDOException $e) {
            if ($e->getCode() !== '23000') throw $e;
        }
        return true;
    }

    public function report(string $cible, int $idCible, int $uid, string $motif): array {
        $c = $this->db()->prepare('SELECT COUNT(*) FROM forum_report WHERE id_user = ? AND cible = ? AND id_cible = ?');
        $c->execute([$uid, $cible, $idCible]);
        if ((int)$c->fetchColumn() > 0) return ['ok' => false];
        try {
            $this->db()->prepare('INSERT INTO forum_report (id_user, cible, id_cible, motif, statut, cree_le) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([$uid, $cible, $idCible, $motif, 'en_attente', $this->now()]);
        }
        catch (PDOException $e) {
            if ($e->getCode() === '23000') return ['ok' => false];
            throw $e;
        }
        $n = $this->db()->prepare("SELECT COUNT(*) FROM forum_report WHERE cible = ? AND id_cible = ? AND statut = 'en_attente'");
        $n->execute([$cible, $idCible]);
        $masque = false;
        if ((int)$n->fetchColumn() >= FORUM_AUTOHIDE_AT) {
            [$t, $pk] = $this->target($cible);
            $u = $this->db()->prepare("UPDATE $t SET statut = 'masque', masque_par = 'auto' WHERE $pk = ? AND statut = 'visible'");
            $u->execute([$idCible]);
            $masque = $u->rowCount() > 0;
        }
        return ['ok' => true, 'masque' => $masque];
    }

    public function reportGroups(string $statut, int $page, int $perPage = 10): array {
        $where = $statut !== '' ? ' WHERE statut = ?' : '';
        $p = $statut !== '' ? [$statut] : [];
        $c = $this->db()->prepare('SELECT COUNT(*) FROM (SELECT 1 FROM forum_report' . $where . ' GROUP BY cible, id_cible) t');
        $c->execute($p);
        $total = (int)$c->fetchColumn();
        $off = max(0, ($page - 1) * $perPage);
        $g = $this->db()->prepare('SELECT cible, id_cible, COUNT(*) AS nb, MAX(cree_le) AS dernier FROM forum_report' . $where
        . ' GROUP BY cible, id_cible ORDER BY dernier DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)$off);
        $g->execute($p);
        $groups = $g->fetchAll();
        $rs = $this->db()->prepare('SELECT r.*, ru.pseudo, ru.prenom, ru.nom, ru.role AS auteur_role FROM forum_report r
                    LEFT JOIN user ru ON ru.id_user = r.id_user
                    WHERE r.cible = ? AND r.id_cible = ?' . ($statut !== '' ? ' AND r.statut = ?' : '') . ' ORDER BY r.cree_le ASC');
        foreach ($groups as &$gr) {
            $rs->execute(array_merge([$gr['cible'], $gr['id_cible']], $statut !== '' ? [$statut] : []));
            $gr['reports'] = $rs->fetchAll();
            $gr['target'] = $gr['cible'] === 'reply'
            ? ($this->findReply((int)$gr['id_cible']))
            : ($this->findPost((int)$gr['id_cible']));
        }
        return [$groups, $total];
    }

    public function pendingReports(): int {
        return (int)$this->db()->query("SELECT COUNT(*) FROM forum_report WHERE statut = 'en_attente'")->fetchColumn();
    }

    private function resolveReports(string $cible, int $id, string $statut): void {
        $this->db()->prepare("UPDATE forum_report SET statut = ?, traite_le = ? WHERE cible = ? AND id_cible = ? AND statut = 'en_attente'")
        ->execute([$statut, $this->now(), $cible, $id]);
    }

    public function hide(string $cible, int $id): void {
        [$t, $pk] = $this->target($cible);
        $this->db()->prepare("UPDATE $t SET statut = 'masque', masque_par = 'admin' WHERE $pk = ?")->execute([$id]);
        $this->resolveReports($cible, $id, 'traite');
    }

    public function restore(string $cible, int $id): void {
        [$t, $pk] = $this->target($cible);
        $this->db()->prepare("UPDATE $t SET statut = 'visible', masque_par = NULL WHERE $pk = ?")->execute([$id]);
        $this->resolveReports($cible, $id, 'rejete');
    }

    public function rejectReports(string $cible, int $id): void {
        [$t, $pk] = $this->target($cible);
        $this->db()->prepare("UPDATE $t SET statut = 'visible', masque_par = NULL WHERE $pk = ? AND masque_par = 'auto'")->execute([$id]);
        $this->resolveReports($cible, $id, 'rejete');
    }

    public function adminPosts(string $q, string $statut, int $page, int $perPage = 10): array {
        $where = ' WHERE 1';
        $p = [];
        if ($q !== '') {
            $where .= " AND (p.titre LIKE ? ESCAPE '!' OR p.contenu LIKE ? ESCAPE '!' OR u.pseudo LIKE ? ESCAPE '!')";
            $p = array_fill(0, 3, $this->like($q));
        }
        if ($statut !== '') {
            $where .= ' AND p.statut = ?';
            $p[] = $statut;
        }
        $c = $this->db()->prepare('SELECT COUNT(*) FROM forum_post p LEFT JOIN user u ON u.id_user = p.id_user' . $where);
        $c->execute($p);
        $total = (int)$c->fetchColumn();
        $st = $this->db()->prepare($this->postSelect . $where . ' ORDER BY p.cree_le DESC, p.id_post DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)max(0, ($page - 1) * $perPage));
        $st->execute($p);
        return [$st->fetchAll(), $total];
    }

    public function adminReplies(string $q, string $statut, int $page, int $perPage = 10): array {
        $from = ' FROM forum_reply r LEFT JOIN user u ON u.id_user = r.id_user JOIN forum_post p ON p.id_post = r.id_post';
        $where = ' WHERE 1';
        $p = [];
        if ($q !== '') {
            $where .= " AND (r.contenu LIKE ? ESCAPE '!' OR u.pseudo LIKE ? ESCAPE '!')";
            $p = array_fill(0, 2, $this->like($q));
        }
        if ($statut !== '') {
            $where .= ' AND r.statut = ?';
            $p[] = $statut;
        }
        $c = $this->db()->prepare('SELECT COUNT(*)' . $from . $where);
        $c->execute($p);
        $total = (int)$c->fetchColumn();
        $st = $this->db()->prepare('SELECT r.*, u.pseudo, u.prenom, u.nom, u.role AS auteur_role, p.titre AS post_titre' . $from . $where
        . ' ORDER BY r.cree_le DESC, r.id_reply DESC LIMIT ' . (int)$perPage . ' OFFSET ' . (int)max(0, ($page - 1) * $perPage));
        $st->execute($p);
        return [$st->fetchAll(), $total];
    }

    public function countRecent(string $kind, int $uid, int $minutes = FORUM_RATE_MINUTES): int {
        $table = ['post' => 'forum_post', 'reply' => 'forum_reply', 'report' => 'forum_report'][$kind] ?? null;
        if (!$table) return 0;
        $st = $this->db()->prepare("SELECT COUNT(*) FROM $table WHERE id_user = ? AND cree_le > ?");
        $st->execute([$uid, date('Y-m-d H:i:s', time() - $minutes * 60)]);
        return (int)$st->fetchColumn();
    }

    public function stats(): array {
        $db = $this->db();
        $one = fn(string $sql) => (int)$db->query($sql)->fetchColumn();
        $s = [
        'posts' => $one('SELECT COUNT(*) FROM forum_post'),
        'posts_masques'=> $one("SELECT COUNT(*) FROM forum_post WHERE statut = 'masque'"),
        'replies' => $one('SELECT COUNT(*) FROM forum_reply'),
        'replies_masquees' => $one("SELECT COUNT(*) FROM forum_reply WHERE statut = 'masque'"),
        'soutiens' => $one('SELECT COUNT(*) FROM forum_soutien'),
        'signalements' => $this->pendingReports(),
        'membres' => $one('SELECT COUNT(*) FROM (SELECT id_user FROM forum_post WHERE id_user IS NOT NULL UNION SELECT id_user FROM forum_reply WHERE id_user IS NOT NULL) t'),
        ];
        $s['top_posts'] = $db->query($this->postSelect . " WHERE p.statut = 'visible' ORDER BY nb_reponses DESC, nb_soutiens DESC, p.cree_le DESC LIMIT 5")->fetchAll();
        $s['categories'] = $db->query('SELECT categorie, COUNT(*) AS n FROM forum_post GROUP BY categorie ORDER BY n DESC')->fetchAll();
        $s['top_membres'] = $db->query('SELECT x.n, u.id_user, u.pseudo, u.prenom, u.nom, u.role AS auteur_role FROM (
                        SELECT t.id_user, COUNT(*) AS n FROM (
                            SELECT id_user FROM forum_post WHERE id_user IS NOT NULL
                            UNION ALL SELECT id_user FROM forum_reply WHERE id_user IS NOT NULL) t
                        GROUP BY t.id_user) x JOIN user u ON u.id_user = x.id_user ORDER BY x.n DESC LIMIT 5')->fetchAll();
        $days = [];
        for ($i = 6;
        $i >= 0;
        $i--) $days[date('Y-m-d', strtotime("-$i day"))] = 0;
        $since = date('Y-m-d', strtotime('-6 day')) . ' 00:00:00';
        foreach (['forum_post', 'forum_reply'] as $t) {
            $st = $db->prepare("SELECT cree_le FROM $t WHERE cree_le >= ?");
            $st->execute([$since]);
            foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $dt) {
                $d = substr($dt, 0, 10);
                if (isset($days[$d])) $days[$d]++;
            }
        }
        $s['activite'] = $days;
        return $s;
    }
}
