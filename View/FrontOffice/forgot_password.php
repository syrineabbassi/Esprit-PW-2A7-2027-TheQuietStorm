<?php

require_once __DIR__ . '/../../membre3_bootstrap.php';

$message = flash('success');

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mot de passe oublié | The Quiet Storm</title>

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
                &#128274;
            </div>

            <h1>Mot de passe oublié ?</h1>

            <p class="description">
                Saisissez votre adresse email pour recevoir
                un lien de réinitialisation de votre mot de passe.
            </p>

            <?php if ($message): ?>

                <div class="alert-success" role="status">

                    <?= e($message) ?>

                </div>

            <?php endif; ?>

            <form action="<?= e(BASE_URL) ?>/Controller/AuthController.php?action=forgot"
                  method="POST"
                  id="forgotForm">

                <?= csrfField() ?>

                <div class="form-group">

                    <label for="email">
                        Adresse email
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           placeholder="exemple@email.com"
                           autocomplete="email"
                           required>

                    <span class="error-message"
                          id="emailError"></span>

                </div>

                <button type="submit" class="btn-submit">

                    Envoyer le lien de réinitialisation

                </button>

            </form>

            <div class="information">

                Le lien de réinitialisation est valable
                pendant 30 minutes.

            </div>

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