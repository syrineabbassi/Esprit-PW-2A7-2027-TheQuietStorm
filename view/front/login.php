<?php
/**
 * view/front/login.php : formulaire de connexion (Sirine).
 * Attend : $errors (string[]), $email (string), $csrfToken
 */
ob_start();
?>
<section class="auth-card">
    <p class="eyebrow">ESPACE PERSONNEL</p>
    <h1>Bon retour parmi nous</h1>
    <p class="muted">Prenez un moment pour vous. Connectez-vous pour continuer.</p>

    <?php if (!empty($errors)): ?>
        <div class="flash flash-error">
            <?php foreach ($errors as $error): ?>
                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form id="loginForm" method="POST" action="index.php?action=login" novalidate>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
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
        <a href="index.php?action=forgot">Mot de passe oublié ?</a>
        <span>·</span>
        <a href="index.php?action=register">Créer un compte</a>
    </div>
</section>
<?php
$content = ob_get_clean();
$title   = 'Connexion';
require __DIR__ . '/layout.php';
