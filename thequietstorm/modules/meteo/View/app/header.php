<?php
if (!defined('TEAM_MODULE_RENDER')) {
    http_response_code(404);
    exit;
}

$message = getFlash();
$isMeteo = TEAM_MODULE === 'meteo';

$isModuleAdmin = $isMeteo
    ? str_starts_with($view, 'back/')
    : ($space ?? 'front') === 'back';

$moduleTitle = $isMeteo ? 'Météo émotionnelle' : 'Événements et sponsors';

if ($isMeteo) {
    $links = $isModuleAdmin ? [
        'View/back/meteo.php?action=admin' => 'Cartes météo',
        'View/back/sentiments.php' => 'Sentiments',
        'View/back/pilotage.php' => 'Pilotage des métiers'
    ] : [
        'View/front/meteo.php' => 'Ma météo',
        'View/front/meteo.php#ma-semaine' => 'Mes statistiques',
        'View/front/reperes.php' => 'Mes repères',
        'View/front/propositions.php' => 'Mes propositions',
        'View/front/meteo.php?action=sentiments' => 'Les sentiments',
        'View/front/catalogue.php' => 'Mes sentiments',
        'View/front/catalogue.php?action=cartes' => 'Mes cartes'
    ];
} else {
    $links = $isModuleAdmin ? [
        'Controller/EvenementController.php?space=back' => 'Événements',
        'Controller/SponsorController.php?space=back' => 'Sponsors'
    ] : [
        'Controller/EvenementController.php' => 'Catalogue',
        'Controller/EvenementController.php?action=mine' => 'Mes événements',
        'Controller/SponsorController.php' => 'Mes sponsors'
    ];
}
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? $moduleTitle) ?> | The Quiet Storm</title>

<?php if ($isMeteo): ?>
<link rel="stylesheet" href="<?= e(url('style.css')) ?>">
<?php else: ?>
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
<link rel="stylesheet" href="<?= e(url('assets/css/complete.css')) ?>">
<link rel="stylesheet" href="<?= e(url('assets/css/sponsor.css')) ?>">
<?php endif; ?>

<link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css?v=6">
<link rel="stylesheet" href="<?= e(url('assets/css/integration.css?v=1')) ?>">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/theme.css?v=12"><script src="<?= BASE_URL ?>/assets/theme.js?v=12" defer></script></head>

<body class="<?= $isModuleAdmin ? 'admin team-module' : e(bodyClass('home team-module')) ?>">

<?php
if ($isModuleAdmin) {
    include __DIR__ . '/../../../../view/back/_nav.php';
} else {
    include __DIR__ . '/../../../../view/front/_header.php';
}
?>

<nav class="module-menu">
    <strong><?= e($moduleTitle) ?></strong>
    <span>
        <?php foreach ($links as $path => $label): ?>
            <a href="<?= e(url($path)) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
    </span>
</nav>

<main class="container qs-wide"><div class="card">
<h1 class="module-title"><?= e($title ?? $moduleTitle) ?></h1>

<?php if ($message): ?>
<div class="flash <?= e($message['type']) ?>">
    <?= e($message['msg']) ?>
</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
<div class="flash error">
    <ul>
    <?php foreach ($errors as $error): ?>
        <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>