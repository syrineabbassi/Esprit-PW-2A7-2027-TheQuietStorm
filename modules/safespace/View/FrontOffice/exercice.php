<?php
// Front office : détail d'un exercice + minuteur + bulle de respiration (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/ExerciceC.php';
exigerConnexion();

$exercice = (new ExerciceC())->getExercice((int) ($_GET['id'] ?? 0));
if (!$exercice) {
    setFlash('error', 'Exercice introuvable.');
    header('Location: safespace.php');
    exit;
}
$etapes = array_filter(array_map('trim', explode("\n", $exercice['instructions'])));
$categorie = mb_strtolower(trim($exercice['nom_categorie']), 'UTF-8');
$estRespiration = $categorie === 'respiration';
$classeIndice = $categorie === 'relaxation' ? 'relaxation' : ($categorie === 'méditation' ? 'meditation' : 'autre');

$titre = $exercice['nom_exercice'];
$scriptSafeSpace = true;
require __DIR__ . '/header.php';
?>
<a class="back-link" href="safespace.php">← Tous les exercices</a>

<section class="exo-detail">
    <div class="exo-info">
        <p class="eyebrow">
            <?= htmlspecialchars($exercice['nom_categorie']) ?> ·
            <?= (int) $exercice['duree'] ?> min ·
            <?= ExerciceC::NIVEAUX[$exercice['niveau']] ?>
        </p>
        <h1><?= htmlspecialchars($exercice['nom_exercice']) ?></h1>
        <p class="muted"><?= htmlspecialchars($exercice['description']) ?></p>

        <?php if ($exercice['image']) { ?>
            <img class="exo-image" src="../../assets/uploads/exercices/<?= htmlspecialchars($exercice['image']) ?>" alt="">
        <?php } ?>

        <h2>Étapes</h2>
        <ol class="steps" id="steps">
            <?php foreach ($etapes as $etape) { ?>
                <li><?= htmlspecialchars(trim($etape)) ?></li>
            <?php } ?>
        </ol>
    </div>

    <div class="exo-player">
        <?php if ($estRespiration) { ?>
            <div class="breath" id="breath"><span id="breathText">Prêt(e) ?</span></div>
        <?php } else { ?>
            <div class="exercise-cue cue-<?= htmlspecialchars($classeIndice) ?>" aria-live="polite">
                <span class="exercise-cue-icon" aria-hidden="true"><?= htmlspecialchars($exercice['icone'] ?: '🌿') ?></span>
            </div>
            <p class="step-label" id="stepLabel" aria-live="polite"></p>
        <?php } ?>
        <div class="timer" id="timer" data-minutes="<?= (int) $exercice['duree'] ?>"
             data-nom="<?= htmlspecialchars($exercice['nom_exercice']) ?>"
             data-intro="<?= htmlspecialchars($exercice['description']) ?>">
            <?= str_pad((string) (int) $exercice['duree'], 2, '0', STR_PAD_LEFT) ?>:00
        </div>
        <div class="player-actions">
            <button type="button" class="btn" id="startBtn">Commencer</button>
            <button type="button" class="btn btn-ghost" id="resetBtn">Recommencer</button>
        </div>
        <p class="small muted" id="doneMsg" hidden>Bravo, vous avez pris <?= (int) $exercice['duree'] ?> minutes pour vous. 🌿</p>

        <div class="voice-panel" id="voicePanel" hidden>
            <h3>🔊 Guide vocal</h3>
            <label class="voice-rate">Vitesse
                <select id="voiceRate">
                    <option value="0.6">Lente</option>
                    <option value="1" selected>Normale</option>
                    <option value="1.6">Rapide</option>
                </select>
            </label>
            <div class="voice-actions">
                <button type="button" class="btn btn-small" id="listenBtn">▶ Écouter les étapes</button>
                <button type="button" class="btn btn-ghost btn-small" id="voiceStopBtn">■ Stop</button>
            </div>
        </div>
    </div>
</section>
<?php require __DIR__ . '/footer.php'; ?>
