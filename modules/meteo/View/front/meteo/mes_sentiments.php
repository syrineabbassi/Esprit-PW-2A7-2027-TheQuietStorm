<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<link rel="stylesheet" href="<?= e(url("assets/css/meteo.css")) ?>">
<nav class="subnav" aria-label="Mon catalogue">
<a href="<?= e(url("View/front/catalogue.php")) ?>">Mes sentiments</a>
<a href="<?= e(url("View/front/catalogue.php?action=cartes")) ?>">Mes cartes</a>
<a href="<?= e(url("View/front/meteo.php")) ?>">Mon carnet</a>
</nav>
<?php if (
    in_array($action, ["addSentiment", "editSentiment"], true)
): ?><section class="panel">
<h2><?= $action === "addSentiment"
    ? "Un mot pour mon ressenti"
    : "Modifier mon sentiment" ?></h2>
<form method="post" data-sentiment-form novalidate><?= csrfField() ?>
<?php
fieldInput("nom", "Nom du sentiment", $data["nom"], "text", true, 60);
areaInput(
    "description",
    "Ce que ce sentiment signifie pour moi",
    $data["description"],
    500
);
?><label class="confirm-check">
<input type="checkbox" name="actif" value="1" <?= $data["actif"]
    ? "checked"
    : "" ?>> Actif dans mon catalogue</label><?php if (
    $usage &&
    $usage["historiques"] > 0
): ?><p class="flash">Ce nom figure dans votre historique : il est protégé. La description peut être précisée.</p><?php endif; ?><p>Jusqu’à 8 sentiments personnels actifs. Les espaces superflus sont retirés et les doublons de nom sont refusés dans votre catalogue.</p>
<p data-form-error class="error" role="alert">
</p>
<button class="btn">Enregistrer mon sentiment</button>
</form>
</section>
<?php elseif (
    in_array($action, ["addCarte", "editCarte"], true)
): ?><section class="panel">
<h2><?= $action === "addCarte"
    ? "Une image pour mon sentiment"
    : "Modifier mon image" ?></h2><?php if (
    !$personal
): ?><p>Créez d’abord votre sentiment personnel.</p>
<a class="btn" href="<?= e(
    url("View/front/catalogue.php?action=addSentiment")
) ?>">Créer un sentiment</a><?php else: ?><form method="post" enctype="multipart/form-data" data-catalogue-form novalidate><?= csrfField() ?>
<?php
fieldInput("titre", "Titre de la carte", $data["titre"], "text", true, 100);
areaInput(
    "situation",
    "La situation que cette image représente",
    $data["situation"],
    500
);
?><label for="code_meteo">Type de météo</label>
<select id="code_meteo" name="code_meteo"><?php foreach (
    MeteoC::TYPES
    as $key => $label
): ?><option value="<?= e($key) ?>" <?= $data["code_meteo"] === $key
    ? "selected"
    : "" ?>><?= e($label) ?></option><?php endforeach; ?></select>
<label for="id_sentiment">Mon sentiment associé</label>
<select id="id_sentiment" name="id_sentiment">
<option value="">Choisir mon sentiment</option><?php foreach (
    $personal
    as $s
): ?><option value="<?= e($s["id_sentiment"]) ?>" <?= (int) $data[
    "id_sentiment"
] === (int) $s["id_sentiment"]
    ? "selected"
    : "" ?>><?= e($s["nom"]) ?>
<?= $s["actif"] ? "" : " (désactivé)" ?></option><?php endforeach; ?></select>
<label for="image">Photo facultative — JPG, PNG ou WEBP, 2 Mo maximum</label>
<input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
<img class="meteo-thumb" data-image-preview src="<?= e(
    url($data["image"])
) ?>" alt="Aperçu de la carte">
<label class="confirm-check">
<input type="checkbox" name="default_image" value="1"> Utiliser l’illustration météo par défaut</label>
<label class="confirm-check">
<input type="checkbox" name="actif" value="1" <?= $data["actif"]
    ? "checked"
    : "" ?>> Disponible dans mes choix</label>
<p data-form-error class="error" role="alert">
</p>
<button class="btn">Enregistrer ma carte</button>
</form><?php endif; ?></section>
<?php elseif ($action === "detail"): ?><section class="emotional-panel">
<p class="eyebrow"><?= $detail["owner_id"] === null
    ? "SENTIMENT DU CATALOGUE COMMUN"
    : "MON SENTIMENT PERSONNEL" ?></p>
