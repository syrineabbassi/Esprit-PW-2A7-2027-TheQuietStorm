<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<section class="emotional-insight" aria-label="Évolution de mon sentiment">
<p class="eyebrow"><?= $action === "result"
    ? "MON FIL ÉMOTIONNEL"
    : "CE CHOIX DANS MON PARCOURS" ?></p>
<h3><?= e($evolution["title"]) ?></h3>
<p><?= e($evolution["text"]) ?></p><?php if (
    $action !== "result"
): ?><small>Ce repère sera enregistré seulement après validation de votre point.</small><?php endif; ?></section>
