<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<div class="actions"><a class="btn" href="<?= e(url('View/front/catalogue.php?action=addCarte')) ?>">Ajouter ma météo</a><a class="btn btn-ghost" href="<?= e(url('View/front/catalogue.php?action=cartes')) ?>">Modifier / supprimer mes météos</a><a class="btn btn-ghost" href="<?= e(url('View/front/reperes.php')) ?>">Mes repères personnalisés</a></div>
<section class="emotional-hero">
<div>
<p class="eyebrow">UN INSTANT POUR VOUS</p>
<h2>Quelle image décrit votre journée ?</h2>
<p>Choisissez l’image qui vous parle. Votre carnet garde la trace de vos sentiments et vous aide à observer leur évolution.</p><?php if (
    !empty($reprise)
): ?><div class="reprise-note">
<strong><?= e($reprise["title"]) ?></strong>
<p><?= e($reprise["text"]) ?></p>
</div><?php endif; ?><a href="<?= e(url("View/front/meteo.php?action=sentiments")) ?>" class="text-link">Découvrir les sentiments</a> <a href="#ma-semaine" class="text-link">Voir mes statistiques par sentiment ↓</a>
</div>
<aside class="today-card">
<span class="eyebrow">AUJOURD’HUI</span><?php if ($todayEntry): ?><h3><?= e($todayEntry["sentiment_nom"] ?? $todayEntry["humeur"]) ?></h3>
<p>Votre point du jour est enregistré. Vous pouvez le modifier sans créer de doublon.</p>
<a class="btn" href="<?= e(url("View/front/meteo.php?edit=" . $todayEntry["id_meteo"])) ?>">Modifier mon point du jour</a><?php else: ?><h3>Votre météo du jour</h3>
<p>Un point par jour, un espace pour votre note. Commencez avec une image.</p><?php endif; ?></aside>
</section>
<ol class="meteo-steps" aria-label="Les étapes">
<li class="<?= !$scenario ? "current" : "" ?>">01 · Je choisis une météo</li>
<li class="<?= $scenario ? "current" : "" ?>">02 · Je découvre mon sentiment</li>
<li>03 · Mon point est enregistré</li>
</ol>
<?php if ($scenario): ?>
<div class="meteo-confirm">
<aside class="panel">
<img class="meteo-hero" src="<?= e(url($scenario["image"])) ?>" alt="<?= e($scenario["titre"]) ?>">
<p class="eyebrow"><?= e(MeteoC::TYPES[$scenario["code_meteo"]]) ?></p>
<h2><?= e($scenario["titre"]) ?></h2>
<p><?= e($scenario["situation"]) ?></p>
<p>Sentiment associé : <strong><?= e($scenario["sentiment_nom"]) ?></strong>.</p>
<a href="<?= e(url("View/front/meteo.php" . ($id ? "?edit=" . $id . "&reset=1" : ""))) ?>">Choisir une autre image</a>
</aside>
<section class="panel"><?php if ($evolution) {
    require __DIR__ . "/evolution.php";
} ?><h2>Le sentiment associé à votre image</h2>
<p class="muted">La date, le sentiment et l’intensité sont automatiques. Vous pouvez seulement ajouter une note. Pour recommencer, cliquez sur « Choisir une autre image ».</p>
<form method="post" data-meteo-form action="<?= e(url("View/front/meteo.php?action=save")) ?>"><?= csrfField() ?><input type="hidden" name="id" value="<?= e($id) ?>">
<input type="hidden" name="id_scenario" value="<?= e($scenario["id_scenario"]) ?>">
<div class="panel">
<p class="eyebrow">Mon sentiment</p>
<h3><?= e($scenario["sentiment_nom"]) ?></h3>
<?php $description = trim($scenario["sentiment_description"]); ?>
<?php if ($description !== "" && !str_ends_with($description, "?")): ?>
<p><?= e($description) ?></p>
<?php endif; ?>
<p id="question-note"><strong><?= e(QuestionMeteo::pour($scenario["sentiment_nom"], $description)) ?></strong></p>
</div>
<div class="grid">
<div>
<p>Date du point météo</p>
<strong><?= e($data["jour"]) ?></strong>
</div>
<div>
<p>Intensité automatique</p>
<strong><?= e($data["intensite"]) ?> / 5</strong>
</div>
</div>

<?php areaInput(
    "note",
    "Une note pour vous (facultatif, 10 à 2 000 caractères)",
    $data["note"],
    2000,
    false
); ?><small class="muted" data-counter>0 / 2 000 caractères</small>
<p class="error" data-form-error role="alert">
</p>
<button class="btn">Enregistrer mon point météo</button>
</form>
</section>
</div>
<?php else: ?>
<?php if (
    $todayEntry &&
    !$id
): ?><p class="flash">Vous avez déjà un point aujourd’hui. Choisir une image ci-dessous vous permettra de remplacer ce point ; votre historique gardera une seule entrée pour cette date.</p><?php endif; ?>
<?php if ($id): ?><p class="flash">Modification de votre point du <?= e($data["jour"]) ?>. Choisissez la carte à lui associer.</p><?php endif; ?>
<div class="meteo-cards"><?php foreach (
    $cards
    as $card
): ?><a class="meteo-card" href="<?= e(url("View/front/meteo.php?" . http_build_query([ "action" => "choose", "scenario" => $card["id_scenario"], "edit" => $id ?: $todayEntry["id_meteo"] ?? 0 ]))) ?>">
<img src="<?= e(url($card["image"])) ?>" alt="<?= e($card["titre"]) ?>">
<div>
<p class="eyebrow"><?= e(MeteoC::TYPES[$card["code_meteo"]]) ?></p>
<h2><?= e($card["titre"]) ?></h2>
<p><?= e($card["situation"]) ?></p>
<span class="meteo-cta">Cette image me parle →</span>
<span class="card-feeling"><?= e($card["sentiment_nom"]) ?></span>
</div>
</a><?php endforeach; ?></div>
<?php if (
    !$cards
): ?><p class="panel">Aucune carte n’est disponible pour le moment. Revenez après la configuration du catalogue par l’administration.</p><?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . "/semaine.php"; ?>
<section class="meteo-history">
<h2>Mon historique privé</h2>
<p class="muted">Un point par jour. Vous seul pouvez consulter, modifier ou supprimer vos notes.</p><?php if (
    !$entries
): ?><p>Aucun point enregistré. Commencez avec une image ci-dessus.</p><?php endif; ?>
<?php foreach ($entries as $entry): ?><article class="panel">
<p class="eyebrow"><?= e($entry["jour"]) ?></p>
<h3><?= e($entry["sentiment_nom"] ?? "Ancien point météo") ?> · <?= e($entry["intensite"]) ?>/5</h3>
<p><?= e($entry["scenario_titre"] ?? $entry["humeur"]) ?></p>
<p class="post-body"><?= e($entry["note"]) ?></p>
<div class="actions">
<a class="btn" href="<?= e(url("View/front/meteo.php?action=result&id=" . $entry["id_meteo"])) ?>">Consulter</a>
<a class="btn btn-ghost" href="<?= e(url("View/front/meteo.php?edit=" . $entry["id_meteo"])) ?>">Modifier</a>
<form method="post" data-confirm="Supprimer ce point météo ?" action="<?= e(url("View/front/meteo.php?action=delete")) ?>"><?= csrfField() ?><input type="hidden" name="id" value="<?= e($entry["id_meteo"]) ?>">
<button class="btn btn-danger">Supprimer</button>
</form>
</div>
</article><?php endforeach; ?></section>
<script src="<?= e(url("assets/js/meteo.js")) ?>" defer>
</script>
