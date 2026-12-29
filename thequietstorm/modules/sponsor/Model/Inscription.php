<?php
/** Inscriptions aux événements : places limitées et liste d'attente. */
final class Inscription
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? config::getConnexion();
    }

    /** Verrouille l'événement pour que deux personnes ne prennent pas la même place. */
    private function lock(int $eventId): int
    {
        $q = $this->db->prepare('SELECT places FROM evenement WHERE id_evenement = ? FOR UPDATE');
        $q->execute([$eventId]);
        return (int) $q->fetchColumn();
    }

    private function transaction(callable $work): mixed
    {
        $this->db->beginTransaction();
        try {
            $result = $work();
            $this->db->commit();
            return $result;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function count(int $eventId, string $statut = 'confirme'): int
    {
        $q = $this->db->prepare('SELECT COUNT(*) FROM inscription WHERE id_evenement = ? AND statut = ?');
        $q->execute([$eventId, $statut]);
        return (int) $q->fetchColumn();
    }

    public function statutOf(int $eventId, int $userId): ?string
    {
        $q = $this->db->prepare('SELECT statut FROM inscription WHERE id_evenement = ? AND id_user = ?');
        $q->execute([$eventId, $userId]);
        return $q->fetchColumn() ?: null;
    }

    /** Retourne 'confirme' ou 'attente'. Une seconde inscription ne change rien. */
    public function register(int $eventId, int $userId): string
    {
        return $this->transaction(function () use ($eventId, $userId) {
            $places = $this->lock($eventId);
            if ($existing = $this->statutOf($eventId, $userId)) {
                return $existing;
            }
            $statut = $this->count($eventId) < $places ? 'confirme' : 'attente';
            $q = $this->db->prepare('INSERT INTO inscription (id_evenement, id_user, statut) VALUES (?, ?, ?)');
            $q->execute([$eventId, $userId, $statut]);
            return $statut;
        });
    }

    public function cancel(int $eventId, int $userId): void
    {
        $this->transaction(function () use ($eventId, $userId) {
            $places = $this->lock($eventId);
            $q = $this->db->prepare('DELETE FROM inscription WHERE id_evenement = ? AND id_user = ?');
            $q->execute([$eventId, $userId]);
            $this->fill($eventId, $places);
        });
    }

    /** Fait passer les premiers de la liste d'attente sur les places libres. */
    public function promote(int $eventId): void
    {
        $this->transaction(fn () => $this->fill($eventId, $this->lock($eventId)));
    }

    private function fill(int $eventId, int $places): void
    {
        $free = $places - $this->count($eventId);
        if ($free > 0) {
            $q = $this->db->prepare("UPDATE inscription SET statut = 'confirme' WHERE id_evenement = ? AND statut = 'attente'
                                     ORDER BY id_inscription LIMIT " . (int) $free);
            $q->execute([$eventId]);
        }
    }

    public function forUser(int $userId): array
    {
        $q = $this->db->prepare('SELECT i.statut AS inscription, e.* FROM inscription i
                                 INNER JOIN evenement e ON e.id_evenement = i.id_evenement
                                 WHERE i.id_user = ? ORDER BY e.date_evenement');
        $q->execute([$userId]);
        return $q->fetchAll();
    }

    public function participants(int $eventId): array
    {
        $q = $this->db->prepare('SELECT u.nom, u.prenom, u.email, i.statut, i.cree_le FROM inscription i
                                 INNER JOIN user u ON u.id_user = i.id_user
                                 WHERE i.id_evenement = ? ORDER BY i.id_inscription');
        $q->execute([$eventId]);
        return $q->fetchAll();
    }
}
