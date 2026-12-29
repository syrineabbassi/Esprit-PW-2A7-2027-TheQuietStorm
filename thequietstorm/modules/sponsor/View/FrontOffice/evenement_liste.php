<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<div class="actions">
    <a class="btn" href="<?= e(url('Controller/EvenementController.php?action=add')) ?>">Proposer un événement</a>
    <a class="btn btn-ghost" href="<?= e(url('Controller/SponsorController.php')) ?>">Mes sponsors</a>
</div>
<div class="table-scroll"><table>
    <thead><tr><th>Événement</th><th>Sponsor</th><th>Date et lieu</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><strong><?= e($row['titre']) ?></strong><br><span class="small"><?= e(Evenement::TYPES[$row['type_evenement']]) ?></span></td>
            <td><?= e($row['sponsor_nom']) ?></td>
            <td><?= e(date('d/m/Y H:i', strtotime($row['date_evenement']))) ?><br><span class="small"><?= e($row['lieu']) ?></span></td>
            <td><span class="badge badge-<?= e($row['statut']) ?>"><?= e(Evenement::STATUTS[$row['statut']]) ?></span></td>
            <td><div class="actions">
                <a class="btn btn-small btn-ghost" href="<?= e(url('Controller/EvenementController.php?action=show&id=' . $row['id_evenement'])) ?>">Consulter</a>
                <a class="btn btn-small" href="<?= e(url('Controller/EvenementController.php?action=edit&id=' . $row['id_evenement'])) ?>">Modifier</a>
                <form method="post" data-confirm="Supprimer cet événement ?" action="<?= e(url('Controller/EvenementController.php?action=delete')) ?>">
                    <?= csrfField() ?><input type="hidden" name="id" value="<?= e($row['id_evenement']) ?>"><button class="btn btn-small btn-danger">Supprimer</button>
                </form>
            </div></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="5">Vous n’avez proposé aucun événement.</td></tr><?php endif; ?>
    </tbody>
</table></div>
<p class="small muted">Un événement modifié ou proposé reste « en attente » jusqu’à sa validation par l’administration.</p>
