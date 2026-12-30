<?php
/** Entité Sponsor : CRUD. Toutes les requêtes sont préparées (PDO). */
final class Sponsor
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? config::getConnexion();
    }

    /**
     * READ (liste) : sponsors avec le nombre d'événements et le budget total des événements validés
     * (jointure LEFT JOIN evenement). $ownerId : ne garder que les sponsors d'un utilisateur.
     */
    public function all(?int $ownerId = null): array
    {
        $sql = "SELECT s.*,
                       COUNT(e.id_evenement) AS nb_evenements,
                       COALESCE(SUM(CASE WHEN e.statut = 'valide' THEN e.budget ELSE 0 END), 0) AS total_budget
                FROM sponsor s
                LEFT JOIN evenement e ON e.id_sponsor = s.id_sponsor";
        $args = [];
        if ($ownerId !== null) {
            $sql .= ' WHERE s.id_user = ?';
            $args[] = $ownerId;
        }
        $q = $this->db->prepare($sql . ' GROUP BY s.id_sponsor ORDER BY s.nom');
        $q->execute($args);
        return $q->fetchAll();
    }

    /** READ (un seul). */
    public function find(int $id): ?array
    {
        $q = $this->db->prepare('SELECT * FROM sponsor WHERE id_sponsor = ?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    /** CREATE si $id = 0, sinon UPDATE. */
    public function save(int $id, array $d): int
    {
        $site = $d['site_web'] === '' ? null : $d['site_web'];
        if ($id) {
            $q = $this->db->prepare('UPDATE sponsor SET nom = ?, description = ?, site_web = ?, actif = ? WHERE id_sponsor = ?');
            $q->execute([$d['nom'], $d['description'], $site, $d['actif'], $id]);
            return $id;
        }
        $q = $this->db->prepare('INSERT INTO sponsor (nom, description, site_web, actif, id_user) VALUES (?, ?, ?, ?, ?)');
        $q->execute([$d['nom'], $d['description'], $site, $d['actif'], $d['id_user']]);
        return (int) $this->db->lastInsertId();
    }

    /** DELETE. */
    public function delete(int $id): void
    {
        $q = $this->db->prepare('DELETE FROM sponsor WHERE id_sponsor = ?');
        $q->execute([$id]);
    }

    public function countEvents(int $id): int
    {
        $q = $this->db->prepare('SELECT COUNT(*) FROM evenement WHERE id_sponsor = ?');
        $q->execute([$id]);
        return (int) $q->fetchColumn();
    }

    public function nameExists(string $nom, int $exceptId = 0): bool
    {
        $q = $this->db->prepare('SELECT COUNT(*) FROM sponsor WHERE nom = ? AND id_sponsor <> ?');
        $q->execute([$nom, $exceptId]);
        return (int) $q->fetchColumn() > 0;
    }

    /** Règle métier : le niveau du sponsor dépend du budget total de ses événements validés. */
    public static function niveau(int $totalBudget): string
    {
        if ($totalBudget >= 5000) {
            return 'Or';
        }
        return $totalBudget >= 1000 ? 'Argent' : 'Bronze';
    }
}
