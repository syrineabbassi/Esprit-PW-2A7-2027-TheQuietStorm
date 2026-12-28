<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../Model/Meteo.php";
/** Entité Météo du catalogue : une carte/photo/situation appartient à un sentiment. */
final class MeteoC
{
    public const TYPES = [
        "ensoleille" => "Ensoleillée",
        "nuageux" => "Nuageuse",
        "pluvieux" => "Pluvieuse",
        "orageux" => "Orageuse",
        "brumeux" => "Brumeuse"
    ];
    private PDO $db;
    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? config::getConnexion();
    }
    public function lister(bool $active = false): array
    {
        // Jointure demandée pour la validation : N cartes météo -> 1 sentiment.
        $requete = $this->db->query(
            "SELECT m.*,s.nom AS sentiment_nom,s.description AS sentiment_description,s.owner_id AS sentiment_owner,s.actif AS sentiment_actif 
                FROM meteo_scenario m 
                INNER JOIN sentiment s ON m.id_sentiment=s.id_sentiment" .
                ($active ? " WHERE m.actif=1 AND s.actif=1" : "") .
                " ORDER BY m.id_scenario"
        );
        return $requete->fetchAll();
    }
    public function chercher(int $id, bool $active = false): ?array
    {
        $requete = $this->db->prepare(
            "SELECT m.*,s.nom AS sentiment_nom,s.description AS sentiment_description,s.owner_id AS sentiment_owner,s.actif AS sentiment_actif 
                FROM meteo_scenario m 
                INNER JOIN sentiment s ON m.id_sentiment=s.id_sentiment 
                WHERE m.id_scenario=?" .
                ($active ? " AND m.actif=1 AND s.actif=1" : "")
        );
        $requete->execute([$id]);
        return $requete->fetch() ?: null;
    }
    public function listerPourUtilisateur(
        int $idUtilisateur,
        bool $active = true
    ): array {
        return array_values(
            array_filter(
                $this->lister($active),
                fn($m) => ($m["owner_id"] === null ||
                    (int) $m["owner_id"] === $idUtilisateur) &&
                    ($m["sentiment_owner"] === null ||
                        (int) $m["sentiment_owner"] === $idUtilisateur)
            )
        );
    }
    public function chercherDisponible(
        int $id,
        int $idUtilisateur,
        bool $active = true
    ): ?array {
        $m = $this->chercher($id, $active);
        return $m &&
            ($m["owner_id"] === null ||
                (int) $m["owner_id"] === $idUtilisateur) &&
            ($m["sentiment_owner"] === null ||
                (int) $m["sentiment_owner"] === $idUtilisateur)
            ? $m
            : null;
    }
    public function chercherPersonnel(int $id, int $idUtilisateur): ?array
    {
        $m = $this->chercher($id);
        return $m &&
            $m["owner_id"] !== null &&
            (int) $m["owner_id"] === $idUtilisateur
            ? $m
            : null;
    }
    public function enregistrer(int $id, Meteo $meteo, ?int $owner = null): int
    {
        $donnees = [
            "titre" => $meteo->getTitre(),
            "code_meteo" => $meteo->getCodeMeteo(),
            "situation" => $meteo->getSituation(),
            "image" => $meteo->getImage(),
            "id_sentiment" => $meteo->getIdSentiment(),
            "actif" => $meteo->getActif()
        ];
        $donnees["titre"] = trim(
            preg_replace("/[\p{Z}\s]+/u", " ", $donnees["titre"])
        );
        $this->db->beginTransaction();
        try {
            $this->lockCommon();
            $requete = $this->db->prepare(
                "SELECT actif,owner_id 
                FROM sentiment 
                WHERE id_sentiment=? FOR UPDATE"
            );
            $requete->execute([$donnees["id_sentiment"]]);
            $sentiment = $requete->fetch();
            if (!$sentiment || ($donnees["actif"] && !$sentiment["actif"])) {
                throw new DomainException(
                    "Une carte visible doit porter un sentiment actif."
                );
            }
            $old = $id ? $this->chercher($id) : null;
            $scope = $old ? $old["owner_id"] : $owner;
            if ($old && !$donnees["actif"]) {
                $this->protectLastChoice($old);
            }
            if ($scope !== $sentiment["owner_id"]) {
                throw new DomainException(
                    "La carte et son sentiment doivent appartenir au même catalogue."
                );
            }
            $requete = $this->db->prepare(
                "SELECT id_scenario 
                FROM meteo_scenario 
                WHERE owner_id <=> ? AND titre=? AND id_scenario<>?"
            );
            $requete->execute([$scope, $donnees["titre"], $id]);
            if ($requete->fetchColumn()) {
                throw new DomainException(
                    "Une carte porte déjà ce titre dans votre catalogue. Choisissez un titre distinct."
                );
            }
            $values = [
                $donnees["titre"],
                $donnees["code_meteo"],
                $donnees["situation"],
                $donnees["image"],
                $donnees["id_sentiment"],
                $donnees["actif"]
            ];
            if ($id) {
                $values[] = $id;
                $requete = $this->db->prepare(
                    "UPDATE meteo_scenario SET titre=?,code_meteo=?,situation=?,image=?,id_sentiment=?,actif=? WHERE id_scenario=?"
                );
                $requete->execute($values);
                $this->db->commit();
                return $id;
            }
            $values[] = $owner;
            $requete = $this->db->prepare(
                "INSERT INTO meteo_scenario(titre,code_meteo,situation,image,id_sentiment,actif,owner_id) VALUES(?,?,?,?,?,?,?)"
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
    private function lockCommon(): void
    {
        $this->db
            ->query(
                "SELECT id_scenario 
                FROM meteo_scenario 
                WHERE owner_id IS NULL 
                ORDER BY id_scenario FOR UPDATE"
            )
            ->fetchAll();
    }
    private function protectLastChoice(array $old): void
    {
        if (
            $old["owner_id"] !== null ||
            !$old["actif"] ||
            !$old["sentiment_actif"]
        ) {
            return;
        }
        $requete = $this->db->prepare(
            "SELECT COUNT(*) 
                FROM meteo_scenario m JOIN sentiment s ON s.id_sentiment=m.id_sentiment 
                WHERE m.owner_id IS NULL AND m.actif=1 AND s.actif=1 AND m.id_scenario<>?"
        );
        $requete->execute([$old["id_scenario"]]);
        if (!$requete->fetchColumn()) {
            throw new DomainException(
                "Gardez au moins une image commune disponible : activez une autre carte avant de retirer celle-ci."
            );
        }
    }
    public function supprimer(int $id): void
    {
        $this->db->beginTransaction();
        try {
            $this->lockCommon();
            $old = $this->chercher($id);
            if ($old) {
                $this->protectLastChoice($old);
            }
            $requete = $this->db->prepare(
                "DELETE FROM meteo_scenario WHERE id_scenario=?"
            );
            $requete->execute([$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
}
