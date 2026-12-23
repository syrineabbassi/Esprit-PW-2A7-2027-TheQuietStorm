<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<p class="lead">Ateliers, conférences, groupes de parole… Ces événements sont rendus possibles par des sponsors engagés pour la santé mentale.</p>
<div class="cards">
    <?php foreach ($cards as $c): ?>
        <a class="card-event" href="<?= e(url('Controller/EvenementController.php?action=show&id=' . $c['id_evenement'])) ?>">
            <img src="<?= e(url(Evenement::image($c['type_evenement']))) ?>" alt="">
            <div>
                <p class="eyebrow"><?= e(Evenement::TYPES[$c['type_evenement']]) ?> · <?= e(date('d/m/Y H:i', strtotime($c['date_evenement']))) ?></p>
                <h2><?= e($c['titre']) ?></h2>
                <p><?= e($c['description']) ?></p>
                <p class="small">Avec le soutien de <strong><?= e($c['sponsor_nom']) ?></strong> · <?= e($c['places']) ?> places</p>
            </div>
        </a>
    <?php endforeach; ?>
</div>
<?php if (!$cards): ?><p class="panel">Aucun événement à venir pour le moment.</p><?php endif; ?>
<p><a class="btn" href="<?= e(url('Controller/EvenementController.php?action=add')) ?>">Proposer un événement</a></p>
