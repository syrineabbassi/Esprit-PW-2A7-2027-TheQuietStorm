</main>
<footer class="site-footer">
    <p>Un esprit plus sain, un avenir plus lumineux.</p>
    <p class="small">The Quiet Storm est un outil d’information. Il ne remplace pas un professionnel de santé.</p>
</footer>
<script src="<?= BASE_URL ?>/assets/js/validation.js"></script>
<?php foreach (($scripts ?? []) as $s): ?>
<script src="<?= BASE_URL ?>/assets/js/<?= e($s) ?>"></script>
<?php endforeach; ?>
</body>
</html>
