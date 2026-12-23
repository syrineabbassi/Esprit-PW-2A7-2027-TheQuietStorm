<?php if (!defined('TEAM_MODULE_RENDER')) { http_response_code(404); exit; } ?>
<?php // Formulaire Create / Update d'un sponsor (utilisé par le Front et le Back Office). ?>
<section class="panel">
    <form method="post" novalidate data-validate="sponsor"
          action="<?= e(url('Controller/SponsorController.php?space=' . $space . '&action=' . $action . ($action === 'edit' ? '&id=' . $id : ''))) ?>">
        <?= csrfField() ?>
        <label for="nom">Nom du sponsor</label>
        <input id="nom" name="nom" type="text" value="<?= e($data['nom']) ?>">
        <span class="error" data-error-for="nom"></span>

        <label for="description">Présentation (ce que le sponsor soutient)</label>
        <textarea id="description" name="description" rows="4"><?= e($data['description']) ?></textarea>
        <span class="error" data-error-for="description"></span>

        <label for="site_web">Site web (facultatif, https://…)</label>
        <input id="site_web" name="site_web" type="text" value="<?= e($data['site_web']) ?>">
        <span class="error" data-error-for="site_web"></span>

        <label class="check"><input type="checkbox" name="actif" value="1" <?= $data['actif'] ? 'checked' : '' ?>> Sponsor actif</label>
        <p class="small muted">Un sponsor désactivé n’apparaît plus dans le catalogue public avec ses événements.</p>

        <div class="actions">
            <button class="btn"><?= $action === 'add' ? 'Créer le sponsor' : 'Enregistrer' ?></button>
            <a class="btn btn-ghost" href="<?= e(url('Controller/SponsorController.php?space=' . $space)) ?>">Annuler</a>
        </div>
    </form>
</section>
