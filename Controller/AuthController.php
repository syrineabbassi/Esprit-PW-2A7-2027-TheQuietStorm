<?php

require_once __DIR__ . '/../membre3_bootstrap.php';
require_once __DIR__ . '/../Model/ResetUser.php';
require_once __DIR__ . '/../Model/PasswordReset.php';
require_once __DIR__ . '/../helpers/Mailer.php';

$action = $_GET['action'] ?? 'forgot';

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

// ==========================================
// ACTION 1 : MOT DE PASSE OUBLIE
// ==========================================

if ($action === 'forgot') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        checkCsrf();

        $email = trim((string) ($_POST['email'] ?? ''));

        $message = "Si cette adresse email existe, "
                 . "un lien de reinitialisation vous sera envoye.";

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $user = ResetUser::findByEmail($email);

            if ($user) {

                $id = $user['id_user'];
                $db = config::getConnexion();
                $token = null;

                try {

                    $db->beginTransaction();

                    // Verrouiller la ligne utilisateur
                    $query = $db->prepare(
                        "SELECT id_user FROM user
                         WHERE id_user = :id
                         FOR UPDATE"
                    );

                    $query->execute(['id' => $id]);

                    // Maximum 3 demandes par heure
                    if (
                        PasswordReset::countRecent($id)
                        < RESET_MAX_REQUESTS
                    ) {

                        // Generer un jeton aleatoire
                        $token = bin2hex(random_bytes(32));

                        // Invalider les anciens liens
                        PasswordReset::invalidateUser($id);

                        // Enregistrer le nouveau jeton
                        PasswordReset::create($id, $token);
                    }

                    $db->commit();

                    if ($token !== null) {

                        Mailer::sendResetLink(
                            $user['email'],
                            $token
                        );
                    }

                } catch (Throwable $exception) {

                    if ($db->inTransaction()) {
                        $db->rollBack();
                    }

                    error_log($exception->getMessage());
                }
            }
        }

        // Meme message pour tous les utilisateurs
        flash('success', $message);

        redirect(
            BASE_URL .
            '/Controller/AuthController.php?action=forgot'
        );
    }

    require __DIR__ . '/../View/FrontOffice/forgot_password.php';

    exit;
}


// ==========================================
// ACTION 2 : REINITIALISER LE MOT DE PASSE
// ==========================================

if ($action === 'reset') {

    $token = $_POST['token'] ?? $_GET['token'] ?? '';

    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        checkCsrf();
    }

    // Verifier le format du jeton
    if (
        !is_string($token) ||
        !preg_match('/^[a-f0-9]{64}$/', $token)
    ) {

        $reset = false;

    } else {

        $reset = PasswordReset::findValid($token);
    }

    // Verifier la validite du lien
    if (!$reset) {

        $error = "Ce lien est invalide, expire ou deja utilise.";

        require __DIR__ . '/../View/FrontOffice/reset_password.php';

        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $password = $_POST['password'] ?? '';

        $confirmation =
            $_POST['confirm_password'] ?? '';

        // Verification du mot de passe
        if (
            !is_string($password) ||
            strlen($password) < 8 ||
            strlen($password) > 72 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[0-9]/', $password) ||
            !preg_match('/[^a-zA-Z0-9]/', $password)
        ) {

            $error = "Le mot de passe doit contenir "
                   . "au moins 8 caracteres, une majuscule, "
                   . "une minuscule, un chiffre et un symbole.";

        } elseif ($password !== $confirmation) {

            $error = "Les mots de passe ne correspondent pas.";

        } else {

            $db = config::getConnexion();

            try {

                $db->beginTransaction();

                // Verrouiller l'utilisateur
                $query = $db->prepare(
                    "SELECT id_user FROM user
                     WHERE id_user = :id
                     FOR UPDATE"
                );

                $query->execute([
                    'id' => $reset['id_user']
                ]);

                // Consommer le jeton une seule fois
                if (
                    !PasswordReset::markUsed(
                        $reset['id_reset']
                    )
                ) {

                    throw new RuntimeException(
                        'Jeton invalide.'
                    );
                }

                // Modifier le mot de passe
                ResetUser::updatePassword(
                    $reset['id_user'],
                    $password
                );

                // Invalider les autres liens
                PasswordReset::invalidateUser(
                    $reset['id_user']
                );

                $db->commit();

                // Envoyer un email de confirmation
                $user = ResetUser::findById(
                    $reset['id_user']
                );

                if ($user) {

                    Mailer::sendConfirmation(
                        $user['email']
                    );
                }

                flash(
                    'success',
                    'Votre mot de passe a ete modifie avec succes.'
                );

                redirect(
                    BASE_URL . '/index.php'
                );

            } catch (Throwable $exception) {

                if ($db->inTransaction()) {
                    $db->rollBack();
                }

                error_log($exception->getMessage());

                $error = "Impossible de modifier le mot de passe. "
                       . "Verifiez la validite du lien.";

                $reset = PasswordReset::findValid($token);
            }
        }
    }

    require __DIR__ . '/../View/FrontOffice/reset_password.php';

    exit;
}

http_response_code(404);
exit('Action inconnue.');