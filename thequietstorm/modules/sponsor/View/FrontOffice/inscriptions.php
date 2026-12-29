<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<div class="table-scroll"><table>
    <thead><tr><th>Événement</th><th>Date et lieu</th><th>Inscription</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><a href="<?= e(url('Controller/EvenementController.php?action=show&id=' . $row['id_evenement'])) ?>"><?= e($row['titre']) ?></a></td>
            <td><?= e(date('d/m/Y H:i', strtotime($row['date_evenement']))) ?> · <?= e($row['lieu']) ?></td>
            <td><?= $row['inscription'] === 'confirme' ? 'Confirmée' : 'Liste d’attente' ?><?= $row['statut'] !== 'valide' ? ' (événement non validé)' : '' ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="3">Aucune inscription.</td></tr><?php endif; ?>
    </tbody>
</table></div>
