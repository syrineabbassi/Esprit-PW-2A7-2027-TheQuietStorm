<?php require __DIR__ . '/../header.php'; ?>

<h1>Gestion des catégories</h1>
<a class="btn" href="#">+ Ajouter une catégorie</a> <!-- CRUD semaine prochaine -->

<table>
  <tr>
    <th>ID</th><th>Nom</th><th>Description</th><th>Icône</th><th>Actions</th>
  </tr>
  <?php foreach ($categories as $cat) { ?>
    <tr>
      <td><?php echo $cat['id_categorie']; ?></td>
      <td><?php echo $cat['nom_categorie']; ?></td>
      <td><?php echo $cat['description']; ?></td>
      <td><?php echo $cat['icone']; ?></td>
      <td>
        <a href="#">Modifier</a> |
        <a href="#">Supprimer</a>
      </td>
    </tr>
  <?php } ?>
</table>

<?php require __DIR__ . '/../footer.php'; ?>
