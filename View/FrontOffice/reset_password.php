<?php

require_once __DIR__ . '/../../membre3_bootstrap.php';

$reset = $reset ?? false;
$token = $token ?? '';
$error = $error ?? null;

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="referrer" content="no-referrer">

    <title>Nouveau mot de passe | The Quiet Storm</title>

    <link rel="stylesheet"
      href="<?= e(BASE_URL) ?>/assets/css/password.css?v=2">

</head>

<body>

    <main class="password-container">

        <div class="password-card">

            <div class="brand">

                <h2>The Quiet Storm</h2>

                <p>Un esprit plus sain,
                   un avenir plus lumineux.</p>

            </div>

            <div class="password-icon">
                &#128273;
            </div>

            <h1>Nouveau mot de passe</h1>

            <?php if ($error): ?>

                <div class="alert-error" role="alert">

                    <?= e($error) ?>

                </div>

            <?php endif; ?>

            <?php if ($reset): ?>

                <p class="description">

                    Choisissez un nouveau mot de passe
                    pour sécuriser votre compte.

                </p>

                <form action="<?= e(BASE_URL) ?>/Controller/AuthController.php?action=reset"
                      method="POST"
                      id="resetForm">

                    <?= csrfField() ?>

                    <input type="hidden"
                           name="token"
                           value="<?= e($token) ?>">

                    <div class="form-group">

                        <label for="password">

                            Nouveau mot de passe

                        </label>

                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Nouveau mot de passe"
                               minlength="8"
                               maxlength="72"
                               autocomplete="new-password"
                               required>

                        <span class="error-message"
                              id="passwordError"></span>

                    </div>

                    <div class="form-group">

                        <label for="confirm_password">

                            Confirmer le mot de passe

                        </label>

                        <input type="password"
                               id="confirm_password"
                               name="confirm_password"
                               placeholder="Confirmer le mot de passe"
                               maxlength="72"
                               autocomplete="new-password"
                               required>

                        <span class="error-message"
                              id="confirmError"></span>

                    </div>

                    <div class="information">

                        Votre mot de passe doit contenir :

                        <ul>
                            <li>Au moins 8 caractères</li>
                            <li>Une lettre majuscule</li>
                            <li>Une lettre minuscule</li>
                            <li>Un chiffre</li>
                            <li>Un caractère spécial</li>
                        </ul>

                    </div>

                    <button type="submit" class="btn-submit">

                        Réinitialiser mon mot de passe

                    </button>

                </form>

            <?php else: ?>

                <p class="description">

                    Ce lien n'est plus valide.
                    Veuillez demander un nouveau lien
                    de réinitialisation.

                </p>

                <a href="<?= e(BASE_URL) ?>/Controller/AuthController.php?action=forgot"
                   class="btn-submit">

                    Demander un nouveau lien

                </a>

            <?php endif; ?>

            <a href="<?= e(BASE_URL) ?>/index.php"
               class="back-link">

                &larr; Retour à l'accueil

            </a>

        </div>

    </main>

    <script src="<?= e(BASE_URL) ?>/assets/js/password.js">
    </script>

</body>

</html>