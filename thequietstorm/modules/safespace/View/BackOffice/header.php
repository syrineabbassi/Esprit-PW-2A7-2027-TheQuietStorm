<?php
// En-tête + menu du back office. Variables attendues : $titre, $page
// Style et menu admin de The Quiet Storm (assets/style.css + view/back/_nav.php du projet)
$page = $page ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'Administration') ?> - Administration</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
    <link rel="stylesheet" href="../../assets/css/safespace.css?v=<?= filemtime(__DIR__ . '/../../assets/css/safespace.css') ?>">
    <link rel="stylesheet" href="../../assets/css/integration.css?v=<?= filemtime(__DIR__ . '/../../assets/css/integration.css') ?>">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head>
<body class="admin safespace">
<?php include __DIR__ . '/../../../../view/back/_nav.php'; ?>
<div class="container qs-wide">
    <div class="module-tabs">
        <a class="<?= $page === 'categories' ? 'active' : '' ?>" href="categorieList.php">Catégories</a>
        <a class="<?= $page === 'exercices' ? 'active' : '' ?>" href="exerciceList.php">Exercices</a>
    </div>
    <h1 class="admin-title"><?= htmlspecialchars($titre ?? '') ?></h1>
    <?php showFlash(); ?>
