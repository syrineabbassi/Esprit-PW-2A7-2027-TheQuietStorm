<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<div class="actions">
    <a class="btn" href="<?= e(url('Controller/SponsorController.php?space=back&action=add')) ?>">Ajouter un sponsor</a>
    <a class="btn btn-ghost" href="<?= e(url('Controller/EvenementController.php?space=back')) ?>">Gérer les événements</a>
</div>
<div class="table-scroll"><table>
    <thead><tr><th>Sponsor</th><th>Présentation</th><th>Événements</th><th>Budget validé</th><th>Niveau</th><th>État</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $s): ?>
        <tr>
            <td><strong><?= e($s['nom']) ?></strong>
                <?php if ($s['site_web']): ?><br><a class="small" href="<?= e($s['site_web']) ?>" target="_blank" rel="noopener noreferrer"><?= e($s['site_web']) ?></a><?php endif; ?></td>
            <td><?= e($s['description']) ?></td>
            <td><?= e($s['nb_evenements']) ?></td>
            <td><?= e($s['total_budget']) ?> DT</td>
            <td><span class="badge badge-niveau"><?= e(Sponsor::niveau((int) $s['total_budget'])) ?></span></td>
            <td><span class="badge <?= $s['actif'] ? 'badge-ok' : 'badge-ko' ?>"><?= $s['actif'] ? 'Actif' : 'Désactivé' ?></span></td>
            <td><div class="actions">
                <a class="btn btn-small" href="<?= e(url('Controller/SponsorController.php?space=back&action=edit&id=' . $s['id_sponsor'])) ?>">Modifier</a>
                <form method="post" data-confirm="Supprimer ce sponsor ?" action="<?= e(url('Controller/SponsorController.php?space=back&action=delete')) ?>">
                    <?= csrfField() ?><input type="hidden" name="id" value="<?= e($s['id_sponsor']) ?>">
                    <button class="btn btn-small btn-danger">Supprimer</button>
                </form>
            </div></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7">Aucun sponsor.</td></tr><?php endif; ?>
    </tbody>
</table></div>
<p class="small muted">Niveau : Bronze (moins de 1 000 DT), Argent (à partir de 1 000 DT), Or (à partir de 5 000 DT), calculé sur les événements validés.</p>
