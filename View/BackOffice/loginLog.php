<?php
// Journal des connexions + déverrouillage des comptes (Sirine)
require_once __DIR__ . '/../../session.php';
require_once __DIR__ . '/../../Controller/UserC.php';
exigerAdmin();

$userC = new UserC();

// Déverrouiller un compte
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['unlock_id'])) {
    verifierCsrf();
    $userC->deverrouiller((int) $_POST['unlock_id']);
    setFlash('success', 'Le compte est déverrouillé.');
    header('Location: loginLog.php');
    exit;
}

$succes = $_GET['succes'] ?? '';
$email  = trim($_GET['email'] ?? '');
$date   = $_GET['date'] ?? '';

$list   = $userC->listeLogs($succes, $email, $date);
$locked = $userC->listeComptesVerrouilles();
$stats  = $userC->statsConnexions();

$titre = 'Journal des connexions';
$page  = 'loginLog';
require __DIR__ . '/header.php';
?>
<div class="stats-grid">
    <div class="stat-card"><div class="label">Tentatives aujourd’hui</div><div class="value"><?= (int) $stats['total'] ?></div></div>
    <div class="stat-card"><div class="label">Réussies</div><div class="value ok"><?= (int) $stats['reussies'] ?></div></div>
    <div class="stat-card"><div class="label">Échouées</div><div class="value ko"><?= (int) $stats['echouees'] ?></div></div>
    <div class="stat-card"><div class="label">Comptes verrouillés</div><div class="value ko"><?= count($locked) ?></div></div>
</div>

<div class="card">
    <h2>Comptes verrouillés</h2>
    <?php if (empty($locked)) { ?>
        <p class="muted">Aucun compte verrouillé pour le moment.</p>
    <?php } else { ?>
        <table>
            <tr><th>Pseudo</th><th>Email</th><th>Verrouillé jusqu’à</th><th>Action</th></tr>
            <?php foreach ($locked as $user) { ?>
            <tr>
                <td><?= htmlspecialchars($user['pseudo']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['verrouille_jusqua']) ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken()) ?>">
                        <input type="hidden" name="unlock_id" value="<?= (int) $user['id_user'] ?>">
                        <button type="submit" class="btn btn-small">Déverrouiller</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>
</div>

<div class="card">
    <h2>Toutes les tentatives</h2>
    <form method="GET" class="filters">
        <select name="succes">
            <option value="">Toutes</option>
            <option value="1" <?= $succes === '1' ? 'selected' : '' ?>>Succès</option>
            <option value="0" <?= $succes === '0' ? 'selected' : '' ?>>Échecs</option>
        </select>
        <input type="text" name="email" placeholder="Rechercher un email" value="<?= htmlspecialchars($email) ?>">
        <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
        <button type="submit" class="btn btn-small">Filtrer</button>
        <a class="btn btn-small btn-ghost" href="loginLog.php">Réinitialiser</a>
    </form>

    <table>
        <tr><th>Date</th><th>Email</th><th>IP</th><th>Résultat</th><th>Motif</th></tr>
        <?php if (empty($list)) { ?>
            <tr><td colspan="5" class="muted">Aucune tentative trouvée.</td></tr>
        <?php } ?>
        <?php foreach ($list as $log) { ?>
        <tr>
            <td><?= htmlspecialchars($log['date_tentative']) ?></td>
            <td><?= htmlspecialchars($log['email']) ?></td>
            <td><?= htmlspecialchars($log['ip']) ?></td>
            <td>
                <?php if ($log['succes']) { ?>
                    <span class="badge badge-ok">Succès</span>
                <?php } else { ?>
                    <span class="badge badge-ko">Échec</span>
                <?php } ?>
            </td>
            <td><?= htmlspecialchars($log['motif'] ?? '') ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
<?php require __DIR__ . '/footer.php'; ?>
