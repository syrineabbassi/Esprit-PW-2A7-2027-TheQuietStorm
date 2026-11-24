<?php
/**
 * view/back/admin_space.php : tableau de bord admin.
 * Attend : $stats (total, reussies, echouees), $nbExos, $nbLocked
 */
ob_start();
?>
<div class="stats-grid">
    <div class="stat-card"><div class="label">Connexions aujourd’hui</div><div class="value"><?= (int) $stats['total'] ?></div></div>
    <div class="stat-card"><div class="label">Réussies</div><div class="value ok"><?= (int) $stats['reussies'] ?></div></div>
    <div class="stat-card"><div class="label">Échouées</div><div class="value ko"><?= (int) $stats['echouees'] ?></div></div>
    <div class="stat-card"><div class="label">Comptes verrouillés</div><div class="value ko"><?= (int) $nbLocked ?></div></div>
    <div class="stat-card"><div class="label">Exercices Safe Space</div><div class="value"><?= (int) $nbExos ?></div></div>
</div>
<?php
$content    = ob_get_clean();
$title      = 'Tableau de bord';
$activePage = 'dashboard';
require __DIR__ . '/layout_admin.php';
