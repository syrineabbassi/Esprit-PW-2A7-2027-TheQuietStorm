<p class="muted">Retrouvez votre carnet de météo émotionnelle.</p>
<form method="post" action="<?= e(url("View/front/connexion.php")) ?>"><?= csrfField() ?>
<?php fieldInput(
    "email",
    "Adresse e-mail",
    postText("email"),
    "email"
); ?><label for="password">Mot de passe</label>
<input id="password" type="password" name="mot_de_passe" required maxlength="128" autocomplete="current-password">
<button class="btn btn-full">Se connecter</button>
</form>
