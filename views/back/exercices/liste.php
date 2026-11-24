<?php require __DIR__ . '/../header.php'; ?>

<h1>Gestion des exercices</h1>
<a class="btn" href="#">+ Ajouter un exercice</a> <!-- CRUD semaine prochaine -->

<table>
  <tr>
    <th>ID</th><th>Nom</th><th>Durée</th><th>Niveau</th><th>Catégorie</th><th>Actions</th>
  </tr>
  <?php foreach ($exercices as $ex) { ?>
    <tr>
      <td><?php echo $ex['id_exercice']; ?></td>
      <td><?php echo $ex['nom_exercice']; ?></td>
      <td><?php echo $ex['duree']; ?> min</td>
      <td><?php echo $ex['niveau']; ?></td>
      <td><?php echo $ex['id_categorie']; ?></td>
      <td>
        <a href="#">Modifier</a> |
        <a href="#">Supprimer</a>
      </td>
    </tr>
  <?php } ?>
</table>

<?php require __DIR__ . '/../footer.php'; ?>
