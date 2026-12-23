<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/RendezVous.php';
require_once __DIR__ . '/../model/User.php';
require_once __DIR__ . '/UserController.php';

/**
 * Contrôleur du module Rendez-vous — responsable : Molka.
 * Front : requireModuleAccess('rendezvous')  |  Back : requireAdmin()  |  checkCsrf() sur tous les POST.
 * Toutes les requêtes SQL du module sont ici.
 */
class RendezVousController
{
    private UserController $users;

    public function __construct()
    {
        $this->users = new UserController();
    }

    private function postString(array $post, string $key): string
    {
        return trim((string)($post[$key] ?? ''));
    }

    private function validDate(string $value): bool
    {
        $d = DateTime::createFromFormat('Y-m-d\TH:i', $value);
        return $d && $d->format('Y-m-d\TH:i') === $value && $d > new DateTime();
    }

    private function datetimeSql(string $value): string
    {
        return str_replace('T', ' ', $value) . ':00';
    }

    private function go(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    // =================================================================
    //  FRONT : patient et médecin
    // =================================================================
    public function handleFront(array $post): void
    {
        requireModuleAccess('rendezvous');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        checkCsrf();

        $user = currentUser();
        $role = $user['role'];
        try {
            if ($role === 'utilisateur' && $this->postString($post, 'action') === 'demander') {
                $specialite = $this->postString($post, 'specialite');
                $doctorId = (int)($post['id_medecin'] ?? 0);
                $nom = $this->postString($post, 'nom');
                $prenom = $this->postString($post, 'prenom');
                $email = strtolower($this->postString($post, 'email'));
                $telephone = $this->postString($post, 'telephone');
                $motif = $this->postString($post, 'motif');
                $date = $this->postString($post, 'date_heure');
                $ouiNon = ['oui', 'non'];
                $already = $this->postString($post, 'deja_consulte');
                $medicines = $this->postString($post, 'prend_medicaments');
                $stressRaw = $this->postString($post, 'niveau_stress');
                $stress = $stressRaw === '' ? null : filter_var($stressRaw, FILTER_VALIDATE_INT);

                $errors = [];
                if (!preg_match("/^[\p{L} \-']{2,50}$/u", $nom)) $errors[] = 'Le nom doit contenir entre 2 et 50 lettres.';
                if (!preg_match("/^[\p{L} \-']{2,50}$/u", $prenom)) $errors[] = 'Le prénom doit contenir entre 2 et 50 lettres.';
                if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) $errors[] = 'Adresse e-mail invalide.';
                elseif ($this->users->emailExists($email, (int)$user['id'])) $errors[] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
                if ($telephone !== '' && !preg_match('/^[0-9+ ]{8,15}$/', $telephone)) $errors[] = 'Le téléphone doit contenir entre 8 et 15 chiffres, espaces ou +.';
                if (!in_array($specialite, ['Psychiatre', 'Psychologue', 'Addictologue'], true)) $errors[] = 'Choisissez une spécialité valide.';
                elseif ($doctorId <= 0 || !$this->doctorMatchesSpecialty($doctorId, $specialite)) $errors[] = 'Choisissez un médecin actif correspondant à la spécialité sélectionnée.';
                if (mb_strlen($motif) < 5 || mb_strlen($motif) > 1000) $errors[] = 'Le motif doit contenir entre 5 et 1000 caractères.';
                if (!$this->validDate($date)) $errors[] = 'Choisissez une date future valide.';
                if ($already !== '' && !in_array($already, $ouiNon, true)) $errors[] = 'Réponse invalide sur les consultations précédentes.';
                if ($medicines !== '' && !in_array($medicines, $ouiNon, true)) $errors[] = 'Réponse invalide sur les médicaments.';
                if ($stressRaw !== '' && ($stress === false || $stress < 1 || $stress > 10)) $errors[] = 'Le niveau de stress doit être compris entre 1 et 10.';

                if ($errors) {
                    flashErrors($errors);
                } else {
                    // Verrouille le médecin pendant la réservation pour éviter deux réservations le même jour.
                    $db = config::getConnexion();
                    $db->beginTransaction();

                    try {
                        $lock = $db->prepare("SELECT id_user FROM user WHERE id_user=? AND role='medecin' AND statut='actif' AND LOWER(TRIM(specialite))=LOWER(TRIM(?)) FOR UPDATE");
                        $lock->execute([$doctorId, $specialite]);

                        if (!$lock->fetch()) {
                            throw new RuntimeException('Ce médecin n’est plus disponible.');
                        }

                        if (!$this->isSlotAvailable($doctorId, $this->datetimeSql($date))) {
                            throw new RuntimeException('Cette date est déjà réservée pour ce médecin. Choisissez une autre date.');
                        }

                        $this->users->updateAppointmentContact((int)$user['id'], $nom, $prenom, $email, $telephone);
                        $this->add(new RendezVous(
                            null,
                            (int)$user['id'],
                            $doctorId,
                            $specialite,
                            $motif,
                            $this->datetimeSql($date),
                            $already !== '' ? $already : null,
                            $medicines !== '' ? $medicines : null,
                            $stress === false ? null : $stress,
                            'en_attente'
                        ));

                        $db->commit();
                        flash('success', 'Votre demande de rendez-vous a bien été envoyée. Elle est en attente de confirmation.');
                    } catch (Throwable $e) {
                        if ($db->inTransaction()) $db->rollBack();
                        throw $e;
                    }
                }
            } elseif ($role === 'medecin') {
                $id = (int)($post['id_rdv'] ?? 0);
                $rdv = $this->find($id);
                $doctorId = (int)$user['id'];
                if (!$rdv || (int)$rdv['id_medecin'] !== $doctorId) throw new RuntimeException('Ce rendez-vous ne vous appartient pas.');

                $action = $this->postString($post, 'action');
                if ($action === 'confirmer' && $rdv['statut'] === 'en_attente') {
                    $this->setStatus($id, 'confirme', $doctorId);
                    flash('success', 'Rendez-vous confirmé.');
                } elseif ($action === 'refuser' && $rdv['statut'] === 'en_attente') {
                    $this->setStatus($id, 'refuse', $doctorId);
                    flash('success', 'Demande refusée.');
                } elseif ($action === 'reporter' && in_array($rdv['statut'], ['en_attente', 'confirme'], true)) {
                    $date = $this->postString($post, 'nouvelle_date');
                    if (!$this->validDate($date)) throw new RuntimeException('Choisissez une nouvelle date future valide.');
                    if (!$this->isSlotAvailable($doctorId, $this->datetimeSql($date), $id)) throw new RuntimeException('Ce créneau est déjà occupé.');
                    $this->reschedule($id, $this->datetimeSql($date), $doctorId);
                    flash('success', 'Rendez-vous reporté.');
                } elseif ($action === 'compte_rendu') {
                    $presence = $this->postString($post, 'presence');
                    $urgence = $this->postString($post, 'urgence');
                    $diagnostic = $this->postString($post, 'diagnostic');
                    $traitement = $this->postString($post, 'traitement');
                    $next = $this->postString($post, 'prochain_rdv');
                    $errors = [];
                    if (!in_array($presence, ['present', 'absent', 'annule'], true)) $errors[] = 'Statut de présence invalide.';
                    if (!in_array($urgence, ['stable', 'surveiller', 'urgent'], true)) $errors[] = 'Niveau d\'urgence invalide.';
                    if (mb_strlen($diagnostic) < 5 || mb_strlen($diagnostic) > 5000) $errors[] = 'Le diagnostic doit contenir entre 5 et 5000 caractères.';
                    if (mb_strlen($traitement) > 5000) $errors[] = 'Le traitement ne peut pas dépasser 5000 caractères.';
                    if ($next !== '' && !$this->validDate($next)) $errors[] = 'La date du prochain rendez-vous doit être future.';
                    if ($errors) {
                        flashErrors($errors);
                    } else {
                        $this->saveConsultation($id, $doctorId, [
                            'presence' => $presence,
                            'urgence' => $urgence,
                            'diagnostic' => $diagnostic,
                            'traitement' => $traitement,
                            'prochain_rdv' => $next ? $this->datetimeSql($next) : null,
                        ]);
                        flash('success', 'Compte-rendu enregistré.');
                    }
                } else {
                    throw new RuntimeException('Action non autorisée.');
                }
            } else {
                throw new RuntimeException('Action non autorisée.');
            }
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Une erreur est survenue. Vérifiez la base de données.' : $e->getMessage());
        }
        $this->go($_SERVER['REQUEST_URI']);
    }

