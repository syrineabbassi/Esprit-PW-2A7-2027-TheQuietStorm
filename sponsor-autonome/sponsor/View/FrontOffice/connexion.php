<section class="panel narrow">
    <h2>Connexion</h2>
    <p>Connectez-vous pour consulter les événements, gérer vos sponsors et vos événements.</p>
    <form method="post" action="<?= e(url('Controller/AuthController.php')) ?>" novalidate data-validate="login">
        <?= csrfField() ?>
        <label for="email">Email</label>
        <input id="email" name="email" type="text" value="<?= e(postText('email')) ?>">
        <span class="error" data-error-for="email"></span>
        <label for="mot_de_passe">Mot de passe</label>
        <input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password">
        <span class="error" data-error-for="mot_de_passe"></span>
        <button class="btn btn-full">Se connecter</button>
    </form>
</section>
