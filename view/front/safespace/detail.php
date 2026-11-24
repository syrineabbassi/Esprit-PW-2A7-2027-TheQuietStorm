<?php
/**
 * view/front/safespace/detail.php : détail d'un exercice + minuteur + bulle de respiration (Sirine).
 * Attend : $exercice (ExerciceModel)
 */
$etapes = array_filter(explode("\n", $exercice->getInstructions()));
ob_start();
?>
<a class="back-link" href="index.php?action=safespace">← Tous les exercices</a>

<section class="exo-detail">
    <div class="exo-info">
        <p class="eyebrow">
            <?= htmlspecialchars($exercice->getNomCategorie(), ENT_QUOTES, 'UTF-8') ?> ·
            <?= $exercice->getDuree() ?> min ·
            <?= ExerciceModel::NIVEAUX[$exercice->getNiveau()] ?>
        </p>
        <h1><?= htmlspecialchars($exercice->getNomExercice(), ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="muted"><?= htmlspecialchars($exercice->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>

        <?php if ($exercice->getImage()): ?>
            <img class="exo-image" src="assets/uploads/exercices/<?= htmlspecialchars($exercice->getImage(), ENT_QUOTES, 'UTF-8') ?>" alt="">
        <?php endif; ?>

        <h2>Étapes</h2>
        <ol class="steps">
            <?php foreach ($etapes as $etape): ?>
                <li><?= htmlspecialchars($etape, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ol>
    </div>

    <div class="exo-player">
        <div class="breath" id="breath"><span id="breathText">Prêt(e) ?</span></div>
        <div class="timer" id="timer" data-minutes="<?= $exercice->getDuree() ?>">
            <?= str_pad((string) $exercice->getDuree(), 2, '0', STR_PAD_LEFT) ?>:00
        </div>
        <div class="player-actions">
            <button type="button" class="btn" id="startBtn">Commencer</button>
            <button type="button" class="btn btn-ghost" id="resetBtn">Recommencer</button>
        </div>
        <p class="small muted" id="doneMsg" hidden>Bravo, vous avez pris <?= $exercice->getDuree() ?> minutes pour vous. 🌿</p>
    </div>
</section>
<?php
$content = ob_get_clean();
$title   = $exercice->getNomExercice();
$scripts = ['safespace.js'];
require __DIR__ . '/../layout.php';