    // =================================================================
    //  BACK : administration
    // =================================================================
    public function handleAdmin(array $post): void
    {
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        checkCsrf();

        try {
            $id = (int)($post['id_rdv'] ?? 0);
            $action = $this->postString($post, 'action');
            if ($action === 'affecter') {
                $doctor = (int)($post['id_medecin'] ?? 0);
                $rdv = $this->find($id);
                if (!$rdv || !$doctor) throw new RuntimeException('Rendez-vous ou médecin invalide.');
                if (strtotime($rdv['date_heure']) <= time()) throw new RuntimeException('Impossible d\'affecter un rendez-vous dont la date est passée.');
                if (!$this->isSlotAvailable($doctor, $rdv['date_heure'], $id)) throw new RuntimeException('Ce médecin a déjà un rendez-vous à cette date et à cette heure.');
                if (!$this->assignDoctor($id, $doctor)) throw new RuntimeException('Affectation impossible. Vérifiez le médecin sélectionné.');
                flash('success', 'Médecin affecté au rendez-vous.');
            } elseif ($action === 'annuler') {
                if (!$this->setStatus($id, 'annule')) throw new RuntimeException('Rendez-vous introuvable.');
                flash('success', 'Rendez-vous annulé.');
            } else {
                throw new RuntimeException('Action non autorisée.');
            }
        } catch (Throwable $e) {
            flash('error', $e instanceof PDOException ? 'Une erreur est survenue lors de la mise à jour.' : $e->getMessage());
        }
        $this->go($_SERVER['REQUEST_URI']);
    }

