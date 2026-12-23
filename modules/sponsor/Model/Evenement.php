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
     * READ (Front Office) : le catalogue public.
     * Règle métier : seulement les événements VALIDÉS, À VENIR, dont le sponsor est ACTIF.
     */
    public function catalogue(): array
    {
        $q = $this->db->prepare(self::SELECT . " WHERE e.statut = 'valide' AND s.actif = 1 AND e.date_evenement >= ? ORDER BY e.date_evenement");
        $q->execute([date('Y-m-d H:i:s')]);
        return $q->fetchAll();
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
