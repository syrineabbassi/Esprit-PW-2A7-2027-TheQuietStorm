<form class="logout" method="post" action="<?= e(url('View/front/connexion.php?action=logout')) ?>">
  <?= csrfField() ?>
  <button type="submit">Déconnexion (<?= e($me['prenom']) ?>)</button>
</form>
