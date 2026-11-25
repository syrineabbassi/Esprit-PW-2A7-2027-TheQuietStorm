<?php

require_once __DIR__ . '/../membre3_bootstrap.php';
require_once __DIR__ . '/../Model/ResetUser.php';
require_once __DIR__ . '/../Model/PasswordReset.php';
require_once __DIR__ . '/../helpers/Mailer.php';

$action = $_GET['action'] ?? 'resetHistory';

// Verification des droits administrateur
requireAdmin();

header('Cache-Control: no-store');


// ==========================================
// ACTION 1 : ENVOYER UN LIEN
// ==========================================

if ($action === 'sendReset') {

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

        http_response_code(405);
        exit('Methode non autorisee.');
    }

    checkCsrf();

    $id = filter_var(
        $_POST['id_user'] ?? '',
        FILTER_VALIDATE_INT
    );

    if (!$id || $id < 1) {

        flash('error', 'Identifiant invalide.');

        redirect(
            BASE_URL .
            '/Controller/UserController.php?action=users'
        );
    }

    $db = config::getConnexion();

    try {

        $db->beginTransaction();

        // Verrouiller la ligne utilisateur
        $query = $db->prepare(
            "SELECT id_user, email FROM user
             WHERE id_user = :id
             FOR UPDATE"
        );

        $query->execute(['id' => $id]);

        $user = $query->fetch();

        if (!$user) {

            throw new RuntimeException(
                'Utilisateur introuvable.'
            );
        }

        // Maximum 3 demandes par heure
        if (
            PasswordReset::countRecent($id)
            >= RESET_MAX_REQUESTS
        ) {

            $db->rollBack();

            flash(
                'error',
                'Maximum 3 demandes par heure atteint.'
            );

            redirect(
                BASE_URL .
                '/Controller/UserController.php?action=users'
            );
        }

        // Generer un nouveau jeton
        $token = bin2hex(random_bytes(32));

        // Invalider les anciens liens
        PasswordReset::invalidateUser($id);

        // Enregistrer le hash du jeton
        PasswordReset::create($id, $token);

        $db->commit();

        // Envoyer le lien
        $sent = Mailer::sendResetLink(
            $user['email'],
            $token
        );

        if ($sent) {

            flash(
                'success',
                'Lien de reinitialisation envoye avec succes.'
            );

        } else {

            flash(
                'error',
                'Impossible d envoyer le lien.'
            );
        }

    } catch (Throwable $exception) {

        if ($db->inTransaction()) {
            $db->rollBack();
        }

        error_log($exception->getMessage());

        flash(
            'error',
            'Une erreur est survenue.'
        );
    }

    redirect(
        BASE_URL .
        '/Controller/UserController.php?action=users'
    );
}


// ==========================================
// ACTION 2 : HISTORIQUE DES DEMANDES
// ==========================================

if ($action === 'resetHistory') {

    $history = PasswordReset::history();

    require __DIR__ .
        '/../View/BackOffice/reset_history.php';

    exit;
}


// ==========================================
// ACTION 3 : LISTE DES UTILISATEURS
// ==========================================

if ($action === 'users') {

    $users = ResetUser::all();

    require __DIR__ .
        '/../View/BackOffice/users.php';

    exit;
}

http_response_code(404);

exit('Action inconnue.');