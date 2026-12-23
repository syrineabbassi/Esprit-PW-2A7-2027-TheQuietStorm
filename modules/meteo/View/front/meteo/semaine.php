<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<section id="ma-semaine" class="emotional-panel week-panel" aria-labelledby="week-title">
<div class="week-heading">
<div>
<p class="eyebrow">MON CARNET · LES 7 DERNIERS JOURS</p>
<h2 id="week-title">Combien de fois ai-je choisi chaque sentiment ?</h2>
<p>Du <?= e($bilan["start"]) ?> au <?= e($bilan["end"]) ?> · <?= e(
     $bilan["total"]
 ) ?> jour(s) renseigné(s) sur 7.</p>
</div>
<div class="week-total">
<strong><?= e($bilan["total"]) ?></strong>
<span>point(s) cette semaine</span>
</div>
</div>
<?php if (
    !$bilan["total"]
): ?><p class="empty-note">Votre premier choix fera apparaître vos statistiques. Les jours sans point ne sont pas comptés comme un sentiment.</p><?php endif; ?>
<div class="feeling-bars"><?php foreach (
    $bilan["feelings"]
    as $feeling
): ?><div class="feeling-row" data-sentiment="<?= e(
    $feeling["nom"]
) ?>" data-count="<?= e($feeling["count"]) ?>">
<div class="feeling-label">
<strong><?= e($feeling["nom"]) ?></strong>
<span><?= e($feeling["count"]) ?> fois · <?= e($feeling["percent"]) ?> %</span>
</div>
<meter min="0" max="<?= max(1, $bilan["total"]) ?>" value="<?= e(
    $feeling["count"]
) ?>" aria-label="<?= e(
    $feeling["nom"] .
        " : " .
        $feeling["count"] .
        " fois sur " .
        $bilan["total"] .
        " points"
) ?>"><?= e($feeling["percent"]) ?> %</meter>
</div><?php endforeach; ?></div>
<p class="small">Les pourcentages portent sur vos points enregistrés, pas sur les jours manquants. Les anciens sentiments restent comptés même s’ils ont été retirés du catalogue.</p>
<div class="week-strip" aria-label="Mes sept derniers jours"><?php foreach (
    $bilan["days"]
    as $day
): ?><div class="week-day <?= $day["entry"] ? "has-entry" : "" ?>">
<span><?= e(date("d/m", strtotime($day["date"]))) ?></span><?php if (
    $day["entry"]
): ?><img src="<?= e(
    url("assets/img/meteo/" . $day["entry"]["humeur"] . ".svg")
) ?>" alt="">
<strong><?= e(
    $day["entry"]["sentiment_nom"] ?? "Ancien point"
) ?></strong><?php else: ?><span class="day-empty">—</span>
<small>Pas de point</small><?php endif; ?></div><?php endforeach; ?></div>
<?php if ($bilan["badge"]): ?><p class="regularity">
<strong><?= e($bilan["badge"]) ?></strong> · <?= e(
    $bilan["streak"]
) ?> jours consécutifs dans cette période.</p><?php endif; ?>
<div class="compare-block" id="semaine-contre-semaine">
<h3>Cette semaine et la précédente</h3>
<p class="small">Du <?= e($comparaison["precedente"]["start"]) ?> au <?= e(
     $comparaison["precedente"]["end"]
 ) ?> · <?= e($comparaison["precedente"]["total"]) ?> point(s), puis du <?= e(
     $comparaison["courant"]["start"]
 ) ?> au <?= e($comparaison["courant"]["end"]) ?> · <?= e(
     $comparaison["courant"]["total"]
 ) ?> point(s). L’écart est un nombre, pas une appréciation.</p>
<?php if (
    !$comparaison["lignes"]
): ?><p class="empty-note">La comparaison apparaîtra dès qu’un sentiment aura été choisi sur l’une de ces deux semaines.</p><?php else: ?><ul class="compare-list"><?php foreach (
    $comparaison["lignes"]
    as $ligne
): ?><li>
<span><?= e($ligne["phrase"]) ?></span>
<span class="compare-delta">écart <?= e(
    $ligne["delta"] > 0 ? "+" . $ligne["delta"] : $ligne["delta"]
) ?></span>
</li><?php endforeach; ?></ul><?php endif; ?></div>
<div class="transition-block" id="passages">
<h3>Passages d’un jour à l’autre</h3>
<p class="small">Seuls les jours qui se suivent sont comptés. Un jour sans point ne fabrique pas de passage, et aucune phrase n’est affichée tant qu’il n’y a pas assez de points.</p>
<?php if (
    !$transitions["assez"]
): ?><p class="empty-note">Il faut au moins <?= e(
    TransitionMeteo::MINIMUM_POINTS
) ?> points et <?= e(
     TransitionMeteo::MINIMUM_LIENS
 ) ?> jours consécutifs avant d’afficher un passage. Pour l’instant : <?= e(
     $transitions["points"]
 ) ?> point(s), <?= e($transitions["liens"]) ?> passage(s).</p><?php else: ?>
<?php if (
    $transitions["phrases"]
): ?><div class="transition-phrases"><?php foreach (
    $transitions["phrases"]
    as $phrase
): ?><p><?= e(
    $phrase
) ?></p><?php endforeach; ?></div><?php else: ?><p class="empty-note">Les passages existent, mais aucun sentiment ne revient assez souvent après un autre pour qu’une phrase soit affichée.</p><?php endif; ?><ul class="compare-list"><?php foreach (
    $transitions["paires"]
    as $paire
): ?><li>
<span>Après <?= e($paire["de"]) ?> → <?= e($paire["vers"]) ?></span>
<span><?= e($paire["fois"]) ?> fois</span>
</li><?php endforeach; ?></ul><?php endif; ?></div>
</section>
