<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<link rel="stylesheet" href="<?= e(url("assets/css/meteo.css")) ?>">
<p class="meteo-lead">Un sentiment peut porter plusieurs images. Faites évoluer le catalogue tout en préservant les choix déjà enregistrés.</p>
<div class="actions">
<a class="btn" href="<?= e(
    url("View/back/sentiments.php?action=add")
) ?>">Ajouter un sentiment</a>
<a class="btn btn-ghost" href="<?= e(
    url("View/back/meteo.php?action=admin")
) ?>">Gérer les cartes météo</a>
</div>
<?php if ($action === "replace"): ?><section class="emotional-panel">
<p class="eyebrow">FAIRE ÉVOLUER LE CATALOGUE</p>
<h2>Remplacer « <?= e($data["nom"]) ?> »</h2>
<div class="impact-grid">
<div>
<strong><?= e($usage["cartes"]) ?></strong>
<span>carte(s) seront transférées</span>
</div>
<div>
<strong><?= e($usage["cartes_actives"]) ?></strong>
<span>carte(s) resteront visibles</span>
</div>
<div>
<strong><?= e($usage["historiques"]) ?></strong>
<span>ancien(s) point(s) conservé(s)</span>
</div>
</div>
<p>L’ancien sentiment sera désactivé. Ses images porteront le nouveau sentiment pour les prochains choix. Les anciens points garderont leur sentiment d’origine.</p>
<form method="post">
<label for="target">Sentiment actif de remplacement</label>
<select id="target" name="target" required>
<option value="">Choisir le successeur</option><?php foreach (
    $sentiments
    as $s
): ?>
<?php if (
    $s["actif"] &&
    (int) $s["id_sentiment"] !== $id &&
    $s["owner_id"] === $data["owner_id"]
): ?><option value="<?= e($s["id_sentiment"]) ?>" <?= $target ===
(int) $s["id_sentiment"]
    ? "selected"
    : "" ?>><?= e($s["nom"]) ?></option><?php endif; ?>
<?php endforeach; ?></select><?= csrfField() ?>
<label class="confirm-check">
<input type="checkbox" name="confirm_replace" value="1" required> Je confirme le transfert des cartes et la conservation des anciens historiques.</label>
<button class="btn">Remplacer et conserver les historiques</button> <a href="<?= e(
    url("View/back/sentiments.php")
) ?>">Annuler</a>
</form>
</section>
<?php elseif (
    in_array($action, ["add", "edit"], true)
): ?><section class="panel">
<h2><?= $action === "add"
    ? "Nouveau sentiment"
    : "Modifier le sentiment" ?></h2>
<?php if (
    $usage &&
    $usage["historiques"] > 0
): ?><p class="flash">Ce nom est présent dans <?= e(
    $usage["historiques"]
) ?> ancien(s) point(s) : il est protégé. Pour changer de sens, créez un sentiment puis utilisez « Remplacer ».</p><?php endif; ?>
<form method="post" data-sentiment-form><?= csrfField() ?><label for="nom">Nom du sentiment</label>
<input id="nom" name="nom" value="<?= e(
    $data["nom"]
) ?>" required minlength="2" maxlength="60" <?= $usage &&
$usage["historiques"] > 0
    ? "readonly"
    : "" ?>><?php areaInput(
    "description",
    "Description en langage simple",
    $data["description"],
    500
); ?><label class="confirm-check">
<input type="checkbox" name="actif" value="1" <?= $data["actif"]
    ? "checked"
    : "" ?>> Proposer ce sentiment aux utilisateurs</label>
<p class="small">Un sentiment portant des cartes visibles doit rester actif ou être remplacé.</p>
<p class="error" data-form-error role="alert">
</p>
<button class="btn">Enregistrer</button>
</form>
</section><?php endif; ?>
<div class="table-scroll">
<table>
<thead>
<tr>
<th>Sentiment</th>
<th>Description</th>
<th>Catalogue</th>
<th>État</th>
<th>Utilisation</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($sentiments as $s): ?><tr>
<td><?= e($s["nom"]) ?></td>
<td><?= e($s["description"]) ?></td>
<td><?= $s["owner_id"] === null
    ? "Commun"
    : "Personnel #" . e($s["owner_id"]) ?></td>
<td><?= $s["actif"] ? "Actif" : "Désactivé" ?></td>
<td><?= e($s["cartes"]) ?> image(s) · <?= e($s["historiques"]) ?> point(s)</td>
<td>
<div class="actions">
<a href="<?= e(
    url("View/back/sentiments.php?action=edit&id=" . $s["id_sentiment"])
) ?>">Modifier</a>
<a href="<?= e(
    url("View/back/sentiments.php?action=replace&id=" . $s["id_sentiment"])
) ?>">Remplacer</a>
<form method="post" data-confirm="Supprimer ce sentiment inutilisé ?" action="<?= e(
    url("View/back/sentiments.php?action=delete")
) ?>"><?= csrfField() ?><input type="hidden" name="id" value="<?= e(
    $s["id_sentiment"]
) ?>">
<button class="btn btn-small btn-danger" <?= $s["cartes"] || $s["historiques"]
    ? "disabled"
    : "" ?>>Supprimer</button>
</form>
</div>
</td>
</tr><?php endforeach; ?></tbody>
</table>
</div>
<script src="<?= e(url("assets/js/meteo.js")) ?>" defer>
</script>
