<?php require __DIR__ . '/header.php'; ?>

<section class="hero">
  <div>
    <p class="etiquette">02 / BIEN-ÊTRE</p>
    <h1>Espace de 5 minutes</h1>
    <p>Respiration, relaxation et méditation. Choisissez une catégorie et prenez un moment pour vous, à votre rythme.</p>
  </div>
  <div class="carte-sombre">
    <p class="etiquette">PAS LE TEMPS DE CHOISIR ?</p>
    <h2>J'ai 5 minutes</h2>
    <p>Un exercice court, proposé selon votre humeur du jour.</p>
    <a class="bouton bouton-clair" href="index.php?controller=exercice&action=seance&id=1">Commencer maintenant</a>
  </div>
</section>

<h2 class="titre-section">Choisissez une catégorie</h2>

<section class="grille">
  <?php foreach ($categories as $cat) { ?>
    <article class="carte">
      <div class="rond-icone"></div>
      <h3><?php echo $cat['nom_categorie']; ?></h3>
      <p><?php echo $cat['description']; ?></p>
      <a class="lien" href="index.php?controller=exercice&action=liste&id=<?php echo $cat['id_categorie']; ?>">Voir les exercices →</a>
    </article>
  <?php } ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>
