    </main>
</div>
<script>
    window.SITE_URL = '<?= SITE_URL ?>';
    window.CSRF_TOKEN = '<?= csrfToken() ?>';
    window.IS_ADMIN = <?= isAdmin() ? 'true' : 'false' ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
