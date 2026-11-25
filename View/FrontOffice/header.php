<?php
// En-tête commun du front office. Variable attendue : $titre
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'The Quiet Storm') ?> · The Quiet Storm</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/safespace.css">
</head>
<body class="front">
<header class="site-header">
    <a class="logo" href="../../index.php">THE QUIET <span>STORM</span></a>
    <nav>
        <?php if (estConnecte()) { ?>
            <a href="accueil.php">Accueil</a>
            <a href="safespace.php">5 min Safe Space</a>
            <a href="../../Controller/SuiviController.php?action=index">Invisible Cycle</a>
            <?php if ($_SESSION['role'] === 'admin') { ?>
                <a href="../BackOffice/dashboard.php">Back office</a>
            <?php } ?>
            <span class="who">Bonjour, <?= htmlspecialchars($_SESSION['pseudo']) ?></span>
            <a class="btn btn-small" href="logout.php">Déconnexion</a>
        <?php } else { ?>
            <a href="login.php">Connexion</a>
        <?php } ?>
    </nav>
</header>
<main class="container">
<?php if ($flash) { ?>
    <div class="flash flash-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
<?php } ?>
