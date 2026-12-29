<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<p class="meteo-lead">Du <?= e($bilan['debut']) ?> au <?= e($bilan['fin']) ?> : les repères utilisent uniquement vos points enregistrés. Ils vous invitent à réfléchir à votre semaine et ne constituent pas un diagnostic.</p>
<div class="actions"><a class="btn" href="<?= e(url('View/front/meteo.php')) ?>">Mon carnet</a><a class="btn btn-ghost" href="<?= e(url('View/front/catalogue.php?action=cartes')) ?>">Gérer mes cartes météo</a></div>
<?php if (!$bilan['regles']): ?>
<section class="panel"><h2>Votre carnet se construit</h2><p>Aucun repère actif ne correspond encore à vos choix. Enregistrez un point météo pour commencer ; les statistiques habituelles restent disponibles dans votre carnet.</p></section>
<?php endif; ?>
<?php foreach ($bilan['regles'] as $regle): ?>
<section class="emotional-panel">
<p class="eyebrow"><?= $regle['declenche']?'REPÈRE DISPONIBLE':'EN OBSERVATION' ?></p>
<h2><?= e($regle['nom']) ?> · <?= e($regle['nombre']) ?> choix sur sept jours</h2>
<p>Ce repère apparaît à partir de <?= e($regle['seuil']) ?> choix du même sentiment. Les journées sans saisie ne sont pas comptées.</p>
<?php if ($regle['declenche']): ?>
<blockquote><?= e($regle['message']) ?></blockquote>
<?php if ($regle['cartes']): ?>
<h3>D’autres images pour explorer ce ressenti</h3><p>Les images disponibles les moins choisies cette semaine passent en premier. Votre image du jour est exclue de cette sélection.</p>
<div class="meteo-cards">
<?php foreach ($regle['cartes'] as $carte): ?>
<article class="panel"><img class="meteo-thumb" src="<?= e(url($carte['image'])) ?>" alt="<?= e($carte['titre']) ?>"><h3><?= e($carte['titre']) ?></h3><p><?= e($carte['situation']) ?></p><a class="btn" href="<?= e(url('View/front/meteo.php?action=choose&scenario='.$carte['id_scenario'].'&edit='.$bilan['pointDuJour'])) ?>">Découvrir cette image</a></article>
<?php endforeach; ?></div>
<?php else: ?><p>Aucune autre image disponible pour ce sentiment. Vous pouvez créer votre propre carte dans « Mes cartes météo ».</p><?php endif; ?>
<?php else: ?><p>Il manque <?= e((int)$regle['seuil']-$regle['nombre']) ?> choix dans cette période pour déclencher ce repère. Il n’y a aucun objectif à atteindre : choisissez toujours l’image qui vous correspond.</p><?php endif; ?>
</section>
<?php endforeach; ?>
