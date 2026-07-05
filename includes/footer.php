<div id="toast-container"></div>

<script>
    window.APP = {
        baseUrl: '<?= BASE_URL ?>',
        csrfToken: '<?= generateCsrfToken() ?>'
    };
</script>
<script src="<?= BASE_URL ?>assets/js/app.js"></script>
<?php if (!empty($extraJs)): ?>
    <script src="<?= BASE_URL ?>assets/js/<?= escape($extraJs) ?>"></script>
<?php endif; ?>
</body>
</html>
