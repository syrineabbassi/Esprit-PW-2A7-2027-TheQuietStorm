<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<div class="stats-grid">
    <div class="stat-card"><div class="label">Événements</div><div class="value"><?= e($stats['total']) ?></div></div>
    <div class="stat-card"><div class="label">En attente de validation</div><div class="value"><?= e($stats['en_attente']) ?></div></div>
    <div class="stat-card"><div class="label">Validés</div><div class="value"><?= e($stats['valides']) ?></div></div>
    <div class="stat-card"><div class="label">Budget validé</div><div class="value"><?= e($stats['budget_valide']) ?> DT</div></div>
</div>
<?php foreach ($charts as $label => $values): ?>
<section class="panel">
    <h2><?= e($label) ?></h2>
    <?php if (!$values): ?><p>Pas encore de données.</p><?php else: $max = max(1, ...array_map('intval', array_values($values))); ?>
    <table>
        <?php foreach ($values as $name => $value): ?>
            <tr><td><?= e($name) ?></td>
                <td><svg width="200" height="14" aria-hidden="true"><rect width="<?= (int) round(200 * $value / $max) ?>" height="14" fill="#6f8f75"/></svg></td>
                <td><?= e($value) ?></td></tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</section>
<?php endforeach; ?>
<div class="actions">
    <a class="btn" href="<?= e(url('Controller/EvenementController.php?space=back&action=add')) ?>">Ajouter un événement</a>
    <a class="btn btn-ghost" href="<?= e(url('Controller/SponsorController.php?space=back')) ?>">Gérer les sponsors</a>
</div>
<div class="table-scroll"><table>
    <thead><tr><th>Événement</th><th>Sponsor</th><th>Date et lieu</th><th>Places</th><th>Budget</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $row): ?>
        <tr>
            <td><strong><?= e($row['titre']) ?></strong><br><span class="small"><?= e(Evenement::TYPES[$row['type_evenement']]) ?></span></td>
            <td><?= e($row['sponsor_nom']) ?></td>
            <td><?= e(date('d/m/Y H:i', strtotime($row['date_evenement']))) ?><br><span class="small"><?= e($row['lieu']) ?></span></td>
            <td><?= e($row['places']) ?></td>
            <td><?= e($row['budget']) ?> DT</td>
            <td><span class="badge badge-<?= e($row['statut']) ?>"><?= e(Evenement::STATUTS[$row['statut']]) ?></span></td>
            <td><div class="actions">
                <?php if ($row['statut'] !== 'valide'): ?>
                    <form method="post" action="<?= e(url('Controller/EvenementController.php?space=back&action=validate')) ?>">
                        <?= csrfField() ?><input type="hidden" name="id" value="<?= e($row['id_evenement']) ?>"><button class="btn btn-small">Valider</button>
                    </form>
                <?php endif; ?>
                <?php if ($row['statut'] !== 'refuse'): ?>
                    <form method="post" action="<?= e(url('Controller/EvenementController.php?space=back&action=refuse')) ?>">
                        <?= csrfField() ?><input type="hidden" name="id" value="<?= e($row['id_evenement']) ?>"><button class="btn btn-small btn-ghost">Refuser</button>
                    </form>
                <?php endif; ?>
                <a class="btn btn-small btn-ghost" href="<?= e(url('Controller/EvenementController.php?space=back&action=export&id=' . $row['id_evenement'])) ?>">Participants CSV</a>
                <a class="btn btn-small" href="<?= e(url('Controller/EvenementController.php?space=back&action=edit&id=' . $row['id_evenement'])) ?>">Modifier</a>
                <form method="post" data-confirm="Supprimer cet événement ?" action="<?= e(url('Controller/EvenementController.php?space=back&action=delete')) ?>">
                    <?= csrfField() ?><input type="hidden" name="id" value="<?= e($row['id_evenement']) ?>"><button class="btn btn-small btn-danger">Supprimer</button>
                </form>
            </div></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="7">Aucun événement.</td></tr><?php endif; ?>
    </tbody>
</table></div>
