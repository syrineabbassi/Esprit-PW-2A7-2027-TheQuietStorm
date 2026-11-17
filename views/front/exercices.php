<?php require __DIR__ . '/header.php'; ?>

<p class="fil"><a href="index.php">Espace de 5 minutes</a> › <?php echo $categorie['nom_categorie']; ?></p>
<h1><?php echo $categorie['nom_categorie']; ?></h1>
<p><?php echo $categorie['description']; ?> Choisissez la durée qui vous convient.</p>

<!-- Filtres (le JavaScript sera ajouté dans public/js/filtres.js) -->
<div class="filtres">
  <span>Durée</span>
  <button class="pastille actif" data-duree="all">Toutes</button>
  <button class="pastille" data-duree="1">1 min</button>
  <button class="pastille" data-duree="3">3 min</button>
  <button class="pastille" data-duree="5">5 min</button>
  <span>Niveau</span>
  <button class="pastille actif" data-niveau="all">Tous</button>
  <button class="pastille" data-niveau="Débutant">Débutant</button>
  <button class="pastille" data-niveau="Intermédiaire">Intermédiaire</button>
</div>

<section class="grille">
  <?php foreach ($exercices as $ex) { ?>
    <article class="carte exercice" data-duree="<?php echo $ex['duree']; ?>" data-niveau="<?php echo $ex['niveau']; ?>">
      <h3><?php echo $ex['nom_exercice']; ?></h3>
      <p><?php echo $ex['description']; ?></p>
      <span class="badge"><?php echo $ex['duree']; ?> min</span>
      <span class="badge"><?php echo $ex['niveau']; ?></span>
      <a class="bouton" href="index.php?controller=exercice&action=seance&id=<?php echo $ex['id_exercice']; ?>">Commencer</a>
    </article>
  <?php } ?>
</section>

<script src="public/js/filtres.js"></script>
<?php require __DIR__ . '/footer.php'; ?>