    // =================================================================
    //  REQUÊTES SQL
    // =================================================================
    public function medecins(string $specialite = ''): array
    {
        $sql = "SELECT id_user, nom, prenom, specialite FROM user WHERE role='medecin' AND statut='actif'";
        $params = [];
        if ($specialite !== '') { $sql .= ' AND LOWER(specialite) = LOWER(?)'; $params[] = $specialite; }
        $sql .= ' ORDER BY nom, prenom';
        $st = config::getConnexion()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    // Dates déjà réservées : elles ne sont plus proposées au patient.
    public function bookedDatesByDoctors(): array
    {
        $sql = "SELECT id_medecin, DATE(date_heure) AS date_rdv
                FROM rendez_vous
                WHERE id_medecin IS NOT NULL
                AND statut IN ('en_attente','confirme','reporte')
                AND date_heure >= CURDATE()
                GROUP BY id_medecin, DATE(date_heure)";

        $rows = config::getConnexion()->query($sql)->fetchAll();
        $dates = [];

        foreach ($rows as $row) {
            $dates[$row['id_medecin']][] = $row['date_rdv'];
        }

        return $dates;
    }

    /** Vérifie qu'un médecin est actif et correspond à la spécialité demandée. */
    public function doctorMatchesSpecialty(int $doctorId, string $specialite): bool
    {
        $st = config::getConnexion()->prepare(
            "SELECT COUNT(*) FROM user WHERE id_user=? AND role='medecin' AND statut='actif' AND LOWER(TRIM(specialite))=LOWER(TRIM(?))"
        );
        $st->execute([$doctorId, $specialite]);
        return (int)$st->fetchColumn() === 1;
    }

    public function patientAppointments(int $patientId): array
    {
        $st = config::getConnexion()->prepare("SELECT r.*, m.nom medecin_nom, m.prenom medecin_prenom,
            c.id_consultation, c.presence, c.diagnostic, c.traitement, c.prochain_rdv, c.urgence
            FROM rendez_vous r LEFT JOIN user m ON m.id_user=r.id_medecin
            LEFT JOIN consultation c ON c.id_rdv=r.id_rdv WHERE r.id_patient=? ORDER BY r.date_heure DESC");
        $st->execute([$patientId]);
        return $st->fetchAll();
    }

    public function doctorAppointments(int $doctorId, string $status = ''): array
    {
        $sql = "SELECT r.*, p.nom patient_nom, p.prenom patient_prenom, p.email patient_email,
            p.telephone patient_telephone, p.date_naissance, c.id_consultation, c.presence, c.diagnostic,
            c.traitement, c.prochain_rdv, c.urgence
            FROM rendez_vous r JOIN user p ON p.id_user=r.id_patient
            LEFT JOIN consultation c ON c.id_rdv=r.id_rdv WHERE r.id_medecin=?";
        $params = [$doctorId];
        if ($status !== '') { $sql .= ' AND r.statut=?'; $params[] = $status; }
        // Les demandes créées le plus récemment apparaissent en premier.
        $sql .= ' ORDER BY r.date_creation DESC, r.id_rdv DESC';
        $st = config::getConnexion()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function adminAppointments(string $doctor = '', string $specialite = '', string $status = ''): array
    {
        $sql = "SELECT r.*, p.nom patient_nom, p.prenom patient_prenom, m.nom medecin_nom, m.prenom medecin_prenom,
            c.id_consultation FROM rendez_vous r JOIN user p ON p.id_user=r.id_patient
            LEFT JOIN user m ON m.id_user=r.id_medecin LEFT JOIN consultation c ON c.id_rdv=r.id_rdv WHERE 1=1";
        $params = [];
        if ($doctor !== '' && ctype_digit($doctor)) { $sql .= ' AND r.id_medecin=?'; $params[] = (int)$doctor; }
        if ($specialite !== '') { $sql .= ' AND LOWER(r.specialite)=LOWER(?)'; $params[] = $specialite; }
        if ($status !== '') { $sql .= ' AND r.statut=?'; $params[] = $status; }
        $sql .= ' ORDER BY r.date_heure DESC';
        $st = config::getConnexion()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    public function isSlotAvailable(int $doctorId, string $dateTime, int $exceptId = 0): bool
    {
        $st = config::getConnexion()->prepare("SELECT COUNT(*) FROM rendez_vous WHERE id_medecin=? AND DATE(date_heure)=DATE(?)
            AND statut IN ('en_attente','confirme','reporte') AND id_rdv<>?");
        $st->execute([$doctorId, $dateTime, $exceptId]);
        return (int)$st->fetchColumn() === 0;
    }

    public function add(RendezVous $r): int
    {
        $db = config::getConnexion();
        $st = $db->prepare("INSERT INTO rendez_vous
            (id_patient,id_medecin,specialite,motif,date_heure,deja_consulte,prend_medicaments,niveau_stress,statut)
            VALUES (?,?,?,?,?,?,?,?,?)");
        $st->execute([
            $r->getIdPatient(),
            $r->getIdMedecin(),
            $r->getSpecialite(),
            $r->getMotif(),
            $r->getDateHeure(),
            $r->getDejaConsulte(),
            $r->getPrendMedicaments(),
            $r->getNiveauStress(),
            $r->getStatut(),
        ]);
        return (int)$db->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $st = config::getConnexion()->prepare('SELECT * FROM rendez_vous WHERE id_rdv=?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function setStatus(int $id, string $status, ?int $doctorId = null): bool
    {
        $sql = 'UPDATE rendez_vous SET statut=? WHERE id_rdv=?';
        $params = [$status, $id];
        if ($doctorId !== null) { $sql .= ' AND id_medecin=?'; $params[] = $doctorId; }
        $st = config::getConnexion()->prepare($sql);
        $st->execute($params);
        return $st->rowCount() > 0;
    }

    public function reschedule(int $id, string $dateTime, ?int $doctorId = null): bool
    {
        $sql = "UPDATE rendez_vous SET date_heure=?, statut='reporte' WHERE id_rdv=?";
        $params = [$dateTime, $id];
        if ($doctorId !== null) { $sql .= ' AND id_medecin=?'; $params[] = $doctorId; }
        $st = config::getConnexion()->prepare($sql);
        $st->execute($params);
        return $st->rowCount() > 0;
    }

    public function saveConsultation(int $rdvId, int $doctorId, array $d): void
    {
        $rdv = $this->find($rdvId);
        if (!$rdv || (int)$rdv['id_medecin'] !== $doctorId || !in_array($rdv['statut'], ['confirme', 'reporte'], true)) {
            throw new RuntimeException('Ce rendez-vous ne vous est pas attribué ou n\'est pas confirmé.');
        }
        $sql = "INSERT INTO consultation (id_rdv,presence,diagnostic,traitement,prochain_rdv,urgence)
            VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE presence=VALUES(presence), diagnostic=VALUES(diagnostic),
            traitement=VALUES(traitement), prochain_rdv=VALUES(prochain_rdv), urgence=VALUES(urgence)";
        config::getConnexion()->prepare($sql)->execute([
            $rdvId,
            $d['presence'],
            $d['diagnostic'],
            $d['traitement'],
            $d['prochain_rdv'] ?: null,
            $d['urgence'],
        ]);
        if ($d['presence'] === 'annule') $this->setStatus($rdvId, 'annule', $doctorId);
    }

    public function assignDoctor(int $rdvId, int $doctorId): bool
    {
        $db = config::getConnexion();
        $st = $db->prepare("UPDATE rendez_vous r JOIN user m ON m.id_user=? AND m.role='medecin' AND m.statut='actif' AND LOWER(m.specialite)=LOWER(r.specialite)
            SET r.id_medecin=?, r.statut='en_attente' WHERE r.id_rdv=?");
        $st->execute([$doctorId, $doctorId, $rdvId]);
        if ($st->rowCount() > 0) return true;
        $check = $db->prepare("SELECT COUNT(*) FROM rendez_vous r JOIN user m ON m.id_user=r.id_medecin WHERE r.id_rdv=? AND r.id_medecin=? AND m.role='medecin' AND m.statut='actif' AND LOWER(m.specialite)=LOWER(r.specialite)");
        $check->execute([$rdvId, $doctorId]);
        return (int)$check->fetchColumn() > 0;
    }

    public function doctorStats(int $doctorId): array
    {
        $st = config::getConnexion()->prepare("SELECT
            COUNT(CASE WHEN c.presence='present' THEN 1 END) total,
            SUM(r.statut='confirme') confirmes,
            SUM(r.statut='annule') annules,
            SUM(r.statut='en_attente') en_attente,
            COUNT(CASE WHEN c.presence='present'
                AND YEAR(r.date_heure)=YEAR(CURDATE())
                AND MONTH(r.date_heure)=MONTH(CURDATE()) THEN 1 END) ce_mois
            FROM rendez_vous r
            LEFT JOIN consultation c ON c.id_rdv=r.id_rdv
            WHERE r.id_medecin=?");
        $st->execute([$doctorId]);
        return $st->fetch() ?: [];
    }

    public function globalStats(): array
    {
        $db = config::getConnexion();
        $totals = $db->query("SELECT COUNT(*) total, SUM(statut='en_attente') en_attente,
            SUM(statut='confirme') confirmes, SUM(statut='annule') annules,
            SUM(statut='refuse') refuses, SUM(statut='reporte') reportes FROM rendez_vous")->fetch();
        $byDoctor = $db->query("SELECT u.id_user,u.nom,u.prenom,u.specialite,COUNT(r.id_rdv) total,
            SUM(r.statut='confirme') confirmes FROM user u LEFT JOIN rendez_vous r ON r.id_medecin=u.id_user
            WHERE u.role='medecin' GROUP BY u.id_user ORDER BY u.nom,u.prenom")->fetchAll();
        $bySpecialty = $db->query("SELECT specialite,COUNT(*) total FROM rendez_vous GROUP BY specialite ORDER BY total DESC")->fetchAll();
        return ['totals' => $totals, 'doctors' => $byDoctor, 'specialties' => $bySpecialty];
    }
}