<h2><?= e($detail["nom"]) ?></h2>
<p><?= e($detail["description"]) ?></p>
<div class="impact-grid">
<div>
<strong><?= e($resume["semaine"]) ?></strong>
<span>fois sur les 7 derniers jours</span>
</div>
<div>
<strong><?= e($resume["total"]) ?></strong>
<span>fois dans mon carnet</span>
</div>
<div>
<strong class="last-date"><?= e($resume["derniere"] ?? "—") ?></strong>
<span>dernier choix personnel</span>
</div>
</div><?php if ($detail["owner_id"] !== null): ?><div class="actions">
<a class="btn" href="<?= e(
    url("View/front/catalogue.php?action=editSentiment&id=" . $id)
) ?>">Modifier mon sentiment</a>
<a class="btn btn-ghost" href="<?= e(
    url("View/front/catalogue.php?action=addCarte&sentiment=" . $id)
) ?>">Lui associer une image</a>
</div><?php endif; ?><h3>Les images associées</h3>
<div class="meteo-cards"><?php foreach (
    $detailCards
    as $card
): ?><article class="panel">
<img class="meteo-thumb" src="<?= e(url($card["image"])) ?>" alt="<?= e(
    $card["titre"]
) ?>">
<h3><?= e($card["titre"]) ?></h3>
<p><?= e($card["situation"]) ?></p><?php if (
    $card["actif"] &&
    $card["sentiment_actif"]
): ?><a class="btn" href="<?= e(
    url(
        "View/front/meteo.php?action=choose&scenario=" .
            $card["id_scenario"] .
            "&edit=" .
            $todayId
    )
) ?>">Choisir cette image</a><?php else: ?><span class="state-pill is-muted">Indisponible pour un nouveau choix</span><?php endif; ?></article><?php endforeach; ?></div><?php if (
    !$detailCards
): ?><p>Ce sentiment n’a pas encore d’image. Il ne sera pas proposé dans le choix météo avant l’ajout d’une carte active.</p><?php endif; ?></section>
<?php elseif ($action === "cartes"): ?><div class="actions">
<a class="btn" href="<?= e(
    url("View/front/catalogue.php?action=addCarte")
) ?>">Ajouter ma carte météo</a>
</div>
<div class="meteo-cards"><?php foreach (
    $cards
    as $card
): ?><article class="panel">
<img class="meteo-thumb" src="<?= e(url($card["image"])) ?>" alt="<?= e(
    $card["titre"]
) ?>">
<h2><?= e($card["titre"]) ?></h2>
<p><?= e($card["sentiment_nom"]) ?> · <?= $card["actif"] &&
 $card["sentiment_actif"]
     ? "Disponible"
     : "Retirée des choix" ?></p>
<div class="actions">
<a class="btn btn-small" href="<?= e(
    url("View/front/catalogue.php?action=editCarte&id=" . $card["id_scenario"])
) ?>">Modifier</a>
<form method="post" data-confirm="Supprimer votre carte ?" action="<?= e(
    url("View/front/catalogue.php?action=deleteCarte")
) ?>"><?= csrfField() ?><input type="hidden" name="id" value="<?= e(
    $card["id_scenario"]
) ?>">
<button class="btn btn-danger btn-small">Supprimer</button>
</form>
</div>
</article><?php endforeach; ?></div><?php if (
    !$cards
): ?><p class="panel">Votre catalogue d’images est vide. Commencez par créer un sentiment puis une carte associée.</p><?php endif; ?>
<?php else: ?><section class="emotional-panel">
<h2>Mes mots, mes images</h2>
<p>Créez vos propres sentiments et associez-leur des cartes météo. Ils sont réservés à votre espace ; les choix communs restent disponibles. La gestion du catalogue est séparée du point du jour : après le choix d’une image, seule la note est modifiable.</p>
<p>
<strong><?= count(
    array_filter($personal, fn($s) => $s["actif"])
) ?> / 8</strong> sentiments personnels actifs</p>
<a class="btn" href="<?= e(
    url("View/front/catalogue.php?action=addSentiment")
) ?>">Ajouter mon sentiment</a>
</section>
<h2>Mon catalogue personnel</h2>
<div class="table-scroll">
<table>
<thead>
<tr>
<th>Sentiment</th>
<th>Description</th>
<th>Disponibilité</th>
<th>Actions</th>
</tr>
</thead>
<tbody><?php foreach ($personal as $s): ?><tr>
<td><?= e($s["nom"]) ?></td>
<td><?= e($s["description"]) ?></td>
<td><?= $s["actif"]
    ? ($s["cartes_actives"]
        ? "Prêt à choisir"
        : "À illustrer")
    : "Désactivé" ?></td>
<td>
<div class="actions">
<a href="<?= e(
    url("View/front/catalogue.php?action=detail&id=" . $s["id_sentiment"])
) ?>">Consulter</a>
<a href="<?= e(
    url(
        "View/front/catalogue.php?action=editSentiment&id=" . $s["id_sentiment"]
    )
) ?>">Modifier</a>
<form method="post" data-confirm="Supprimer votre sentiment ?" action="<?= e(
    url("View/front/catalogue.php?action=deleteSentiment")
) ?>"><?= csrfField() ?><input type="hidden" name="id" value="<?= e(
    $s["id_sentiment"]
) ?>">
<button class="btn btn-danger btn-small">Supprimer</button>
</form>
</div>
</td>
</tr><?php endforeach; ?>
<?php if (!$personal): ?><tr>
<td colspan="4">Aucun sentiment personnel pour le moment.</td>
</tr><?php endif; ?></tbody>
</table>
</div>
<h2>Les sentiments du catalogue commun</h2>
<div class="sentiment-grid"><?php foreach (
    $common
    as $s
): ?><article class="sentiment-card">
<h3><?= e($s["nom"]) ?></h3>
<p><?= e($s["description"]) ?></p>
<a href="<?= e(
    url("View/front/catalogue.php?action=detail&id=" . $s["id_sentiment"])
) ?>">Comprendre ce sentiment et voir mes repères →</a>
</article><?php endforeach; ?></div><?php endif; ?>
<script src="<?= e(url("assets/js/meteo.js")) ?>" defer>
</script>
