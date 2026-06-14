</main>

<footer>
    <p>&copy; <?= date('Y') ?> Employee Management System</p>
</footer>

<?php if (isset($baseUrl)): ?>
    <script src="<?= htmlspecialchars($baseUrl) ?>/public/assets/js/app.js"></script>
<?php endif; ?>

</body>
</html>
