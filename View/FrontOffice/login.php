<?php
// Connexion (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/UserC.php';

// Déjà connecté ? on va vers son espace
if (estConnecte()) {
    header('Location: ../../index.php');
    exit;
}

$error = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifierCsrf();
    $email      = strtolower(trim($_POST['email'] ?? ''));
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    // Contrôle de saisie côté serveur
    if ($email === '' || $motDePasse === '') {
        $error = "Veuillez remplir l’email et le mot de passe.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Le format de l’email est invalide.";
    } elseif (mb_strlen($motDePasse, 'UTF-8') < 8) {
        $error = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        $error = (new UserC())->login($email, $motDePasse);
        if ($error === "") {
            header('Location: ../../index.php');   // admin -> back office, sinon front office
            exit;
        }
    }
}

$titre = 'Connexion';
require __DIR__ . '/header.php';
?>
<section class="auth-card">
    <p class="eyebrow">ESPACE PERSONNEL</p>
    <h1>Heureux de vous retrouver</h1>
    <p class="muted">Prenez un moment pour vous. Connectez-vous pour continuer.</p>

    <?php if (!empty($error)) { echo '<div class="flash flash-error">' . htmlspecialchars($error) . '</div>'; } ?>

    <form id="loginForm" action="" method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="exemple@mail.com">
        <small class="error" id="emailError"></small>

        <label for="mot_de_passe">Mot de passe</label>
        <div class="password-wrap">
            <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8">
            <button type="button" class="toggle-pass" id="togglePass">Afficher</button>
        </div>
        <small class="error" id="mot_de_passeError"></small>

        <button type="submit" class="btn btn-full">Se connecter</button>
    </form>

    <div class="auth-links">
        <a href="forgotPassword.php">Mot de passe oublié ?</a>
        <span>·</span>
        <a href="register.php">Créer un compte</a>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
