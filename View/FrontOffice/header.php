<?php
// En-tête commun du front office. Variable attendue : $titre
$flash = getFlash();
$pageCourante = basename($_SERVER['PHP_SELF'] ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'The Quiet Storm') ?> · The Quiet Storm</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css') ?>">
    <link rel="stylesheet" href="../../assets/css/safespace.css?v=<?= filemtime(__DIR__ . '/../../assets/css/safespace.css') ?>">
</head>
<body class="front">
<header class="site-header">
    <a class="logo" href="../../index.php">THE QUIET <span>STORM</span></a>
    <nav aria-label="Navigation principale">
        <?php if (estConnecte()) { ?>
            <a class="<?= $pageCourante === 'accueil.php' ? 'active' : '' ?>" href="accueil.php">Accueil</a>
            <a class="<?= in_array($pageCourante, ['safespace.php', 'exercice.php'], true) ? 'active' : '' ?>" href="safespace.php">5 min Safe Space</a>
            <?php if ($_SESSION['role'] === 'admin') { ?>
                <a href="../BackOffice/dashboard.php">Back office</a>
            <?php } ?>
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
