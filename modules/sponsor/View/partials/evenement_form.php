<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<?php // Formulaire Create / Update d'un événement (utilisé par le Front et le Back Office). ?>
<section class="panel">
    <?php if (!$sponsorChoices): ?>
        <p>Vous n’avez encore aucun sponsor. <a href="<?= e(url('Controller/SponsorController.php?space=' . $space . '&action=add')) ?>">Créez d’abord un sponsor</a>.</p>
    <?php else: ?>
    <form method="post" novalidate data-validate="evenement"
          action="<?= e(url('Controller/EvenementController.php?space=' . $space . '&action=' . $action . ($action === 'edit' ? '&id=' . $id : ''))) ?>">
        <?= csrfField() ?>
        <label for="titre">Titre</label>
        <input id="titre" name="titre" type="text" value="<?= e($data['titre']) ?>">
        <span class="error" data-error-for="titre"></span>

        <label for="type_evenement">Type d’événement</label>
        <select id="type_evenement" name="type_evenement">
            <?php foreach (Evenement::TYPES as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= $data['type_evenement'] === $key ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($data['description']) ?></textarea>
        <span class="error" data-error-for="description"></span>

        <div class="grid">
            <div>
                <label for="date_evenement">Date et heure</label>
                <input id="date_evenement" name="date_evenement" type="datetime-local" value="<?= e($data['date_evenement']) ?>" data-is-new="<?= $action === 'add' ? '1' : '0' ?>">
                <span class="error" data-error-for="date_evenement"></span>
            </div>
            <div>
                <label for="lieu">Lieu (ou « En ligne »)</label>
                <input id="lieu" name="lieu" type="text" value="<?= e($data['lieu']) ?>">
                <span class="error" data-error-for="lieu"></span>
            </div>
            <div>
                <label for="places">Nombre de places</label>
                <input id="places" name="places" type="text" inputmode="numeric" value="<?= e($data['places']) ?>">
                <span class="error" data-error-for="places"></span>
            </div>
            <div>
                <label for="budget">Budget financé par le sponsor (DT)</label>
                <input id="budget" name="budget" type="text" inputmode="numeric" value="<?= e($data['budget']) ?>">
                <span class="error" data-error-for="budget"></span>
            </div>
        </div>

        <label for="id_sponsor">Sponsor de l’événement</label>
        <select id="id_sponsor" name="id_sponsor">
            <option value="">Choisir un sponsor</option>
            <?php foreach ($sponsorChoices as $s): ?>
                <option value="<?= e($s['id_sponsor']) ?>" <?= (int) $data['id_sponsor'] === (int) $s['id_sponsor'] ? 'selected' : '' ?>>
                    <?= e($s['nom']) ?><?= $s['actif'] ? '' : ' (désactivé)' ?>
                </option>
            <?php endforeach; ?>
        </select>
        <span class="error" data-error-for="id_sponsor"></span>

        <?php if ($space === 'back'): ?>
            <label for="statut">Statut</label>
            <select id="statut" name="statut">
                <?php foreach (Evenement::STATUTS as $key => $label): ?>
                    <option value="<?= e($key) ?>" <?= ($action === 'add' ? 'valide' : $data['statut']) === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <p class="small muted">Votre événement sera « en attente » jusqu’à sa validation par l’administration.</p>
        <?php endif; ?>

        <div class="actions">
            <button class="btn"><?= $action === 'add' ? 'Créer l’événement' : 'Enregistrer' ?></button>
            <a class="btn btn-ghost" href="<?= e(url('Controller/EvenementController.php?space=' . $space . ($space === 'front' ? '&action=mine' : ''))) ?>">Annuler</a>
        </div>
    </form>
    <?php endif; ?>
</section>
