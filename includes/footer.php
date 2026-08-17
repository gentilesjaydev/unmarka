</main>

<footer class="py-5 mt-auto bg-dark text-white pt-5 pb-4">
    <div class="container pt-4">
        <div class="row g-5">
            <div class="col-lg-5 pe-lg-5">
                <a href="<?= APP_URL ?>/index" class="text-decoration-none text-white d-flex align-items-center gap-3 mb-4">
                    <img src="<?= APP_URL ?>/assets/images/logo.svg" alt="UNMARKA Icon" width="32" height="32">
                    <span class="fw-bold fs-4 tracking-tight">UNMARKA</span>
                </a>
                <p class="text-white-50 fs-6 mb-4 pe-lg-4" style="line-height: 1.8;">Clean your images with intelligent processing. Remove unwanted marks, watermarks, and blemishes instantly.</p>
                <div class="d-flex gap-3 mb-4">
                    <a href="#" class="text-white-50 hover-white transition-all"><i class="bi bi-twitter-x fs-5"></i></a>
                    <a href="#" class="text-white-50 hover-white transition-all"><i class="bi bi-github fs-5"></i></a>
                    <a href="#" class="text-white-50 hover-white transition-all"><i class="bi bi-discord fs-5"></i></a>
                </div>
            </div>
            
            <div class="col-lg-2 col-md-4">
                <h6 class="fw-bold text-uppercase tracking-wide text-white-50 mb-4 small">Product</h6>
                <ul class="list-unstyled d-flex flex-column gap-3">
                    <li><a href="<?= APP_URL ?>/index#how-it-works" class="text-white-50 text-decoration-none hover-white transition-all">How It Works</a></li>
                    <li><a href="<?= APP_URL ?>/pricing" class="text-white-50 text-decoration-none hover-white transition-all">Pricing Plans</a></li>
                    <li><a href="<?= APP_URL ?>/public/editor" class="text-white-50 text-decoration-none hover-white transition-all">Launch Editor</a></li>
                </ul>
            </div>
            
            <div class="col-lg-2 col-md-4">
                <h6 class="fw-bold text-uppercase tracking-wide text-white-50 mb-4 small">Account</h6>
                <ul class="list-unstyled d-flex flex-column gap-3">
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?= APP_URL ?>/public/dashboard" class="text-white-50 text-decoration-none hover-white transition-all">Dashboard</a></li>
                        <li><a href="<?= APP_URL ?>/public/profile" class="text-white-50 text-decoration-none hover-white transition-all">Settings</a></li>
                    <?php else: ?>
                        <li><a href="<?= APP_URL ?>/public/login" class="text-white-50 text-decoration-none hover-white transition-all">Sign In</a></li>
                        <li><a href="<?= APP_URL ?>/public/register" class="text-white-50 text-decoration-none hover-white transition-all">Create Account</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-4">
                <h6 class="fw-bold text-uppercase tracking-wide text-white-50 mb-4 small">Legal</h6>
                <ul class="list-unstyled d-flex flex-column gap-3">
                    <li><a href="#" class="text-white-50 text-decoration-none hover-white transition-all">Privacy Policy</a></li>
                    <li><a href="#" class="text-white-50 text-decoration-none hover-white transition-all">Terms of Service</a></li>
                    <li><p class="text-white-50 small mt-2"><i class="bi bi-shield-check me-1"></i> Only upload images you own.</p></li>
                </ul>
            </div>
        </div>
        
        <div class="border-top border-secondary mt-5 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="text-white-50 small mb-3 mb-md-0">
                &copy; 2026 UNMARKA Inc. All rights reserved.
            </div>
            <div class="d-flex gap-3">
                <span class="badge bg-secondary bg-opacity-25 text-white-50 rounded-pill px-3 py-2 fw-normal">System Status: Online</span>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
</body>
</html>
