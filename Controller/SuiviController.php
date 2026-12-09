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

$post = $_SERVER['REQUEST_METHOD'] === 'POST';
$admin = strpos($action, 'admin') === 0 || $action === 'statistiques';

if ($admin) requireAdmin();
if ($post) checkCsrf();

function dateValide($date) {
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date
        && $date <= date('Y-m-d');
}

function dateProgressionCoherente($id, $id_user, $date_debut) {
    foreach (Suivi::findByProgression($id, $id_user) as $s) {
        if ($s['date_activite'] < $date_debut) return false;
    }
    return true;
}

function terminer($error, $message, $url) {
    flash(
        $error === '' ? 'success' : 'error',
        $error === '' ? $message : $error
    );
    redirect($url);
}

switch ($action) {

    case 'index':
        $suivis = Suivi::findByUser($id_user);
        $progressions = Progression::findByUser($id_user);
        require __DIR__ . '/../View/FrontOffice/addiction/index.php';
        break;

    case 'historique':
        $suivis = Suivi::findByUser($id_user);
        require __DIR__ . '/../View/FrontOffice/addiction/historique.php';
        break;

    case 'progression':
    case 'adminAjouterProgression':
    case 'modifierProgression':
    case 'adminModifierProgression':

        $modifier = in_array($action, ['modifierProgression', 'adminModifierProgression'], true);
        $retour = $base . ($admin ? '?action=admin' : '?action=progression');

        if (!$post && ($admin || $modifier)) redirect($retour);

        if ($post) {
            $date_debut = $_POST['date_debut'] ?? '';
            $objectif = trim($_POST['objectif_personnel'] ?? '');
            $id = (int) ($_POST['id_progression'] ?? 0);

            if ($modifier && !Progression::findById($id, $id_user)) {
                $error = 'Progression introuvable ou non autorisee.';
            } elseif (!dateValide($date_debut) || $objectif === '' || mb_strlen($objectif) > 1000) {
                $error = 'Veuillez verifier les informations.';
            } elseif ($modifier && !dateProgressionCoherente($id, $id_user, $date_debut)) {
                $error = 'La date de debut ne peut pas etre posterieure a un suivi existant.';
            } else {
                $ok = $modifier
                    ? Progression::update($id, $id_user, $date_debut, $objectif)
                    : Progression::create($id_user, $date_debut, $objectif);

                if (!$ok) $error = 'Impossible d enregistrer la progression.';
            }

            if ($admin || $modifier || $error === '') {
                terminer($error, $modifier ? 'Progression modifiee avec succes.' : 'Progression ajoutee avec succes.', $retour);
            }
        }

        $progressions = Progression::findByUser($id_user);
        require __DIR__ . '/../View/FrontOffice/addiction/progression.php';
        break;

    case 'ajouter':
    case 'modifier':
    case 'adminAjouterSuivi':
    case 'adminModifierSuivi':

        $modifier = in_array($action, ['modifier', 'adminModifierSuivi'], true);
        $retour = $base . ($admin ? '?action=admin' : '?action=index');

        if ($admin && !$post) redirect($retour);

        $progressions = Progression::findByUser($id_user);

        if ($modifier) {
            $id = (int) ($admin ? ($_POST['id_suivi'] ?? 0) : ($_GET['id'] ?? 0));
            $suivi = Suivi::findById($id, $id_user);

            if (!$suivi) {
                if ($admin) terminer('Suivi introuvable ou non autorise.', '', $retour);
                http_response_code(404);
                exit('Suivi introuvable.');
            }
        }

        if ($post) {
            $id_progression = $modifier
                ? (int) $suivi['id_progression']
                : (int) ($_POST['id_progression'] ?? 0);

            $date_activite = $_POST['date_activite'] ?? '';
            $type_activite = trim($_POST['type_activite'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $ressenti = trim($_POST['ressenti'] ?? '');

            $progression = Progression::findById($id_progression, $id_user);

            if (!$progression) {
                $error = 'Progression invalide.';
            } elseif (
                !dateValide($date_activite) ||
                $type_activite === '' ||
                mb_strlen($type_activite) > 100 ||
                mb_strlen($description) > 2000 ||
                mb_strlen($ressenti) > 255
            ) {
                $error = 'Veuillez verifier les informations saisies.';
            } elseif ($date_activite < $progression['date_debut']) {
                $error = 'La date du suivi doit etre posterieure ou egale a la date de debut de la progression.';
            } else {
                $ok = $modifier
                    ? Suivi::update($id, $id_user, $date_activite, $type_activite, $description, $ressenti)
                    : Suivi::create($id_progression, $id_user, $date_activite, $type_activite, $description, $ressenti);

                if (!$ok) $error = 'Impossible d enregistrer le suivi.';
            }

            if ($admin || $error === '') {
                terminer($error, $modifier ? 'Suivi modifie avec succes.' : 'Suivi ajoute avec succes.', $retour);
            }
        }

        require __DIR__ . '/../View/FrontOffice/addiction/' . ($modifier ? 'modifier.php' : 'ajouter.php');
        break;

    case 'supprimerProgression':
    case 'adminSupprimerProgression':
    case 'supprimer':
    case 'adminSupprimerSuivi':

        $estProgression = in_array($action, ['supprimerProgression', 'adminSupprimerProgression'], true);

        $retour = $base . ($admin ? '?action=admin' : ($estProgression ? '?action=progression' : '?action=index'));

        if (!$post) {
            http_response_code(405);
            exit('Methode non autorisee.');
        }

        $id = (int) ($_POST[$estProgression ? 'id_progression' : 'id_suivi'] ?? 0);

        $ok = $estProgression
            ? Progression::delete($id, $id_user)
            : Suivi::delete($id, $id_user);

        terminer(
            $ok ? '' : 'Element introuvable ou non autorise.',
            $estProgression ? 'Progression supprimee avec succes.' : 'Suivi supprime avec succes.',
            $retour
        );

        break;

    case 'admin':

        $stats = Suivi::statistiques();
        $progressions = Progression::findAllForAdmin();
        $mesProgressions = Progression::findByUser($id_user);
        $suivis = Suivi::findAllForAdmin();
        $mesSuivis = Suivi::findByUser($id_user);

        require __DIR__ . '/../View/BackOffice/addiction/index.php';
        break;

    case 'statistiques':

        $stats = Suivi::statistiques();
        require __DIR__ . '/../View/BackOffice/addiction/statistiques.php';
        break;

    default:

        http_response_code(404);
        exit('Page introuvable.');
}