<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Séance - <?php echo $exercice['nom_exercice']; ?></title>
  <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="page-seance">
  <header class="navbar navbar-sombre">
    <span class="logo">THE QUIET STORM</span>
    <a class="bouton bouton-contour" href="index.php">Quitter la séance</a>
  </header>

  <main class="seance">
    <p class="etiquette">RESPIRATION</p>
    <h1><?php echo $exercice['nom_exercice']; ?></h1>
    <p>Installez-vous confortablement. Suivez le cercle, sans forcer.</p>

    <div id="cercle" class="cercle">Inspirez</div>

    <div class="temps">
      <span id="temps-ecoule">00:00</span>
      <span id="temps-total"><?php echo $exercice['duree']; ?>:00</span>
    </div>
    <div class="barre"><div id="progression"></div></div>

    <div class="boutons">
      <button id="btn-pause" class="bouton bouton-clair">Pause</button>
      <button class="bouton bouton-contour">Son doux : activé</button>
      <a id="btn-fin" class="bouton bouton-contour"
         href="index.php?controller=exercice&action=fin&id=<?php echo $exercice['id_exercice']; ?>">Terminer</a>
    </div>
  </main>

  <!-- durée en minutes envoyée au JavaScript -->
  <script>var dureeMinutes = <?php echo $exercice['duree']; ?>;</script>
  <script src="public/js/seance.js"></script>
</body>
</html>
