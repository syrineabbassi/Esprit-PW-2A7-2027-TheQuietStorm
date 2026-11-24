<?php
/**
 * view/back/login_log.php : journal des connexions + déverrouillage (Sirine).
 * Attend : $filtres, $logs (LoginLogModel[]), $locked (UserModel[]), $stats, $csrfToken
 */
ob_start();
?>
<div class="stats-grid">
    <div class="stat-card"><div class="label">Tentatives aujourd’hui</div><div class="value"><?= (int) $stats['total'] ?></div></div>
    <div class="stat-card"><div class="label">Réussies</div><div class="value ok"><?= (int) $stats['reussies'] ?></div></div>
    <div class="stat-card"><div class="label">Échouées</div><div class="value ko"><?= (int) $stats['echouees'] ?></div></div>
    <div class="stat-card"><div class="label">Comptes verrouillés</div><div class="value ko"><?= count($locked) ?></div></div>
</div>

<div class="card">
    <h2>Comptes verrouillés</h2>
    <?php if (empty($locked)): ?>
        <p class="muted">Aucun compte verrouillé pour le moment.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Pseudo</th><th>Email</th><th>Verrouillé jusqu’à</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($locked as $u): /** @var UserModel $u */ ?>
                <tr>
                    <td><?= htmlspecialchars($u->getPseudo(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($u->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $u->getVerrouilleJusqua(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <form method="POST" action="index.php?action=unlock">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="id_user" value="<?= $u->getId() ?>">
                            <button type="submit" class="btn btn-small">Déverrouiller</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Toutes les tentatives</h2>
    <form method="GET" action="index.php" class="filters">
        <input type="hidden" name="action" value="login_log">
        <select name="succes">
            <option value="">Toutes</option>
            <option value="1" <?= $filtres['succes'] === '1' ? 'selected' : '' ?>>Succès</option>
            <option value="0" <?= $filtres['succes'] === '0' ? 'selected' : '' ?>>Échecs</option>
        </select>
        <input type="text" name="email" placeholder="Rechercher un email"
               value="<?= htmlspecialchars($filtres['email'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="date" name="date" value="<?= htmlspecialchars($filtres['date'], ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit" class="btn btn-small">Filtrer</button>
        <a class="btn btn-small btn-ghost" href="index.php?action=login_log">Réinitialiser</a>
    </form>

    <table>
        <thead><tr><th>Date</th><th>Email</th><th>IP</th><th>Résultat</th><th>Motif</th></tr></thead>
        <tbody>
        <?php if (empty($logs)): ?>
            <tr><td colspan="5" class="muted">Aucune tentative trouvée.</td></tr>
        <?php endif; ?>
        <?php foreach ($logs as $log): /** @var LoginLogModel $log */ ?>
            <tr>
                <td><?= htmlspecialchars($log->getDateTentative(), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($log->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($log->getIp(), ENT_QUOTES, 'UTF-8') ?></td>
                <td>
                    <?php if ($log->isSucces()): ?>
                        <span class="badge badge-ok">Succès</span>
                    <?php else: ?>
                        <span class="badge badge-ko">Échec</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($log->getMotif() ?? '', ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
$content    = ob_get_clean();
$title      = 'Journal des connexions';
$activePage = 'login_log';
require __DIR__ . '/layout_admin.php';
