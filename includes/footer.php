<!-- ── Footer ─────────────────────────────────────────── -->
<footer class="bg-gov-primary text-white mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-megaphone-fill"></i> <?= APP_NAME ?></h5>
                <p class="text-white-50 small">
                    A digital platform empowering citizens to voice their concerns,
                    report corruption, share development ideas, and track government
                    accountability in real time.
                </p>
            </div>
            <div class="col-lg-2">
                <h6 class="fw-semibold mb-3">Quick Links</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="<?= BASE_URL ?>index.php" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>ideas.php" class="text-white-50 text-decoration-none">Ideas</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>budget.php" class="text-white-50 text-decoration-none">Budget</a></li>
                    <li class="mb-2"><a href="<?= BASE_URL ?>login.php" class="text-white-50 text-decoration-none">Login</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-semibold mb-3">Departments</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2 text-white-50">Road &amp; Infrastructure</li>
                    <li class="mb-2 text-white-50">Electricity &amp; Power</li>
                    <li class="mb-2 text-white-50">Water &amp; Sanitation</li>
                    <li class="mb-2 text-white-50">Health &amp; Environment</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-semibold mb-3">Contact</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2 text-white-50"><i class="bi bi-envelope"></i> support@citizenvoice.gov</li>
                    <li class="mb-2 text-white-50"><i class="bi bi-telephone"></i> 1800-XXX-XXXX (Toll Free)</li>
                    <li class="mb-2 text-white-50"><i class="bi bi-geo-alt"></i> Government Office, New Delhi</li>
                </ul>
            </div>
        </div>
        <hr class="border-light opacity-25">
        <div class="row">
            <div class="col text-center">
                <p class="text-white-50 small mb-0">
                    &copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved.
                    Built with transparency and accountability.
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>js/main.js"></script>
<?php if (isset($extraJs)): ?>
    <script src="<?= BASE_URL ?>js/<?= $extraJs ?>"></script>
<?php endif; ?>
</body>
</html>
