<?php
/**
 * view/front/login.php : formulaire de connexion (Sirine).
 * Aucun SQL ici : le formulaire est envoyé à AuthController.php?action=login.
 */
require_once __DIR__ . '/../../config.php';

// Déjà connecté ? On renvoie vers son espace.
if (currentUser()) {
    redirect('index.php');
}

$oldEmail = $_SESSION['old_email'] ?? '';
unset($_SESSION['old_email']);
$title = 'Connexion';
require __DIR__ . '/_header.php';
?>
<section class="auth-card">
    <p class="eyebrow">ESPACE PERSONNEL</p>
    <h1>Bon retour parmi nous</h1>
    <p class="muted">Prenez un moment pour vous. Connectez-vous pour continuer.</p>

    <form id="loginForm" method="POST"
          action="<?= BASE_URL ?>/controller/AuthController.php?action=login" novalidate>
        <?= csrfField() ?>

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?= e($oldEmail) ?>"
               placeholder="exemple@mail.com" autocomplete="email">
        <small class="error" id="emailError"></small>

        <label for="mot_de_passe">Mot de passe</label>
        <div class="password-wrap">
            <input type="password" id="mot_de_passe" name="mot_de_passe" autocomplete="current-password">
            <button type="button" class="toggle-pass" id="togglePass">Afficher</button>
        </div>
        <small class="error" id="mot_de_passeError"></small>

        <button type="submit" class="btn btn-full">Se connecter</button>
    </form>

    <div class="auth-links">
        <a href="<?= BASE_URL ?>/view/front/forgot_password.php">Mot de passe oublié ?</a>
        <span>·</span>
        <a href="<?= BASE_URL ?>/view/front/register.php">Créer un compte</a>
    </div>
</section>
<?php require __DIR__ . '/_footer.php'; ?>
