</main>

<footer class="text-center mt-5 py-3 bg-light border-top">
    <div class="container">
        <p class="mb-0 text-muted">
            &copy; <?= date('Y'); ?> AI-Based Request Management System for REG. All rights reserved.
        </p>
    </div>
</footer>

<?php if (isset($extraJs) && !empty($extraJs)): ?>
    <script src="<?= htmlspecialchars(getBaseUrl() . 'assets/js/' . $extraJs); ?>"></script>
<?php endif; ?>

</body>
</html>
