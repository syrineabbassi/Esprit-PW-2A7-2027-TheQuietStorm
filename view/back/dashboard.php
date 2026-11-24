<?php
/**
 * view/back/dashboard.php : tableau de bord admin.
 * Responsable : Fatma (version de départ pour pouvoir tester).
 */
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../model/LoginLog.php';
require_once __DIR__ . '/../../model/Exercice.php';
requireAdmin();

$stats  = LoginLog::stats();
$nbExos = Exercice::count();
$title  = 'Tableau de bord';
$active = 'dashboard';
require __DIR__ . '/_nav.php';
?>
<div class="stats-grid">
    <div class="stat-card"><div class="label">Connexions aujourd’hui</div><div class="value"><?= (int) $stats['total'] ?></div></div>
    <div class="stat-card"><div class="label">Réussies</div><div class="value ok"><?= (int) $stats['reussies'] ?></div></div>
    <div class="stat-card"><div class="label">Échouées</div><div class="value ko"><?= (int) $stats['echouees'] ?></div></div>
    <div class="stat-card"><div class="label">Exercices Safe Space</div><div class="value"><?= $nbExos ?></div></div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>
