<?php require __DIR__ . '/../header.php'; ?>

<h1>Ajouter / modifier un exercice</h1>

<!-- Formulaire prêt pour le CRUD de la semaine prochaine -->
<form method="POST" action="">
  <label for="nom_exercice">Nom</label>
  <input type="text" id="nom_exercice" name="nom_exercice">

  <label for="description">Description</label>
  <textarea id="description" name="description"></textarea>

  <label for="duree">Durée (minutes)</label>
  <input type="number" id="duree" name="duree">

  <label for="instructions">Instructions</label>
  <textarea id="instructions" name="instructions"></textarea>

  <label for="image">Image</label>
  <input type="text" id="image" name="image">

  <label for="niveau">Niveau</label>
  <select id="niveau" name="niveau">
    <option>Débutant</option>
    <option>Intermédiaire</option>
  </select>

  <label for="id_categorie">Catégorie</label>
  <select id="id_categorie" name="id_categorie">
    <!-- les catégories seront chargées avec PHP semaine prochaine -->
  </select>

  <button type="submit" class="btn">Enregistrer</button>
</form>

<?php require __DIR__ . '/../footer.php'; ?>
