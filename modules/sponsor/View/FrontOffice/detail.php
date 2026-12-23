<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<section class="panel">
    <img class="hero-img" src="<?= e(url(Evenement::image($e['type_evenement']))) ?>" alt="">
    <p class="eyebrow"><?= e(Evenement::TYPES[$e['type_evenement']]) ?> ·
        <span class="badge badge-<?= e($e['statut']) ?>"><?= e(Evenement::STATUTS[$e['statut']]) ?></span></p>
    <h2><?= e($e['titre']) ?></h2>
    <p><?= e($e['description']) ?></p>
    <p><strong><?= e(date('d/m/Y à H:i', strtotime($e['date_evenement']))) ?></strong> · <?= e($e['lieu']) ?> · <?= e($e['places']) ?> places</p>
</section>
<section class="panel">
    <p class="eyebrow">Avec le soutien de</p>
    <h3><?= e($e['sponsor_nom']) ?></h3>
    <p><?= e($e['sponsor_description']) ?></p>
    <p class="small">Budget apporté : <?= e($e['budget']) ?> DT</p>
    <?php if ($e['sponsor_site']): ?>
        <p class="small"><a href="<?= e($e['sponsor_site']) ?>" target="_blank" rel="noopener noreferrer">Découvrir le sponsor</a></p>
    <?php endif; ?>
</section>
<p><a class="btn btn-ghost" href="<?= e(url('Controller/EvenementController.php')) ?>">← Retour au catalogue</a></p>
