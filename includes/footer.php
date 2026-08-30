</main>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container text-center">
            <a class="footer-brand" href="<?php echo $basePath; ?>index.php#home"><?php echo $site['name']; ?></a>
            <p class="footer-note">Building my future one line of code at a time.</p>
            <p class="footer-copy">&copy; <?php echo date('Y'); ?> <?php echo $site['name']; ?>. All rights reserved.</p>
            <a class="back-to-top" href="#home" aria-label="Back to top"><i class="bi bi-arrow-up"></i></a>
        </div>
    </footer>

    <!-- Bootstrap JavaScript bundle (for the navbar, scrollspy, modals) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom scripts -->
    <script src="<?php echo $basePath; ?>assets/js/script.js"></script>
</body>
</html>