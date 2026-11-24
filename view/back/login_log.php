<?php
/**
 * view/back/login_log.php : journal des connexions + déverrouillage (Sirine).
 * La vue ne fait que lire via les modèles et afficher, aucune requête SQL ici.
 */
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../model/User.php';
require_once __DIR__ . '/../../model/LoginLog.php';
requireAdmin();

$filtres = [
    'succes' => $_GET['succes'] ?? '',
    'email'  => trim($_GET['email'] ?? ''),
    'date'   => $_GET['date'] ?? '',
];
if ($filtres['date'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $filtres['date'])) {
    $filtres['date'] = '';
}
$logs    = LoginLog::latest($filtres);
$locked  = User::lockedAccounts();
$stats   = LoginLog::stats();

$title  = 'Journal des connexions';
$active = 'login_log';
require __DIR__ . '/_nav.php';
?>

<div class="stats-grid">
    <div class="stat-card"><div class="label">Tentatives aujourd’hui</div><div class="value"><?= (int) $stats['total'] ?></div></div>
    <div class="stat-card"><div class="label">Réussies</div><div class="value ok"><?= (int) $stats['reussies'] ?></div></div>
    <div class="stat-card"><div class="label">Échouées</div><div class="value ko"><?= (int) $stats['echouees'] ?></div></div>
    <div class="stat-card"><div class="label">Comptes verrouillés</div><div class="value ko"><?= count($locked) ?></div></div>
</div>

<!-- Comptes verrouillés -->
<div class="card">
    <h2>Comptes verrouillés</h2>
    <?php if (!$locked): ?>
        <p class="muted">Aucun compte verrouillé pour le moment.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Pseudo</th><th>Email</th><th>Verrouillé jusqu’à</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($locked as $u): ?>
                <tr>
                    <td><?= e($u['pseudo']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['verrouille_jusqua']) ?></td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>/controller/UserController.php?action=unlock">
                            <?= csrfField() ?>
                            <input type="hidden" name="id_user" value="<?= (int) $u['id_user'] ?>">
                            <button type="submit" class="btn btn-small">Déverrouiller</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<!-- Filtres -->
<div class="card">
    <h2>Toutes les tentatives</h2>
    <form method="GET" class="filters">
        <select name="succes">
            <option value="">Toutes</option>
            <option value="1" <?= $filtres['succes'] === '1' ? 'selected' : '' ?>>Succès</option>
            <option value="0" <?= $filtres['succes'] === '0' ? 'selected' : '' ?>>Échecs</option>
        </select>
        <input type="text" name="email" placeholder="Rechercher un email" value="<?= e($filtres['email']) ?>">
        <input type="date" name="date" value="<?= e($filtres['date']) ?>">
        <button type="submit" class="btn btn-small">Filtrer</button>
        <a class="btn btn-small btn-ghost" href="<?= BASE_URL ?>/view/back/login_log.php">Réinitialiser</a>
    </form>

    <table>
        <thead><tr><th>Date</th><th>Email</th><th>IP</th><th>Résultat</th><th>Motif</th></tr></thead>
        <tbody>
        <?php if (!$logs): ?>
            <tr><td colspan="5" class="muted">Aucune tentative trouvée.</td></tr>
        <?php endif; ?>
        <?php foreach ($logs as $l): ?>
            <tr>
                <td><?= e($l['date_tentative']) ?></td>
                <td><?= e($l['email']) ?></td>
                <td><?= e($l['ip']) ?></td>
                <td>
                    <?php if ($l['succes']): ?>
                        <span class="badge badge-ok">Succès</span>
                    <?php else: ?>
                        <span class="badge badge-ko">Échec</span>
                    <?php endif; ?>
                </td>
                <td><?= e($l['motif'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
