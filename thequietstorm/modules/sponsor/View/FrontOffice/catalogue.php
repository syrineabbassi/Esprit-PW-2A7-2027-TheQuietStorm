<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<p class="lead">Ateliers, conférences, groupes de parole… Ces événements sont rendus possibles par des sponsors engagés pour la santé mentale.</p>
<form method="get" action="<?= e(url('Controller/EvenementController.php')) ?>" class="panel">
    <label for="q">Recherche</label><input id="q" type="text" name="q" value="<?= e($filters['q']) ?>">
    <label for="type">Type</label><select id="type" name="type"><option value="">Tous</option>
        <?php foreach (Evenement::TYPES as $k => $label): ?><option value="<?= e($k) ?>"<?= $filters['type'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
    </select>
    <label for="sponsor">Sponsor</label><select id="sponsor" name="sponsor"><option value="0">Tous</option>
        <?php foreach ($sponsorList as $s): ?><option value="<?= e($s['id_sponsor']) ?>"<?= $filters['sponsor'] === (int) $s['id_sponsor'] ? ' selected' : '' ?>><?= e($s['nom']) ?></option><?php endforeach; ?>
    </select>
    <label for="sort">Trier par</label><select id="sort" name="sort">
        <?php foreach (['date' => 'Date', 'titre' => 'Titre', 'places' => 'Capacité'] as $k => $label): ?><option value="<?= e($k) ?>"<?= $filters['sort'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
    </select>
    <button class="btn">Filtrer</button>
</form>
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
<?php if (!$cards): ?><p class="panel">Aucun événement ne correspond.</p><?php endif; ?>
<p><a class="btn" href="<?= e(url('Controller/EvenementController.php?action=add')) ?>">Proposer un événement</a></p>
