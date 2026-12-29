<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../Model/PointMeteo.php";
/** Journal privé. La table historique meteo est conservée et enrichie de deux clés étrangères. */
final class JournalC
{
    private PDO $db;
    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? config::getConnexion();
    }
    private const JOIN = "SELECT j.*,m.titre AS scenario_titre,m.image,m.situation,s.nom AS sentiment_nom,s.description AS sentiment_description 
                FROM meteo j 
                LEFT JOIN meteo_scenario m ON m.id_scenario=j.id_scenario 
                LEFT JOIN sentiment s ON s.id_sentiment=j.id_sentiment";
    public function lister(int $idUtilisateur): array
    {
        $requete = $this->db->prepare(
            self::JOIN .
                " WHERE j.id_user=? ORDER BY j.jour DESC,j.id_meteo DESC"
        );
        $requete->execute([$idUtilisateur]);
        return $requete->fetchAll();
    }
    public function chercher(int $id, int $idUtilisateur): ?array
    {
        $requete = $this->db->prepare(
            self::JOIN . " WHERE j.id_meteo=? AND j.id_user=?"
        );
        $requete->execute([$id, $idUtilisateur]);
        return $requete->fetch() ?: null;
    }
    public function enregistrer(
        int $id,
        int $idUtilisateur,
        PointMeteo $point,
        array $scenario
    ): int {
        $donnees = [
            "jour" => $point->getJour(),
            "intensite" => $point->getIntensite(),
            "note" => $point->getNote(),
            "id_sentiment" => $point->getIdSentiment()
        ];
        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare(
                "SELECT id_sentiment,actif,owner_id 
                FROM sentiment 
                WHERE id_sentiment=? FOR UPDATE"
            );
            $lock->execute([$donnees["id_sentiment"]]);
            $sentiment = $lock->fetch();
            $existing = $id ? $this->chercher($id, $idUtilisateur) : null;
            if ($id && !$existing) {
                throw new DomainException(
                    "Cette entrée ne vous appartient pas."
                );
            }
            $lock = $this->db->prepare(
                "SELECT id_sentiment,actif,owner_id 
                FROM meteo_scenario 
                WHERE id_scenario=? FOR UPDATE"
            );
            $lock->execute([$scenario["id_scenario"]]);
            $card = $lock->fetch();
            $same =
                $existing &&
                (int) $existing["id_scenario"] ===
                    (int) $scenario["id_scenario"];
            if (
                ($card &&
                    $card["owner_id"] !== null &&
                    (int) $card["owner_id"] !== $idUtilisateur) ||
                ($sentiment &&
                    $sentiment["owner_id"] !== null &&
                    (int) $sentiment["owner_id"] !== $idUtilisateur)
            ) {
                throw new DomainException(
                    "Ce choix appartient à un autre utilisateur."
                );
            }
            if (!$card || !$sentiment) {
                throw new DomainException(
                    "Cette image ou son sentiment ne sont plus disponibles."
                );
            }
            if ($same) {
                $donnees["jour"] = $existing["jour"];
                $donnees["id_sentiment"] = $existing["id_sentiment"];
                $scenario["code_meteo"] = $existing["humeur"];
            } elseif (
                !$card["actif"] ||
                !$sentiment["actif"] ||
                (int) $card["id_sentiment"] !== (int) $donnees["id_sentiment"]
            ) {
                throw new DomainException(
                    "Cette image a changé. Choisissez-la de nouveau avant d’enregistrer."
                );
            }
            $values = [
                $donnees["jour"],
                $scenario["code_meteo"],
                $donnees["intensite"],
                $donnees["note"],
                $scenario["id_scenario"],
                $donnees["id_sentiment"]
            ];
            if ($id) {
                $values[] = $id;
                $values[] = $idUtilisateur;
                $requete = $this->db->prepare(
                    "UPDATE meteo SET jour=?,humeur=?,intensite=?,note=?,id_scenario=?,id_sentiment=? WHERE id_meteo=? AND id_user=?"
                );
                $requete->execute($values);
                $this->db->commit();
                return $id;
            }
            $values[] = $idUtilisateur;
            $requete = $this->db->prepare(
                "INSERT INTO meteo(jour,humeur,intensite,note,id_scenario,id_sentiment,id_user) VALUES(?,?,?,?,?,?,?)"
            );
            $requete->execute($values);
            $saved = (int) $this->db->lastInsertId();
            $this->db->commit();
            return $saved;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
    public function supprimer(int $id, int $idUtilisateur): bool
    {
        $requete = $this->db->prepare(
            "DELETE FROM meteo WHERE id_meteo=? AND id_user=?"
        );
        $requete->execute([$id, $idUtilisateur]);
        return $requete->rowCount() === 1;
    }
    public function statistiques(): array
    {
        return $this->db
            ->query(
                "SELECT COUNT(*) AS total,COUNT(DISTINCT id_user) AS participants,COUNT(DISTINCT jour) AS jours 
                FROM meteo"
            )
            ->fetch();
    }
}
