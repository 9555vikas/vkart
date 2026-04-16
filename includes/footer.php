    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><i class="bi bi-cart4 me-2"></i>Vkart</h5>
                    <p class="text-muted small">An intentionally vulnerable e-commerce application designed for cybersecurity education and CTF competitions.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled small">
                        <li><a href="<?php echo APP_URL; ?>/" class="text-muted text-decoration-none">Home</a></li>
                        <li><a href="<?php echo APP_URL; ?>/scoreboard.php" class="text-muted text-decoration-none">Scoreboard</a></li>
                        <li><a href="<?php echo APP_URL; ?>/submit_flag.php" class="text-muted text-decoration-none">Submit Flag</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h6>CTF Info</h6>
                    <p class="text-muted small">Find all 16 flags hidden throughout the application. Points range from 50 (Easy) to 200 (Hard).</p>
                </div>
            </div>
            <hr class="border-secondary">
            <div class="text-center text-muted small">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> Vkart CTF. For educational purposes only.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
