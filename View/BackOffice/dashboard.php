<?php
// Tableau de bord admin
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/UserC.php';
require_once __DIR__ . '/../../Controller/ExerciceC.php';
exigerAdmin();

$userC    = new UserC();
$stats    = $userC->statsConnexions();
$nbLocked = count($userC->listeComptesVerrouilles());
$nbExos   = (new ExerciceC())->nombreExercices();

$titre = 'Tableau de bord';
$page  = 'dashboard';
require __DIR__ . '/header.php';
?>
<div class="dashboard-overview">
    <div class="stats-grid">
        <div class="stat-card"><div class="label">Connexions aujourd’hui</div><div class="value"><?= (int) $stats['total'] ?></div></div>
        <div class="stat-card"><div class="label">Réussies</div><div class="value ok"><?= (int) $stats['reussies'] ?></div></div>
        <div class="stat-card"><div class="label">Échouées</div><div class="value ko"><?= (int) $stats['echouees'] ?></div></div>
        <div class="stat-card"><div class="label">Comptes verrouillés</div><div class="value ko"><?= $nbLocked ?></div></div>
        <div class="stat-card"><div class="label">Exercices Safe Space</div><div class="value"><?= $nbExos ?></div></div>
    </div>
</div>
<?php require __DIR__ . '/footer.php'; ?>
