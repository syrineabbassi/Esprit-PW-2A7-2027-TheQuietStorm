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
    <h3>Inscription</h3>
    <p><?= e($confirmed) ?> / <?= e($e['places']) ?> places réservées · <?= e($waiting) ?> en attente</p>
    <?php if ($mine): ?>
        <p><strong><?= $mine === 'confirme' ? 'Votre place est confirmée.' : 'Vous êtes sur la liste d’attente.' ?></strong></p>
        <form method="post" data-confirm="Annuler votre inscription ?" action="<?= e(url('Controller/EvenementController.php?action=cancel')) ?>">
            <?= csrfField() ?><input type="hidden" name="id" value="<?= e($e['id_evenement']) ?>"><button class="btn btn-ghost">Annuler mon inscription</button>
        </form>
    <?php elseif ($open): ?>
        <form method="post" action="<?= e(url('Controller/EvenementController.php?action=register')) ?>">
            <?= csrfField() ?><input type="hidden" name="id" value="<?= e($e['id_evenement']) ?>"><button class="btn"><?= $confirmed < $e['places'] ? 'Réserver ma place' : 'Rejoindre la liste d’attente' ?></button>
        </form>
    <?php else: ?>
        <p>Les inscriptions sont fermées.</p>
    <?php endif; ?>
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
