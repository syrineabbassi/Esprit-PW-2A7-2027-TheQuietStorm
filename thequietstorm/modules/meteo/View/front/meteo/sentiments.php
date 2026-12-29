<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<p class="meteo-lead">Retrouvez les sentiments disponibles et le nombre de fois où vous les avez choisis. Pour gérer votre catalogue personnel, ouvrez « Mes sentiments ».</p>
<div class="table-scroll">
<table>
<thead>
<tr>
<th>Sentiment</th>
<th>Description</th>
<th>État</th>
<th>Mes choix</th>
<th>Repère</th>
</tr>
</thead>
<tbody>
<?php foreach ($lignes as $s): ?><tr class="<?= !empty($s["principal"]) ? "is-main" : "" ?>">
<td><?= e($s["nom"]) ?></td>
<td><?= e($s["description"]) ?></td>
<td><?= $s["actif"] ? "Actif" : "Désactivé" ?></td>
<td><?= e($s["mes_choix"]) ?></td>
<td><?= e($s["repere"]) ?></td>
</tr><?php endforeach; ?>
<?php if (!$lignes): ?><tr>
<td colspan="5">Aucun sentiment dans le catalogue.</td>
</tr><?php endif; ?>
</tbody>
</table>
</div>
<p class="small">Un sentiment est « le plus présent » seulement s’il a été choisi au moins deux fois, et plus souvent que tous les autres. Une égalité n’en désigne aucun. Un sentiment sans image reste dans la table, mais il n’apparaît pas dans le choix du jour.</p>
<p>
<a class="btn" href="<?= e(url("View/front/meteo.php")) ?>">Retour à mon carnet</a>
</p>
