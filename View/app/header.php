<?php
$me = currentUser();
$message = getFlash();
$back = str_starts_with($view, 'back/');
$espace = !$me ? 'auth' : ($back ? 'admin' : 'front');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Météo émotionnelle') ?> - The Quiet Storm</title>
  <link rel="stylesheet" href="<?= e(url('style.css?v=23')) ?>">
</head>
<body class="<?= e($espace) ?>">
<?php if ($back): ?>
  <?php include __DIR__ . '/../back/_nav.php'; ?>
<?php else: ?>
  <?php include __DIR__ . '/../front/_header.php'; ?>
<?php endif; ?>
<main class="container <?= $me ? 'qs-wide' : '' ?>">
<div class="card">
<h1><?= e($me ? $title : 'Connexion') ?></h1>
<?php if ($message): ?>
  <p class="flash <?= e($message['type']) ?>" role="status"><?= e($message['msg']) ?></p>
<?php endif; ?>
<?php if (!empty($errors)): ?>
  <div class="flash error" role="alert">
    <ul>
    <?php foreach ($errors as $error): ?>
      <li><?= e($error) ?></li>
    <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>
