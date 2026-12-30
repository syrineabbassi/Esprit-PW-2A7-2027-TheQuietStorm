<?php
// CRUD de l'entité Sponsor.
//   ?space=back  : Back Office, l'administrateur gère TOUS les sponsors.
//   ?space=front : Front Office, l'utilisateur gère SES sponsors.
// Actions : index (Read liste) | add (Create) | edit (Update) | delete (Delete)
require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../Model/Sponsor.php';
require_once __DIR__ . '/../Model/Evenement.php';
require_once __DIR__ . '/../helpers/validation.php';

final class SponsorController extends BaseController
{
    private Sponsor $sponsors;

    public function __construct()
    {
        parent::__construct();
        $this->sponsors = new Sponsor();
    }

    protected function allowedActions(): array
    {
        return ['index', 'add', 'edit', 'delete'];
    }

    private function listUrl(): string
    {
        return url('Controller/SponsorController.php?space=' . $this->space);
    }

    /** Charge un sponsor et vérifie que l'utilisateur a le droit d'y toucher (Front : seulement les siens). */
    private function load(int $id): array
    {
        $sponsor = $this->sponsors->find($id);
        if (!$sponsor) {
            fail(404, 'Sponsor introuvable.');
        }
        if ($this->space === 'front' && (int) $sponsor['id_user'] !== $this->uid) {
            fail(403, 'Ce sponsor ne vous appartient pas.');
        }
        return $sponsor;
    }

    /** READ : liste des sponsors (avec le nombre d'événements : jointure). */
    protected function index(): void
    {
        renderApp($this->space === 'back' ? 'BackOffice/sponsor_liste.php' : 'FrontOffice/sponsor_liste.php', [
            'title' => $this->space === 'back' ? 'Sponsors' : 'Mes sponsors',
            'space' => $this->space,
            'rows' => $this->sponsors->all($this->space === 'front' ? $this->uid : null),
        ]);
    }

    /** CREATE. */
    protected function add(): void
    {
        $this->form(['nom' => '', 'description' => '', 'site_web' => '', 'actif' => 1]);
    }

    /** UPDATE. */
    protected function edit(): void
    {
        $data = $this->load($this->id);
        $data['site_web'] = (string) $data['site_web'];
        $this->form($data);
    }

    /** DELETE. */
    protected function delete(): void
    {
        postOnly();
        $sponsor = $this->load(postId());
        // Règle métier : un sponsor qui finance des événements ne peut pas être supprimé.
        if ($this->sponsors->countEvents((int) $sponsor['id_sponsor']) > 0) {
            flash('error', 'Ce sponsor finance des événements : supprimez-les d’abord ou désactivez le sponsor.');
        } else {
            $this->sponsors->delete((int) $sponsor['id_sponsor']);
            flash('success', 'Sponsor supprimé.');
        }
        redirect($this->listUrl());
    }

    /** Affiche le formulaire ; en POST, valide puis enregistre (partagé par add et edit). */
    private function form(array $data): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            $data = [
                'nom' => postText('nom'),
                'description' => postText('description'),
                'site_web' => postText('site_web'),
                'actif' => isset($_POST['actif']) ? 1 : 0,
                'id_user' => $this->uid,
            ];
            $isEdit = $this->action === 'edit';
            if ($isEdit) {
                $this->load($this->id); // contrôle des droits avant d'enregistrer
            }
            $errors = validateSponsor($data, $this->sponsors, $isEdit ? $this->id : 0);
            if (!$errors) {
                $this->sponsors->save($isEdit ? $this->id : 0, $data);
                flash('success', 'Sponsor enregistré.');
                redirect($this->listUrl());
            }
        }
        renderApp('partials/sponsor_form.php', [
            'title' => $this->action === 'add' ? 'Nouveau sponsor' : 'Modifier le sponsor',
            'space' => $this->space, 'action' => $this->action, 'id' => $this->id, 'data' => $data, 'errors' => $errors,
        ]);
    }
}

if (BaseController::isEntryPoint(__FILE__)) {
    (new SponsorController())->handle();
}
