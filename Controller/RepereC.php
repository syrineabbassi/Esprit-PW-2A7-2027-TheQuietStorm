<?php
require_once __DIR__.'/../config.php';
require_once __DIR__.'/SentimentC.php';
require_once __DIR__.'/MeteoC.php';
require_once __DIR__.'/JournalC.php';

/** Bilan explicable : comptage du journal, seuil administratif et diversité des images. */
final class RepereC
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? config::getConnexion();
    }

    public function regles(): array
    {
        return $this->db->query('SELECT s.id_sentiment,s.nom,s.owner_id,s.actif AS sentiment_actif,
            r.seuil,r.message,r.actif AS regle_active
            FROM sentiment s LEFT JOIN sentiment_regle r ON r.id_sentiment=s.id_sentiment
            ORDER BY s.owner_id,s.nom')->fetchAll();
    }

    public function enregistrer(int $id, int $seuil, string $message, bool $actif): void
    {
        $message = trim($message);
        if ($seuil < 2 || $seuil > 7) throw new DomainException('Le seuil doit être compris entre 2 et 7 choix sur sept jours.');
        if (mb_strlen($message) < 10 || mb_strlen($message) > 500) throw new DomainException('Le message doit contenir entre 10 et 500 caractères.');
        if (!(new SentimentC($this->db))->chercher($id)) throw new DomainException('Sentiment introuvable.');
        $requete = $this->db->prepare('INSERT INTO sentiment_regle(id_sentiment,seuil,message,actif) VALUES(?,?,?,?)
            ON DUPLICATE KEY UPDATE seuil=VALUES(seuil),message=VALUES(message),actif=VALUES(actif)');
        $requete->execute([$id,$seuil,$message,(int)$actif]);
    }

    public function pourUtilisateur(int $idUtilisateur): array
    {
        $points = (new JournalC($this->db))->lister($idUtilisateur);
        $cartes = (new MeteoC($this->db))->listerPourUtilisateur($idUtilisateur, true);
        $aujourdhui = date('Y-m-d');
        $debut = (new DateTimeImmutable('today'))->modify('-6 days')->format('Y-m-d');
        $frequences = [];
        $imagesChoisies = [];
        $pointDuJour = 0;
        $carteDuJour = 0;
        foreach ($points as $point) {
            if ($point['jour'] < $debut || $point['jour'] > $aujourdhui) continue;
            $sentiment = (int)$point['id_sentiment'];
            $image = (int)$point['id_scenario'];
            $frequences[$sentiment] = ($frequences[$sentiment] ?? 0) + 1;
            $imagesChoisies[$image] = ($imagesChoisies[$image] ?? 0) + 1;
            if ($point['jour'] === $aujourdhui) {
                $pointDuJour = (int)$point['id_meteo'];
                $carteDuJour = $image;
            }
        }
        $resultat = [];
        foreach ($this->regles() as $regle) {
            if (!$regle['regle_active'] || !$regle['sentiment_actif']) continue;
            if ($regle['owner_id'] !== null && (int)$regle['owner_id'] !== $idUtilisateur) continue;
            $id = (int)$regle['id_sentiment'];
            $nombre = $frequences[$id] ?? 0;
            if (!$nombre) continue;
            $regle['nombre'] = $nombre;
            $regle['declenche'] = $nombre >= (int)$regle['seuil'];
            $candidates = array_values(array_filter($cartes, fn($carte) =>
                (int)$carte['id_sentiment'] === $id && (int)$carte['id_scenario'] !== $carteDuJour));
            usort($candidates, function($a,$b) use ($imagesChoisies) {
                return (($imagesChoisies[$a['id_scenario']] ?? 0) <=> ($imagesChoisies[$b['id_scenario']] ?? 0))
                    ?: ((int)$a['id_scenario'] <=> (int)$b['id_scenario']);
            });
            $regle['cartes'] = $regle['declenche'] ? array_slice($candidates,0,3) : [];
            $resultat[] = $regle;
        }
        return ['regles'=>$resultat,'debut'=>$debut,'fin'=>$aujourdhui,'pointDuJour'=>$pointDuJour];
    }
}
