<?php
/**
 * view/front/safespace/exercice.php : détail d'un exercice + minuteur + bulle de respiration (Sirine).
 */
require_once __DIR__ . '/../../../config.php';
require_once __DIR__ . '/../../../model/Exercice.php';
requireLogin();

$exo = Exercice::find((int) ($_GET['id'] ?? 0));
if (!$exo) {
    flash('error', 'Exercice introuvable.');
    redirect('view/front/safespace/index.php');
}
$etapes = array_filter(explode("\n", $exo['instructions']));

$title   = $exo['nom_exercice'];
$scripts = ['safespace.js'];
require __DIR__ . '/../_header.php';
?>
<a class="back-link" href="<?= BASE_URL ?>/view/front/safespace/index.php">← Tous les exercices</a>

<section class="exo-detail">
    <div class="exo-info">
        <p class="eyebrow"><?= e($exo['nom_categorie']) ?> · <?= (int) $exo['duree'] ?> min ·
            <?= e(Exercice::NIVEAUX[$exo['niveau']]) ?></p>
        <h1><?= e($exo['nom_exercice']) ?></h1>
        <p class="muted"><?= e($exo['description']) ?></p>

        <?php if ($exo['image']): ?>
            <img class="exo-image" src="<?= BASE_URL ?>/assets/uploads/exercices/<?= e($exo['image']) ?>" alt="">
        <?php endif; ?>

        <h2>Étapes</h2>
        <ol class="steps">
            <?php foreach ($etapes as $etape): ?>
                <li><?= e($etape) ?></li>
            <?php endforeach; ?>
        </ol>
    </div>

    <div class="exo-player">
        <div class="breath" id="breath"><span id="breathText">Prêt(e) ?</span></div>
        <div class="timer" id="timer" data-minutes="<?= (int) $exo['duree'] ?>">
            <?= str_pad((string) (int) $exo['duree'], 2, '0', STR_PAD_LEFT) ?>:00
        </div>
        <div class="player-actions">
            <button type="button" class="btn" id="startBtn">Commencer</button>
            <button type="button" class="btn btn-ghost" id="resetBtn">Recommencer</button>
        </div>
        <p class="small muted" id="doneMsg" hidden>Bravo, vous avez pris <?= (int) $exo['duree'] ?> minutes pour vous. 🌿</p>
    </div>
</section>
<?php require __DIR__ . '/../_footer.php'; ?>
