<?php  ?>
<details class="forum-box">
  <summary>Signaler</summary>
  <form method="post" data-forum action="<?= BASE_URL ?>/controller/ForumController.php?action=report">
    <?= csrfField() ?><input type="hidden" name="cible" value="<?= e($rpCible) ?>"><input type="hidden" name="id" value="<?= (int)$rpId ?>">
    <label for="raison-<?= e($rpCible) ?>-<?= (int)$rpId ?>">Raison</label>
    <select id="raison-<?= e($rpCible) ?>-<?= (int)$rpId ?>" name="raison" data-label="Raison" required>
      <option value="">— Choisir —</option>
      <?php foreach (forumReportReasons() as $r): ?><option><?= e($r) ?></option><?php endforeach; ?>
    </select>
    <label for="detail-<?= e($rpCible) ?>-<?= (int)$rpId ?>">Précision (facultatif)</label>
    <textarea id="detail-<?= e($rpCible) ?>-<?= (int)$rpId ?>" name="detail" rows="2" data-max="<?= FORUM_DETAIL_MAX ?>" data-label="La précision"></textarea>
    <span class="counter" data-counter-for="detail-<?= e($rpCible) ?>-<?= (int)$rpId ?>"></span>
    <button class="btn-red btn-sm">Envoyer le signalement</button>
  </form>
</details>
