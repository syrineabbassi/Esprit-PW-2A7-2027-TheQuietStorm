<?php
// En-tête commun du front office. Variable attendue : $titre
// Style et menu de The Quiet Storm (assets/style.css + view/front/_header.php du projet)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'The Quiet Storm') ?> - The Quiet Storm</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css?v=4">
    <link rel="stylesheet" href="../../assets/css/safespace.css?v=<?= filemtime(__DIR__ . '/../../assets/css/safespace.css') ?>">
    <link rel="stylesheet" href="../../assets/css/integration.css?v=<?= filemtime(__DIR__ . '/../../assets/css/integration.css') ?>">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head>
<body class="<?= bodyClass('safespace') ?>">
<?php include __DIR__ . '/../../../../view/front/_header.php'; ?>
<div class="container qs-wide">
<?php showFlash(); ?>
<div class="card">
