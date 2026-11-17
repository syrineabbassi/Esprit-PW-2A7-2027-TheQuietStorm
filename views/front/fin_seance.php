<?php require __DIR__ . '/header.php'; ?>

<section class="fin">
  <p class="etiquette">SÉANCE TERMINÉE</p>
  <h1>Bravo, vous avez pris soin de vous.</h1>
  <p><?php echo $exercice['nom_exercice']; ?> · <?php echo $exercice['duree']; ?> minutes</p>

  <div class="carte">
    <h3>Comment vous sentez-vous maintenant ?</h3>
    <button class="pastille">Plus calme</button>
    <button class="pastille">Pareil</button>
    <button class="pastille">Encore tendu(e)</button>
    <button class="pastille">Je ne sais pas</button>
  </div>

  <div class="carte-sombre">
    <p class="etiquette">04 / PROGRÈS</p>
    <p>Cette séance est ajoutée à vos petits progrès. Chaque pause compte.</p>
  </div>

  <a class="bouton" href="index.php?controller=exercice&action=seance&id=<?php echo $exercice['id_exercice']; ?>">Refaire un exercice</a>
  <a class="bouton bouton-contour-clair" href="index.php">Retour à l'espace de 5 minutes</a>

  <p class="note">Si ce moment est difficile, vous n'êtes pas seul(e). Le bouton « Besoin d'aide ? » vous oriente vers des ressources de soutien.</p>
</section>

<?php require __DIR__ . '/footer.php'; ?>
