<?php
/** Entité Événement : CRUD. Chaque événement est financé par un sponsor (jointure INNER JOIN). */
final class Evenement
{
    public const TYPES = [
        'atelier' => 'Atelier', 'conference' => 'Conférence', 'groupe_parole' => 'Groupe de parole',
        'webinaire' => 'Webinaire', 'marche_solidaire' => 'Marche solidaire',
    ];
    public const STATUTS = ['en_attente' => 'En attente', 'valide' => 'Validé', 'refuse' => 'Refusé'];

    private PDO $db;

    // Requête de base : l'événement + les informations de son sponsor.
    private const SELECT = 'SELECT e.*, s.nom AS sponsor_nom, s.description AS sponsor_description,
                                   s.site_web AS sponsor_site, s.actif AS sponsor_actif
                            FROM evenement e
                            INNER JOIN sponsor s ON s.id_sponsor = e.id_sponsor';

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? config::getConnexion();
    }

    /** READ (Back Office) : tous les événements, ou ceux d'un utilisateur. */
    public function all(?int $ownerId = null): array
    {
        if ($ownerId !== null) {
            $q = $this->db->prepare(self::SELECT . ' WHERE e.id_user = ? ORDER BY e.date_evenement DESC');
            $q->execute([$ownerId]);
            return $q->fetchAll();
        }
        return $this->db->query(self::SELECT . ' ORDER BY e.date_evenement DESC')->fetchAll();
    }

    /**
     * Catalogue public : événements validés, à venir, d'un sponsor actif,
     * avec recherche, filtres et tri.
     */
    public function catalogue(string $search = '', string $type = '', int $sponsor = 0, string $sort = 'date'): array
    {
        $sql = self::SELECT . " WHERE e.statut = 'valide' AND s.actif = 1 AND e.date_evenement >= ?";
        $params = [date('Y-m-d H:i:s')];
        if ($search !== '') {
            $sql .= ' AND (e.titre LIKE ? OR e.description LIKE ? OR e.lieu LIKE ?)';
            $like = '%' . addcslashes($search, '%_\\') . '%';
            array_push($params, $like, $like, $like);
        }
        if (isset(self::TYPES[$type])) {
            $sql .= ' AND e.type_evenement = ?';
            $params[] = $type;
        }
        if ($sponsor > 0) {
            $sql .= ' AND e.id_sponsor = ?';
            $params[] = $sponsor;
        }
        $orders = ['date' => 'e.date_evenement', 'titre' => 'e.titre', 'places' => 'e.places DESC'];
        $q = $this->db->prepare($sql . ' ORDER BY ' . ($orders[$sort] ?? $orders['date']));
        $q->execute($params);
        return $q->fetchAll();
    }

    /** Sponsors présents dans le catalogue (liste du filtre). */
    public function catalogueSponsors(): array
    {
        $q = $this->db->prepare("SELECT DISTINCT s.id_sponsor, s.nom FROM sponsor s
                                 INNER JOIN evenement e ON e.id_sponsor = s.id_sponsor
                                 WHERE e.statut = 'valide' AND s.actif = 1 AND e.date_evenement >= ? ORDER BY s.nom");
        $q->execute([date('Y-m-d H:i:s')]);
        return $q->fetchAll();
    }

    /** Données des graphiques : [libellé => valeur]. */
    public function chartData(): array
    {
        $pairs = fn (string $sql) => $this->db->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
        $types = [];
        foreach ($pairs('SELECT type_evenement, COUNT(*) FROM evenement GROUP BY type_evenement') as $k => $v) {
            $types[self::TYPES[$k]] = $v;
        }
        return [
            'Budget validé par sponsor (DT)' => $pairs("SELECT s.nom, SUM(e.budget) FROM evenement e INNER JOIN sponsor s ON s.id_sponsor = e.id_sponsor
                                                        WHERE e.statut = 'valide' GROUP BY s.id_sponsor, s.nom ORDER BY 2 DESC"),
            'Événements par type' => $types,
            'Inscriptions confirmées par événement' => $pairs("SELECT CONCAT(e.titre, ' (n° ', e.id_evenement, ')'), COUNT(*) FROM inscription i
                                                        INNER JOIN evenement e ON e.id_evenement = i.id_evenement
                                                        WHERE i.statut = 'confirme' GROUP BY e.id_evenement, e.titre ORDER BY 2 DESC LIMIT 10"),
        ];
    }

    public function find(int $id): ?array
    {
        $q = $this->db->prepare(self::SELECT . ' WHERE e.id_evenement = ?');
        $q->execute([$id]);
        return $q->fetch() ?: null;
    }

    /** CREATE si $id = 0, sinon UPDATE. */
    public function save(int $id, array $d): int
    {
        $values = [$d['titre'], $d['type_evenement'], $d['description'], $d['date_evenement'], $d['lieu'],
                   $d['places'], $d['budget'], $d['statut'], $d['id_sponsor']];
        if ($id) {
            $values[] = $id;
            $q = $this->db->prepare('UPDATE evenement SET titre = ?, type_evenement = ?, description = ?, date_evenement = ?, lieu = ?,
                                     places = ?, budget = ?, statut = ?, id_sponsor = ? WHERE id_evenement = ?');
            $q->execute($values);
            return $id;
        }
        $values[] = $d['id_user'];
        $q = $this->db->prepare('INSERT INTO evenement (titre, type_evenement, description, date_evenement, lieu, places, budget, statut, id_sponsor, id_user)
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $q->execute($values);
        return (int) $this->db->lastInsertId();
    }

    public function delete(int $id): void
    {
        $q = $this->db->prepare('DELETE FROM evenement WHERE id_evenement = ?');
        $q->execute([$id]);
    }

    /** Règle métier : l'administrateur valide ou refuse un événement proposé. */
    public function setStatut(int $id, string $statut): void
    {
        $q = $this->db->prepare('UPDATE evenement SET statut = ? WHERE id_evenement = ?');
        $q->execute([$statut, $id]);
    }

    /** Statistiques du Back Office. */
    public function stats(): array
    {
        return $this->db->query("SELECT COUNT(*) AS total,
                                        COALESCE(SUM(statut = 'en_attente'), 0) AS en_attente,
                                        COALESCE(SUM(statut = 'valide'), 0) AS valides,
                                        COALESCE(SUM(CASE WHEN statut = 'valide' THEN budget ELSE 0 END), 0) AS budget_valide
                                 FROM evenement")->fetch();
    }

    /** Image illustrant le type d'événement. */
    public static function image(string $type): string
    {
        return 'assets/img/sponsor/' . (isset(self::TYPES[$type]) ? $type : 'atelier') . '.svg';
    }
}
