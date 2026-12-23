<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<link rel="stylesheet" href="<?= e(url("assets/css/meteo.css")) ?>">
<div class="actions">
<a class="btn" href="<?= e(
    url("View/back/meteo.php?action=addScenario")
) ?>">Ajouter une carte météo</a>
<a class="btn btn-ghost" href="<?= e(
    url("View/back/sentiments.php")
) ?>">Gérer les sentiments</a>
<a class="btn btn-ghost" href="<?= e(
    url("View/front/meteo.php")
) ?>">Voir le Front Office</a>
</div>
<?php if (
    in_array($action, ["addScenario", "editScenario"], true)
): ?><section class="panel">
<h2><?= $action === "addScenario"
    ? "Nouvelle carte météo"
    : "Modifier la carte météo" ?></h2>
<form method="post" enctype="multipart/form-data" data-catalogue-form><?= csrfField() ?>
<?php fieldInput(
    "titre",
    "Titre",
    $data["titre"],
    "text",
    true,
    100
); ?><label for="code_meteo">Météo</label>
<select id="code_meteo" name="code_meteo" required><?php foreach (
    MeteoC::TYPES
    as $key => $label
): ?><option value="<?= e($key) ?>" <?= $data["code_meteo"] === $key
    ? "selected"
    : "" ?>><?= e(
    $label
) ?></option><?php endforeach; ?></select><?php areaInput(
    "situation",
    "Situation proposée",
    $data["situation"],
    500
); ?><label for="id_sentiment">Sentiment associé</label>
<select id="id_sentiment" name="id_sentiment" required>
<option value="">Choisir un sentiment</option><?php foreach (
    $sentiments
    as $s
): ?><option value="<?= e($s["id_sentiment"]) ?>" <?= (int) $data[
    "id_sentiment"
] === (int) $s["id_sentiment"]
    ? "selected"
    : "" ?>><?= e($s["nom"]) ?>
<?= $s["actif"] ? "" : " (désactivé)" ?></option><?php endforeach; ?></select>
<label for="image">Votre photo (JPG, PNG, WEBP, 2 Mo maximum)</label>
<input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp">
<p class="small">Sans photo, une illustration météo locale est utilisée. La photo n’est jamais analysée automatiquement.</p>
<img class="meteo-thumb" src="<?= e(
    url($data["image"])
) ?>" alt="Image actuelle" data-image-preview>
<label class="confirm-check">
<input type="checkbox" name="default_image" value="1"> Revenir à l’illustration météo par défaut</label>
<label class="confirm-check">
<input type="checkbox" name="actif" value="1" <?= $data["actif"]
    ? "checked"
    : "" ?>> Visible dans le Front Office</label>
<p class="error" data-form-error role="alert">
</p>
<button class="btn">Enregistrer la carte</button>
</form>
</section><?php endif; ?>
<h2>Catalogue des cartes météo</h2>
<div class="table-scroll">
<table>
<thead>
<tr>
<th>Image</th>
<th>Carte / situation</th>
<th>Sentiment lié</th>
<th>État</th>
<th>Actions</th>
</tr>
</thead>
<tbody><?php foreach ($rows as $row): ?><tr>
<td>
<img class="meteo-thumb" src="<?= e(url($row["image"])) ?>" alt="<?= e(
    $row["titre"]
) ?>">
</td>
<td>
<strong><?= e($row["titre"]) ?></strong>
<br><?= e($row["situation"]) ?></td>
<td><?= e($row["sentiment_nom"]) ?></td>
<td><?= $row["actif"] ? "Active" : "Désactivée" ?></td>
<td>
<div class="actions">
<a class="btn btn-small" href="<?= e(
    url("View/back/meteo.php?action=editScenario&id=" . $row["id_scenario"])
) ?>">Modifier</a>
<form method="post" data-confirm="Supprimer cette carte météo ?" action="<?= e(
    url("View/back/meteo.php?action=deleteScenario")
) ?>"><?= csrfField() ?><input type="hidden" name="id" value="<?= e(
    $row["id_scenario"]
) ?>">
<button class="btn btn-small btn-danger">Supprimer</button>
</form>
</div>
</td>
</tr><?php endforeach; ?>
<?php if (!$rows): ?><tr>
<td colspan="5">Aucune carte.</td>
</tr><?php endif; ?></tbody>
</table>
</div>
<section class="panel">
<h2>Utilisation du module</h2>
<p><?= e($stats["total"]) ?> points enregistrés par <?= e(
     $stats["participants"]
 ) ?> membres sur <?= e($stats["jours"]) ?> jours.</p>
<p class="muted">L’administration gère les images et sentiments ; elle ne consulte pas les notes et émotions individuelles.</p>
</section>
<script src="<?= e(url("assets/js/meteo.js")) ?>" defer>
</script>
