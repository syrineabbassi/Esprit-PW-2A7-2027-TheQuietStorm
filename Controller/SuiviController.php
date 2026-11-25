<?php

require_once __DIR__ . '/../membre3_bootstrap.php';
require_once __DIR__ . '/../Model/Suivi.php';
require_once __DIR__ . '/../Model/Progression.php';

requireLogin();

$user = currentUser();
$id_user = (int) $user['id_user'];

$action = $_GET['action'] ?? 'index';

$base = BASE_URL . '/Controller/SuiviController.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
}

// Validation des dates
function dateValide($date)
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);

    return $d && $d->format('Y-m-d') === $date;
}

switch ($action) {

    // Afficher les suivis
    case 'index':

        $suivis = Suivi::findByUser($id_user);
        $progressions = Progression::findByUser($id_user);

        require __DIR__ . '/../View/FrontOffice/addiction/index.php';

        break;


    // Ajouter un suivi
    case 'ajouter':

        $progressions = Progression::findByUser($id_user);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id_progression = (int) ($_POST['id_progression'] ?? 0);
            $date_activite = $_POST['date_activite'] ?? '';
            $type_activite = trim($_POST['type_activite'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $ressenti = trim($_POST['ressenti'] ?? '');

            if (
                !dateValide($date_activite) ||
                $date_activite > date('Y-m-d') ||
                empty($type_activite) ||
                mb_strlen($type_activite) > 100 ||
                mb_strlen($description) > 2000 ||
                mb_strlen($ressenti) > 255
            ) {

                $error = 'Veuillez verifier les informations saisies.';

            } elseif (Suivi::create(
                $id_progression,
                $id_user,
                $date_activite,
                $type_activite,
                $description,
                $ressenti
            )) {

                flash('success', 'Suivi ajoute avec succes.');

                redirect($base . '?action=index');

            } else {

                $error = 'Progression invalide.';
            }
        }

        require __DIR__ . '/../View/FrontOffice/addiction/ajouter.php';

        break;


    // Modifier un suivi
    case 'modifier':

        $id = (int) ($_GET['id'] ?? 0);

        $suivi = Suivi::findById($id, $id_user);

        if (!$suivi) {

            http_response_code(404);
            exit('Suivi introuvable.');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $date_activite = $_POST['date_activite'] ?? '';
            $type_activite = trim($_POST['type_activite'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $ressenti = trim($_POST['ressenti'] ?? '');

            if (
                !dateValide($date_activite) ||
                $date_activite > date('Y-m-d') ||
                empty($type_activite) ||
                mb_strlen($type_activite) > 100 ||
                mb_strlen($description) > 2000 ||
                mb_strlen($ressenti) > 255
            ) {

                $error = 'Veuillez verifier les informations saisies.';

            } elseif (Suivi::update(
                $id,
                $id_user,
                $date_activite,
                $type_activite,
                $description,
                $ressenti
            )) {

                flash('success', 'Suivi modifie avec succes.');

                redirect($base . '?action=index');

            } else {

                $error = 'Impossible de modifier le suivi.';
            }
        }

        require __DIR__ . '/../View/FrontOffice/addiction/modifier.php';

        break;


    // Supprimer un suivi
    case 'supprimer':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            http_response_code(405);
            exit('Methode non autorisee.');
        }

        $id = (int) ($_POST['id_suivi'] ?? 0);

        if (Suivi::delete($id, $id_user)) {

            flash('success', 'Suivi supprime avec succes.');

        } else {

            flash('error', 'Suivi introuvable.');
        }

        redirect($base . '?action=index');

        break;


    // Gestion des progressions
    case 'progression':

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $date_debut = $_POST['date_debut'] ?? '';
            $objectif = trim($_POST['objectif_personnel'] ?? '');

            if (
                !dateValide($date_debut) ||
                $date_debut > date('Y-m-d') ||
                empty($objectif) ||
                mb_strlen($objectif) > 1000
            ) {

                $error = 'Veuillez remplir correctement les champs.';

            } elseif (Progression::create(
                $id_user,
                $date_debut,
                $objectif
            )) {

                flash('success', 'Progression ajoutee avec succes.');

                redirect($base . '?action=progression');

            } else {

                $error = 'Impossible de creer la progression.';
            }
        }

        $progressions = Progression::findByUser($id_user);

        require __DIR__ . '/../View/FrontOffice/addiction/progression.php';

        break;


    // Modifier une progression
    case 'modifierProgression':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            redirect($base . '?action=progression');
        }

        checkCsrf();

        $id = (int) ($_POST['id_progression'] ?? 0);

        $date_debut = trim($_POST['date_debut'] ?? '');

        $objectif = trim($_POST['objectif_personnel'] ?? '');

        $progression = Progression::findById($id, $id_user);

        if (!$progression) {

            flash('error', 'Objectif introuvable.');

            redirect($base . '?action=progression');
        }

        if (
            !dateValide($date_debut) ||
            $date_debut > date('Y-m-d') ||
            empty($objectif) ||
            mb_strlen($objectif) > 1000
        ) {

            flash('error', 'Veuillez verifier les informations.');

            redirect($base . '?action=progression');
        }

        if (Progression::update(
            $id,
            $id_user,
            $date_debut,
            $objectif
        )) {

            flash('success', 'Objectif modifie avec succes.');

        } else {

            flash('error', 'Impossible de modifier cet objectif.');
        }

        redirect($base . '?action=progression');

        break;


    // Supprimer une progression
    case 'supprimerProgression':

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            redirect($base . '?action=progression');
        }

        checkCsrf();

        $id = (int) ($_POST['id_progression'] ?? 0);

        if (Progression::delete($id, $id_user)) {

            flash('success', 'Objectif supprime avec succes.');

        } else {

            flash('error', 'Impossible de supprimer cet objectif.');
        }

        redirect($base . '?action=progression');

        break;


    // Historique personnel
    case 'historique':

        $suivis = Suivi::findByUser($id_user);

        require __DIR__ . '/../View/FrontOffice/addiction/historique.php';

        break;


    // Back Office
    case 'admin':

        requireAdmin();

        $stats = Suivi::statistiques();

        require __DIR__ . '/../View/BackOffice/addiction/index.php';

        break;


    // Statistiques administrateur
    case 'statistiques':

        requireAdmin();

        $stats = Suivi::statistiques();

        require __DIR__ . '/../View/BackOffice/addiction/statistiques.php';

        break;


    // Action inconnue
    default:

        http_response_code(404);
        exit('Page introuvable.');
}