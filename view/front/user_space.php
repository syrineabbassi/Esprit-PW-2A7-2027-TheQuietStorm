<?php
/**
 * view/front/user_space.php : accueil du front office (utilisateur connecté).
 * Attend : $me
 */
ob_start();
?>
<section class="hero">
    <p class="eyebrow">BONJOUR, ET BIENVENUE</p>
    <h1>Aujourd’hui, comment allez-vous, <?= htmlspecialchars($me['pseudo'], ENT_QUOTES, 'UTF-8') ?> ?</h1>
    <p class="muted">Un espace pour écouter ce que vous ressentez, comprendre et avancer.</p>
    <a class="btn" href="index.php?action=safespace">Prendre 5 minutes pour moi</a>
</section>
<?php
$content = ob_get_clean();
$title   = 'Accueil';
require __DIR__ . '/layout.php';
