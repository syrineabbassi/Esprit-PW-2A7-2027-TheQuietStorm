<?php
require_once __DIR__.'/../config.php';

/** Publication modérée : la copie commune ne modifie ni la carte privée ni son historique. */
final class PropositionC
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? config::getConnexion();
    }

    public function lister(?int $idUtilisateur = null): array
    {
        $sql = 'SELECT p.*,m.titre,m.image,m.situation,m.actif AS carte_active,s.nom AS sentiment_nom,
            u.prenom,u.nom AS auteur_nom
            FROM meteo_proposition p LEFT JOIN meteo_scenario m ON m.id_scenario=p.id_scenario
            LEFT JOIN sentiment s ON s.id_sentiment=m.id_sentiment JOIN user u ON u.id_user=p.id_user';
        $requete = $this->db->prepare($sql.($idUtilisateur !== null?' WHERE p.id_user=?':'').' ORDER BY p.cree_le DESC,p.id_proposition DESC');
        $requete->execute($idUtilisateur !== null?[$idUtilisateur]:[]);
        return $requete->fetchAll();
    }

    public function proposer(int $idCarte, int $idUtilisateur): void
    {
        $this->db->beginTransaction();
        try {
            $requete=$this->db->prepare('SELECT m.*,s.actif AS sentiment_actif FROM meteo_scenario m
                JOIN sentiment s ON s.id_sentiment=m.id_sentiment WHERE m.id_scenario=? FOR UPDATE');
            $requete->execute([$idCarte]);$carte=$requete->fetch();
            if (!$carte || (int)$carte['owner_id']!==$idUtilisateur) throw new DomainException('Vous pouvez proposer uniquement vos cartes personnelles.');
            if (!$carte['actif'] || !$carte['sentiment_actif']) throw new DomainException('Activez la carte et son sentiment avant de proposer leur publication.');
            $requete=$this->db->prepare('SELECT statut FROM meteo_proposition WHERE id_scenario=? FOR UPDATE');
            $requete->execute([$idCarte]);$statut=$requete->fetchColumn();
            if (in_array($statut,['en_attente','acceptee'],true)) throw new DomainException('Cette carte est déjà en attente ou a déjà été publiée.');
            $requete=$this->db->prepare("INSERT INTO meteo_proposition(id_scenario,id_user) VALUES(?,?)
                ON DUPLICATE KEY UPDATE statut='en_attente',motif='',traite_le=NULL,cree_le=CURRENT_TIMESTAMP");
            $requete->execute([$idCarte,$idUtilisateur]);$this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            throw $e;
        }
    }

    public function annuler(int $id, int $idUtilisateur): void
    {
        $requete=$this->db->prepare("UPDATE meteo_proposition SET statut='annulee',traite_le=CURRENT_TIMESTAMP
            WHERE id_proposition=? AND id_user=? AND statut='en_attente'");
        $requete->execute([$id,$idUtilisateur]);
        if (!$requete->rowCount()) throw new DomainException('Cette demande ne peut pas être annulée.');
    }

    public function traiter(int $id, string $decision, int $idSentiment, string $motif, int $idAdmin): void
    {
        $admin=$this->db->prepare("SELECT id_user FROM user WHERE id_user=? AND role='admin'");
        $admin->execute([$idAdmin]);
        if (!$admin->fetchColumn()) throw new DomainException('La publication est réservée à l’administration.');
        $motif=trim($motif);
        if (!in_array($decision,['acceptee','refusee'],true)) throw new DomainException('Décision invalide.');
        if (mb_strlen($motif)>500 || ($decision==='refusee' && mb_strlen($motif)<10)) throw new DomainException('Pour un refus, expliquez le motif en 10 à 500 caractères.');
        $copieImage=null;
        $this->db->beginTransaction();
        try {
            // Même ordre de verrouillage que le CRUD du catalogue commun.
            $this->db->query('SELECT id_scenario FROM meteo_scenario WHERE owner_id IS NULL ORDER BY id_scenario FOR UPDATE')->fetchAll();
            $requete=$this->db->prepare('SELECT * FROM meteo_proposition WHERE id_proposition=? FOR UPDATE');
            $requete->execute([$id]);$proposition=$requete->fetch();
            if (!$proposition || $proposition['statut']!=='en_attente') throw new DomainException('Cette proposition a déjà été traitée ou annulée.');
            $idCommune=null;
            if ($decision==='acceptee') {
                $requete=$this->db->prepare('SELECT * FROM sentiment WHERE id_sentiment=? FOR UPDATE');
                $requete->execute([$idSentiment]);$sentiment=$requete->fetch();
                if (!$sentiment || !$sentiment['actif'] || $sentiment['owner_id']!==null) throw new DomainException('Choisissez un sentiment actif du catalogue commun.');
                $requete=$this->db->prepare('SELECT m.*,s.actif AS sentiment_actif FROM meteo_scenario m
                    JOIN sentiment s ON s.id_sentiment=m.id_sentiment WHERE m.id_scenario=? FOR UPDATE');
                $requete->execute([$proposition['id_scenario']]);$carte=$requete->fetch();
                if (!$carte || !$carte['actif'] || !$carte['sentiment_actif'] || (int)$carte['owner_id']!==(int)$proposition['id_user']) throw new DomainException('La carte source a été supprimée ou désactivée. Refusez cette proposition avec un motif.');
                $requete=$this->db->prepare('SELECT COUNT(*) FROM meteo_scenario WHERE owner_id IS NULL AND titre=?');
                $requete->execute([$carte['titre']]);
                if ($requete->fetchColumn()) throw new DomainException('Une carte commune porte déjà ce titre. Demandez un titre différent avant publication.');
                $image=$carte['image'];
                if (preg_match('~^assets/uploads/meteo/[a-f0-9]{32}\.(jpg|png|webp)$~',$image,$match)) {
                    $copieImage='assets/uploads/meteo/'.bin2hex(random_bytes(16)).'.'.$match[1];
                    if (!copy(__DIR__.'/../'.$image,__DIR__.'/../'.$copieImage)) throw new DomainException('La copie de la photo a échoué.');
                    $image=$copieImage;
                } elseif (!preg_match('~^assets/img/meteo/(ensoleille|nuageux|pluvieux|orageux|brumeux)\.svg$~',$image)) {
                    throw new DomainException('Image source non reconnue.');
                }
                $requete=$this->db->prepare('INSERT INTO meteo_scenario(titre,code_meteo,situation,image,id_sentiment,actif,owner_id) VALUES(?,?,?,?,?,1,NULL)');
                $requete->execute([$carte['titre'],$carte['code_meteo'],$carte['situation'],$image,$idSentiment]);
                $idCommune=(int)$this->db->lastInsertId();
            }
            $requete=$this->db->prepare('UPDATE meteo_proposition SET statut=?,motif=?,id_carte_commune=?,traite_le=CURRENT_TIMESTAMP WHERE id_proposition=?');
            $requete->execute([$decision,$motif,$idCommune,$id]);$this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            if ($copieImage && is_file(__DIR__.'/../'.$copieImage)) unlink(__DIR__.'/../'.$copieImage);
            throw $e;
        }
    }
}
