<?php require __DIR__ . '/../header.php'; ?>

<h1>Ajouter / modifier une catégorie</h1>

<!-- Formulaire prêt pour le CRUD de la semaine prochaine -->
<form method="POST" action="">
  <label for="nom_categorie">Nom</label>
  <input type="text" id="nom_categorie" name="nom_categorie">

  <label for="description">Description</label>
  <textarea id="description" name="description"></textarea>

  <label for="icone">Icône</label>
  <input type="text" id="icone" name="icone">

  <button type="submit" class="btn">Enregistrer</button>
</form>

<?php require __DIR__ . '/../footer.php'; ?>
