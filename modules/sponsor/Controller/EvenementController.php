<?php
// CRUD de l'entité Événement (liée à Sponsor).
//   ?space=back  : Back Office (administrateur) : index, add, edit, delete, validate, refuse
//   ?space=front : Front Office (utilisateur)   : index (catalogue), show, mine, add, edit, delete
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Model/Sponsor.php';
require_once __DIR__ . '/../Model/Evenement.php';
require_once __DIR__ . '/../helpers/validation.php';

final class EvenementController extends BaseController
{
    private Evenement $evenements;
    private Sponsor $sponsors;

    public function __construct()
    {
        parent::__construct();
        $this->evenements = new Evenement();
        $this->sponsors = new Sponsor();
    }

    protected function allowedActions(): array
    {
        return $this->space === 'back'
            ? ['index', 'add', 'edit', 'delete', 'validate', 'refuse']
            : ['index', 'show', 'mine', 'add', 'edit', 'delete'];
    }

    private function listUrl(): string
    {
        return url('Controller/EvenementController.php?space=' . $this->space . ($this->space === 'front' ? '&action=mine' : ''));
    }

    /** Charge un événement et vérifie le droit d'y toucher (Front : seulement les siens). */
    private function load(int $id): array
    {
        $evenement = $this->evenements->find($id);
        if (!$evenement) {
            fail(404, 'Événement introuvable.');
        }
        if ($this->space === 'front' && (int) $evenement['id_user'] !== $this->uid) {
            fail(403, 'Cet événement ne vous appartient pas.');
        }
        return $evenement;
    }

    /** READ : catalogue public (Front) ou liste complète avec statistiques (Back). */
    protected function index(): void
    {
        if ($this->space === 'back') {
            renderApp('BackOffice/evenement_liste.php', [
                'title' => 'Événements', 'space' => 'back',
                'rows' => $this->evenements->all(), 'stats' => $this->evenements->stats(),
            ]);
            return;
        }
        renderApp('FrontOffice/catalogue.php', ['title' => 'Événements sponsorisés', 'cards' => $this->evenements->catalogue()]);
    }

    /** READ : mes événements (Front). */
    protected function mine(): void
    {
        renderApp('FrontOffice/evenement_liste.php', [
            'title' => 'Mes événements', 'space' => 'front', 'rows' => $this->evenements->all($this->uid),
        ]);
    }

    /** READ : détail d'un événement avec son sponsor (jointure). */
    protected function show(): void
    {
        $evenement = $this->evenements->find($this->id);
        $visible = $evenement && (($evenement['statut'] === 'valide' && (int) $evenement['sponsor_actif'] === 1 && $evenement['date_evenement'] >= date('Y-m-d H:i:s')) || (int) $evenement['id_user'] === $this->uid);
        if (!$visible) {
            fail(404, 'Événement introuvable.');
        }
        renderApp('FrontOffice/detail.php', ['title' => $evenement['titre'], 'e' => $evenement]);
    }

    /** CREATE. */
    protected function add(): void
    {
        $this->form([
            'titre' => '', 'type_evenement' => 'atelier', 'description' => '', 'date_evenement' => '',
            'lieu' => '', 'places' => 20, 'budget' => 0, 'statut' => 'en_attente',
            'id_sponsor' => (int) ($_GET['sponsor'] ?? 0),
        ]);
    }

    /** UPDATE. */
    protected function edit(): void
    {
        $data = $this->load($this->id);
        $data['date_evenement'] = toInputDate($data['date_evenement']);
        $this->form($data);
    }

    /** DELETE. */
    protected function delete(): void
    {
        postOnly();
        $evenement = $this->load(postId());
        $this->evenements->delete((int) $evenement['id_evenement']);
        flash('success', 'Événement supprimé.');
        moduleRedirect($this->listUrl());
    }

    /** Règle métier (Back Office) : l'administrateur valide un événement proposé. */
    protected function validate(): void
    {
        $this->changeStatut('valide', 'Événement validé : il apparaît dans le catalogue.');
    }

    /** Règle métier (Back Office) : l'administrateur refuse un événement proposé. */
    protected function refuse(): void
    {
        $this->changeStatut('refuse', 'Événement refusé.');
    }

    private function changeStatut(string $statut, string $message): void
    {
        postOnly();
        $evenement = $this->load(postId());
        $this->evenements->setStatut((int) $evenement['id_evenement'], $statut);
        flash('success', $message);
        moduleRedirect($this->listUrl());
    }

    /** Affiche le formulaire ; en POST, valide puis enregistre (partagé par add et edit). */
    private function form(array $data): void
    {
        $errors = [];
        $isEdit = $this->action === 'edit';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            if ($isEdit) {
                $this->load($this->id); // contrôle des droits avant d'enregistrer
            }
            $data = [
                'titre' => postText('titre'),
                'type_evenement' => postText('type_evenement'),
                'description' => postText('description'),
                'date_evenement' => fromInputDate(postText('date_evenement')),
                'lieu' => postText('lieu'),
                'places' => postId('places'),
                'budget' => postId('budget'),
                'id_sponsor' => postId('id_sponsor'),
                'id_user' => $this->uid,
            ];
            // Règle métier : un événement proposé depuis le Front reste « en attente » jusqu'à validation par l'admin.
            // Le Back Office choisit le statut lui-même (par défaut « validé »).
            if ($this->space === 'front') {
                $data['statut'] = 'en_attente';
            } else {
                $data['statut'] = isset(Evenement::STATUTS[postText('statut')]) ? postText('statut') : 'valide';
            }
            $errors = validateEvenement($data, $this->sponsors, !$isEdit, $this->space === 'front' ? $this->uid : null);
            if (!$errors) {
                $this->evenements->save($isEdit ? $this->id : 0, $data);
                flash('success', $this->space === 'front'
                    ? 'Événement enregistré. Il sera visible dans le catalogue après validation par l’administration.'
                    : 'Événement enregistré.');
                moduleRedirect($this->listUrl());
            }
            $data['date_evenement'] = postText('date_evenement'); // on réaffiche la saisie telle quelle
        }
        renderApp('partials/evenement_form.php', [
            'title' => $isEdit ? 'Modifier l’événement' : 'Nouvel événement',
            'space' => $this->space, 'action' => $this->action, 'id' => $this->id, 'data' => $data, 'errors' => $errors,
            // Sponsors proposés dans la liste déroulante : les miens (Front) ou tous (Back).
            'sponsorChoices' => $this->sponsors->all($this->space === 'front' ? $this->uid : null),
        ]);
    }
}

if (BaseController::isEntryPoint(__FILE__)) {
    (new EvenementController())->handle();
}
