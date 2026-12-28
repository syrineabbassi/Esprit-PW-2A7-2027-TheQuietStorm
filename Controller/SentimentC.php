<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../Model/Sentiment.php";
/** Catalogue : noms historiques protégés et remplacement atomique. */
final class SentimentC
{
    private PDO $db;
    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? config::getConnexion();
    }
    public function lister(bool $active = false): array
    {
        return $this->db
            ->query(
                "SELECT s.*,(SELECT COUNT(*) 
                FROM meteo_scenario m 
                WHERE m.id_sentiment=s.id_sentiment) AS cartes,(SELECT COUNT(*) 
                FROM meteo_scenario m 
                WHERE m.id_sentiment=s.id_sentiment AND m.actif=1) AS cartes_actives,(SELECT COUNT(*) 
                FROM meteo j 
                WHERE j.id_sentiment=s.id_sentiment) AS historiques 
                FROM sentiment s" .
                    ($active ? " WHERE s.actif=1" : "") .
                    " ORDER BY s.nom"
            )
            ->fetchAll();
    }
    public function pourUtilisateur(int $userId): array
    {
        $requete = $this->db->prepare(
            "SELECT s.nom,s.description,s.actif,(SELECT COUNT(*) 
                FROM meteo_scenario m 
                WHERE m.id_sentiment=s.id_sentiment AND m.actif=1) AS cartes_actives,(SELECT COUNT(*) 
                FROM meteo j 
                WHERE j.id_sentiment=s.id_sentiment AND j.id_user=?) AS mes_choix 
                FROM sentiment s 
                WHERE s.owner_id IS NULL OR s.owner_id=? 
                ORDER BY s.nom"
        );
        $requete->execute([$userId, $userId]);
        return $requete->fetchAll();
    }
    public function chercher(int $id): ?array
    {
        $requete = $this->db->prepare("SELECT * 
                FROM sentiment 
                WHERE id_sentiment=?");
        $requete->execute([$id]);
        return $requete->fetch() ?: null;
    }
    public function compterUtilisations(int $id): array
    {
        $requete = $this->db->prepare(
            "SELECT (SELECT COUNT(*) 
                FROM meteo_scenario 
                WHERE id_sentiment=?) AS cartes,(SELECT COUNT(*) 
                FROM meteo_scenario 
                WHERE id_sentiment=? AND actif=1) AS cartes_actives,(SELECT COUNT(*) 
                FROM meteo 
                WHERE id_sentiment=?) AS historiques"
        );
        $requete->execute([$id, $id, $id]);
        return $requete->fetch();
    }
    public function listerPourUtilisateur(
        int $idUtilisateur,
        bool $active = false
    ): array {
        return array_values(
            array_filter(
                $this->lister($active),
                fn($s) => $s["owner_id"] === null ||
                    (int) $s["owner_id"] === $idUtilisateur
            )
        );
    }
    public function chercherPersonnel(int $id, int $idUtilisateur): ?array
    {
        $s = $this->chercher($id);
        return $s &&
            $s["owner_id"] !== null &&
            (int) $s["owner_id"] === $idUtilisateur
            ? $s
            : null;
    }
    public function enregistrer(
        int $id,
        Sentiment $sentiment,
        ?int $owner = null
    ): int {
        $donnees = [
            "nom" => $sentiment->getNom(),
            "description" => $sentiment->getDescription(),
            "actif" => $sentiment->getActif()
        ];
        $donnees["nom"] = trim(
            preg_replace("/[\p{Z}\s]+/u", " ", $donnees["nom"])
        );

        $this->db->beginTransaction();
        try {
            $original = $id ? $this->chercher($id) : null;
            $scope = $original ? $original["owner_id"] : $owner;
            if ($scope !== null) {
                $lock = $this->db->prepare(
                    "SELECT id_user 
                FROM user 
                WHERE id_user=? FOR UPDATE"
                );
                $lock->execute([$scope]);
                if (!$lock->fetchColumn()) {
                    throw new DomainException("Compte introuvable.");
                }
                $requete = $this->db->prepare(
                    "SELECT COUNT(*) 
                FROM sentiment 
                WHERE owner_id=? AND actif=1 AND id_sentiment<>?"
                );
                $requete->execute([$scope, $id]);
                if ($donnees["actif"] && $requete->fetchColumn() >= 8) {
                    throw new DomainException(
                        "Vous pouvez garder 8 sentiments personnels actifs au maximum. Désactivez-en un avant d’en activer un nouveau."
                    );
                }
            }
            if (!$id) {
                $requete = $this->db->prepare(
                    "INSERT INTO sentiment(nom,description,actif,owner_id) VALUES(?,?,?,?)"
                );
                $requete->execute([
                    $donnees["nom"],
                    $donnees["description"],
                    $donnees["actif"],
                    $owner
                ]);
                $new = (int) $this->db->lastInsertId();
                $this->db->commit();
                return $new;
            }
            $requete = $this->db->prepare(
                "SELECT * 
                FROM sentiment 
                WHERE id_sentiment=? FOR UPDATE"
            );
            $requete->execute([$id]);
            $old = $requete->fetch();
            if (!$old) {
                throw new DomainException("Sentiment introuvable.");
            }
            $usage = $this->compterUtilisations($id);
            if ($usage["historiques"] > 0 && $donnees["nom"] !== $old["nom"]) {
                throw new DomainException(
                    "Ce nom figure déjà dans un historique : il est conservé. Créez un nouveau sentiment et utilisez Remplacer pour faire évoluer le catalogue."
                );
            }
            if (!$donnees["actif"] && $usage["cartes_actives"] > 0) {
                throw new DomainException(
                    "Ce sentiment porte des cartes visibles. Remplacez-le par un sentiment actif, ou désactivez d’abord ses cartes."
                );
            }
            $requete = $this->db->prepare(
                "UPDATE sentiment SET nom=?,description=?,actif=? WHERE id_sentiment=?"
            );
            $requete->execute([
                $donnees["nom"],
                $donnees["description"],
                $donnees["actif"],
                $id
            ]);
            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
    public function remplacer(int $source, int $target): int
    {
        if ($source === $target || $source < 1 || $target < 1) {
            throw new DomainException(
                "Choisissez un sentiment de remplacement différent."
            );
        }
        $this->db->beginTransaction();
        try {
            $requete = $this->db->prepare(
                "SELECT * 
                FROM sentiment 
                WHERE id_sentiment IN (?,?) 
                ORDER BY id_sentiment FOR UPDATE"
            );
            $requete->execute([$source, $target]);
            $rows = [];
            foreach ($requete->fetchAll() as $row) {
                $rows[(int) $row["id_sentiment"]] = $row;
            }
            if (!isset($rows[$source], $rows[$target])) {
                throw new DomainException("Un des sentiments n’existe plus.");
            }
            if ($rows[$source]["owner_id"] !== $rows[$target]["owner_id"]) {
                throw new DomainException(
                    "Le remplacement doit rester dans le même catalogue : commun ou celui du même utilisateur."
                );
            }
            if (!$rows[$target]["actif"]) {
                throw new DomainException(
                    "Le sentiment de remplacement doit être actif."
                );
            }
            $requete = $this->db->prepare(
                "UPDATE meteo_scenario SET id_sentiment=? WHERE id_sentiment=?"
            );
            $requete->execute([$target, $source]);
            $count = $requete->rowCount();
            $requete = $this->db->prepare(
                "UPDATE sentiment SET actif=0 WHERE id_sentiment=?"
            );
            $requete->execute([$source]);
            // Les anciennes entrées meteo gardent leur id_sentiment.
            $this->db->commit();
            return $count;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }
    public function supprimer(int $id): void
    {
        $requete = $this->db->prepare(
            "DELETE FROM sentiment WHERE id_sentiment=?"
        );
        $requete->execute([$id]);
    }
}
