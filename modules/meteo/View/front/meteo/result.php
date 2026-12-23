<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<link rel="stylesheet" href="<?= e(url("assets/css/meteo.css")) ?>">
<section class="panel">
<p class="eyebrow">MON POINT MÉTÉO · <?= e($result["jour"]) ?></p>
<h2><?= e($result["sentiment_nom"] ?? $result["humeur"]) ?></h2>
<?php if ($result["image"]): ?><img class="meteo-thumb" src="<?= e(
    url($result["image"])
) ?>" alt="<?= e($result["scenario_titre"]) ?>"><?php endif; ?>
<p><?= e($result["scenario_titre"] ?? "") ?></p>
<p><?= e($result["sentiment_description"] ?? "") ?></p>
<p>Intensité automatique : <?= e($result["intensite"]) ?> / 5</p>
<?php require __DIR__ . "/evolution.php"; ?><h3>Ma note personnelle</h3>
<p class="post-body"><?= e($result["note"] ?: "Aucune note ajoutée.") ?></p>
<div class="actions">
<a class="btn" href="<?= e(
    url("View/front/meteo.php?edit=" . $result["id_meteo"])
) ?>">Modifier mon point</a>
<a class="btn btn-ghost" href="<?= e(
    url("View/front/meteo.php")
) ?>">Mon historique</a>
</div>
</section>
<?php require __DIR__ . "/semaine.php"; ?>
