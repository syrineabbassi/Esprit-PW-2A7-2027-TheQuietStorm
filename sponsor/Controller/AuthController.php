<?php
require_once __DIR__ . '/../helpers/app.php';
require_once __DIR__ . '/../Model/Account.php';

/** Connexion et déconnexion (sert à distinguer l'utilisateur de l'administrateur). */
final class AuthController
{
    private Account $accounts;

    public function __construct()
    {
        $this->accounts = new Account();
    }

    public function handle(): void
    {
        if (($_GET['action'] ?? '') === 'logout') {
            $this->logout();
            return;
        }
        $this->login();
    }

    private function logout(): void
    {
        postOnly();
        $_SESSION = [];
        session_regenerate_id(true);
        redirect(url('View/FrontOffice/login.php'));
    }

    private function login(): void
    {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            checkCsrf();
            $email = postText('email');
            $password = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
                $errors[] = 'Saisissez un email valide et votre mot de passe.';
            } else {
                $user = $this->accounts->authenticate($email, $password);
                if ($user) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $user['id_user'];
                    unset($_SESSION['csrf_token']);
                    redirect(url('index.php'));
                }
                $errors[] = 'Email ou mot de passe incorrect.';
            }
        }
        renderApp('FrontOffice/connexion.php', ['title' => 'Connexion', 'errors' => $errors]);
    }
}

(new AuthController())->handle();
