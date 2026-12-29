<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<div class="actions">
    <a class="btn" href="<?= e(url('Controller/SponsorController.php?action=add')) ?>">Ajouter un sponsor</a>
    <a class="btn btn-ghost" href="<?= e(url('Controller/EvenementController.php?action=mine')) ?>">Mes événements</a>
</div>
<div class="table-scroll"><table>
    <thead><tr><th>Sponsor</th><th>Présentation</th><th>Événements</th><th>Niveau</th><th>État</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $s): ?>
        <tr>
            <td><strong><?= e($s['nom']) ?></strong></td>
            <td><?= e($s['description']) ?></td>
            <td><?= e($s['nb_evenements']) ?></td>
            <td><span class="badge badge-niveau"><?= e(Sponsor::niveau((int) $s['total_budget'])) ?></span></td>
            <td><span class="badge <?= $s['actif'] ? 'badge-ok' : 'badge-ko' ?>"><?= $s['actif'] ? 'Actif' : 'Désactivé' ?></span></td>
            <td><div class="actions">
                <a class="btn btn-small btn-ghost" href="<?= e(url('Controller/EvenementController.php?action=add&sponsor=' . $s['id_sponsor'])) ?>">+ Événement</a>
                <a class="btn btn-small" href="<?= e(url('Controller/SponsorController.php?action=edit&id=' . $s['id_sponsor'])) ?>">Modifier</a>
                <form method="post" data-confirm="Supprimer ce sponsor ?" action="<?= e(url('Controller/SponsorController.php?action=delete')) ?>">
                    <?= csrfField() ?><input type="hidden" name="id" value="<?= e($s['id_sponsor']) ?>"><button class="btn btn-small btn-danger">Supprimer</button>
                </form>
            </div></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6">Vous n’avez encore aucun sponsor.</td></tr><?php endif; ?>
    </tbody>
</table></div>
