<?php
// En-tête + menu du back office. Variables attendues : $titre, $page
$flash = getFlash();
$page  = $page ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'Back office') ?> · Back office</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="stylesheet" href="../../assets/css/safespace.css">
</head>
<body class="back">
<aside class="sidebar">
    <div class="logo">THE QUIET <span>STORM</span></div>
    <p class="tag">BACK OFFICE</p>
    <nav>
        <a class="<?= $page === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Tableau de bord</a>
        <p class="nav-title">Utilisateurs</p>
        <a class="<?= $page === 'loginLog' ? 'active' : '' ?>" href="loginLog.php">Journal des connexions</a>
        <a href="../../Controller/UserController.php?action=users">Gestion des utilisateurs</a>
        <a href="../../Controller/UserController.php?action=resetHistory">Historique des reinitialisations</a>

        <p class="nav-title">Invisible Cycle</p>
        <a href="../../Controller/SuiviController.php?action=admin">Suivis</a>
        <a href="../../Controller/SuiviController.php?action=statistiques">Statistiques des suivis</a>

        <p class="nav-title">5 min Safe Space</p>
        <a class="<?= $page === 'categories' ? 'active' : '' ?>" href="categorieList.php">Catégories</a>
        <a class="<?= $page === 'exercices' ? 'active' : '' ?>" href="exerciceList.php">Exercices</a>
    </nav>
    <div class="sidebar-foot">
        <span><?= htmlspecialchars($_SESSION['pseudo']) ?> (admin)</span>
        <a href="../FrontOffice/accueil.php">Voir le site</a>
        <a href="../FrontOffice/logout.php">Déconnexion</a>
    </div>
</aside>
<main class="admin-main">
    <h1 class="admin-title"><?= htmlspecialchars($titre ?? '') ?></h1>
    <?php if ($flash) { ?>
        <div class="flash flash-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php } ?>
