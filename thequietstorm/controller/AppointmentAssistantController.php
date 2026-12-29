<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../model/AppointmentRequestParser.php';
require_once __DIR__ . '/../model/RendezVous.php';

class AppointmentAssistantController
{
    private PDO $db;
    private AppointmentRequestParser $parser;

    public function __construct()
    {
        $this->db = config::getConnexion();
        $this->parser = new AppointmentRequestParser();
    }

    private function reply(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        exit;
    }

    public function handle(): never
    {
        requireModuleAccess('rendezvous');
        $user = currentUser();
        if (($user['role'] ?? '') !== 'utilisateur') $this->reply(['ok' => false, 'message' => 'Cet assistant est réservé aux patients.'], 403);
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->reply(['ok' => false, 'message' => 'Méthode non autorisée.'], 405);
        $body = json_decode(file_get_contents('php://input'), true) ?: [];
        if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], (string)($body['csrf'] ?? ''))) {
            $this->reply(['ok' => false, 'message' => 'Session expirée. Actualisez la page puis réessayez.'], 403);
        }

        try {
            if (($body['action'] ?? '') === 'confirm') {
                $this->confirmBooking((int)$user['id'], (string)($body['token'] ?? ''));
            }
            if (($body['action'] ?? '') !== 'message') $this->reply(['ok' => false, 'message' => 'Action invalide.'], 400);
            $message = trim((string)($body['message'] ?? ''));
            if ($message === '' || mb_strlen($message) > 1200) $this->reply(['ok' => false, 'message' => 'Écrivez une demande de 1 à 1200 caractères.'], 422);

            $criteria = $this->parser->extractAppointmentRequest($message);
            // Conserve les informations déjà données pendant les questions de précision.
            $previous = $_SESSION['smart_rdv_criteria'] ?? [];
            foreach (['specialite', 'date', 'heure', 'motif'] as $field) {
                if (($criteria[$field] ?? null) === null || ($criteria[$field] ?? '') === '') {
                    $criteria[$field] = $previous[$field] ?? ($criteria[$field] ?? null);
                }
            }
            $specialty = $criteria['specialite'] ?? null;
            $date = $criteria['date'] ?? null;
            $time = $criteria['heure'] ?? null;
            $motif = trim((string)($criteria['motif'] ?? ''));

            if (!$specialty || !$date || $motif === '') {
                $_SESSION['smart_rdv_criteria'] = [
                    'specialite' => $specialty,
                    'date' => $date,
                    'heure' => $time,
                    'motif' => $motif
                ];
                $missing = [];
                if (!$specialty) $missing[] = 'la spécialité (Psychiatre, Psychologue ou Addictologue)';
                if (!$date) $missing[] = 'la date souhaitée';
                if ($motif === '') $missing[] = 'le motif du rendez-vous';
                $this->reply(['ok' => true, 'message' => 'Pouvez-vous préciser ' . implode(', ', $missing) . ' ?']);
            }
            unset($_SESSION['smart_rdv_criteria']);
            if (!in_array($specialty, ['Psychiatre', 'Psychologue', 'Addictologue'], true)) {
                $this->reply(['ok' => true, 'message' => 'Je peux rechercher un Psychiatre, un Psychologue ou un Addictologue. Quelle spécialité souhaitez-vous ?']);
            }
            $dateObj = DateTime::createFromFormat('!Y-m-d', (string)$date);
            if (!$dateObj || $dateObj->format('Y-m-d') !== $date || $dateObj < new DateTime('today')) {
                $this->reply(['ok' => true, 'message' => 'La date indiquée n’est pas valide ou est déjà passée. Quelle date future préférez-vous ?']);
            }
            if ($time !== null && !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', (string)$time)) $time = null;
            if ($time === null) $time = '09:00';
            $requestedDateTime = DateTime::createFromFormat('!Y-m-d H:i', $date . ' ' . $time);
            if (!$requestedDateTime || $requestedDateTime <= new DateTime()) {
                $_SESSION['smart_rdv_criteria'] = ['specialite' => $specialty, 'date' => $date, 'heure' => null, 'motif' => $motif];
                $this->reply(['ok' => true, 'message' => 'Cette heure est déjà passée. Indiquez une autre heure, par exemple 10h30.']);
            }

            $doctors = $this->db->prepare("SELECT u.id_user,u.nom,u.prenom,u.specialite FROM user u WHERE u.role='medecin' AND u.statut='actif' AND LOWER(TRIM(u.specialite))=LOWER(TRIM(?)) ORDER BY u.nom,u.prenom");
            $doctors->execute([$specialty]);
            $available = [];
            foreach ($doctors->fetchAll() as $doctor) {
                $check = $this->db->prepare("SELECT COUNT(*) FROM rendez_vous WHERE id_medecin=? AND date_heure=? AND statut IN ('en_attente','confirme','reporte')");
                $check->execute([(int)$doctor['id_user'], $date . ' ' . $time . ':00']);
                if ((int)$check->fetchColumn() === 0) $available[] = $doctor;
            }
            if (!$available) {
                $this->reply(['ok' => true, 'message' => 'Je n’ai trouvé aucun médecin libre à cette heure. Essayez un autre horaire ou une autre date.']);
            }

            $doctor = $available[0];
            $dateTime = $date . ' ' . $time . ':00';
            $token = bin2hex(random_bytes(24));
            $_SESSION['smart_rdv_pending'] = [
                'token' => $token, 'patient' => (int)$user['id'], 'doctor' => (int)$doctor['id_user'],
                'specialite' => $specialty, 'motif' => $motif, 'date_heure' => $dateTime,
                'expires' => time() + 600
            ];
            $prettyDate = $dateObj->format('d/m/Y');
            $this->reply([
                'ok' => true,
                'message' => 'J’ai trouvé un créneau disponible dans la base du site. Voici la proposition :',
                'proposal' => [
                    'token' => $token,
                    'doctor' => 'Dr ' . $doctor['prenom'] . ' ' . $doctor['nom'],
                    'specialite' => $specialty,
                    'date' => $prettyDate,
                    'time' => $time,
                    'motif' => $motif
                ]
            ]);
        } catch (Throwable $e) {
            error_log('Smart Rendezvous: ' . $e->getMessage());
            $this->reply(['ok' => false, 'message' => 'Je rencontre un problème technique pendant la recherche. Réessayez dans un instant.'], 500);
        }
    }

    private function confirmBooking(int $patientId, string $token): never
    {
        $pending = $_SESSION['smart_rdv_pending'] ?? null;
        if (!$pending || !hash_equals((string)$pending['token'], $token) || (int)$pending['patient'] !== $patientId || (int)$pending['expires'] < time()) {
            unset($_SESSION['smart_rdv_pending']);
            $this->reply(['ok' => false, 'message' => 'La proposition a expiré. Envoyez à nouveau votre demande.'], 410);
        }

        $this->db->beginTransaction();
        try {
            $lock = $this->db->prepare("SELECT id_user FROM user WHERE id_user=? AND role='medecin' AND statut='actif' AND LOWER(TRIM(specialite))=LOWER(TRIM(?)) FOR UPDATE");
            $lock->execute([$pending['doctor'], $pending['specialite']]);
            if (!$lock->fetch()) throw new RuntimeException('Ce médecin n’est plus disponible.');
            $check = $this->db->prepare("SELECT COUNT(*) FROM rendez_vous WHERE id_medecin=? AND date_heure=? AND statut IN ('en_attente','confirme','reporte')");
            $check->execute([$pending['doctor'], $pending['date_heure']]);
            if ((int)$check->fetchColumn() > 0) throw new RuntimeException('Ce créneau vient d’être réservé. Demandez une autre date.');

            $insert = $this->db->prepare("INSERT INTO rendez_vous (id_patient,id_medecin,specialite,motif,date_heure,statut) VALUES (?,?,?,?,?,'en_attente')");
            $insert->execute([$patientId, $pending['doctor'], $pending['specialite'], $pending['motif'], $pending['date_heure']]);
            $id = (int)$this->db->lastInsertId();
            $this->db->commit();
            unset($_SESSION['smart_rdv_pending']);
            $this->reply(['ok' => true, 'booked' => true, 'message' => 'Votre demande de rendez-vous n°' . $id . ' a été enregistrée. Elle est en attente de confirmation du médecin.']);
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) $this->db->rollBack();
            unset($_SESSION['smart_rdv_pending']);
            $this->reply(['ok' => false, 'message' => $e->getMessage()], 409);
        }
    }
}

$controller = new AppointmentAssistantController();
$controller->handle();
