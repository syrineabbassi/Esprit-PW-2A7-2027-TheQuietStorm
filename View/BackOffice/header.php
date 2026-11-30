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
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css') ?>">
    <link rel="stylesheet" href="../../assets/css/safespace.css">
</head>
<body class="back">
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="logo">THE QUIET <span>STORM</span></div>
    </div>
    <nav>
        <a class="<?= $page === 'dashboard' ? 'active' : '' ?>" href="dashboard.php">Tableau de bord</a>
        <a class="<?= $page === 'loginLog' ? 'active' : '' ?>" href="loginLog.php">Journal des connexions</a>
        <p class="nav-title">5 min Safe Space</p>
        <a class="<?= $page === 'categories' ? 'active' : '' ?>" href="categorieList.php">Catégories</a>
        <a class="<?= $page === 'exercices' ? 'active' : '' ?>" href="exerciceList.php">Exercices</a>
    </nav>
    <div class="sidebar-bottom">
        <a href="../FrontOffice/accueil.php">Voir le site</a>
        <a href="../FrontOffice/logout.php">Déconnexion</a>
    </div>
</aside>
<main class="admin-main<?= $page === 'dashboard' ? ' dashboard-main' : '' ?>">
    <h1 class="admin-title"><?= htmlspecialchars($titre ?? '') ?></h1>
    <?php if ($flash) { ?>
        <div class="flash flash-<?= htmlspecialchars($flash['type']) ?>"><?= htmlspecialchars($flash['msg']) ?></div>
    <?php } ?>
