<?php
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="hero-badge text-uppercase tracking-wide">Image Cleanup, Simplified</span>
                <h1 class="display-4 fw-bolder mb-4">Remove unwanted marks from your images.</h1>
                <p class="lead text-muted mb-5 px-md-5">Upload an image, select the area you want to clean, and let UNMARKA reconstruct it using intelligent image-processing techniques.</p>
                
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mb-4">
                    <a href="<?= APP_URL ?>/public/editor" class="btn btn-primary btn-lg shadow-sm">
                        Try UNMARKA Free
                    </a>
                    <a href="#how-it-works" class="btn btn-outline-primary btn-lg">
                        See How It Works
                    </a>
                </div>
                
                <p class="text-muted small fw-medium">Try 3 removals free — no account required.</p>
            </div>
        </div>
        
        <!-- Dashboard Mockup Image Placeholder -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10">
                <div class="bg-white p-3 rounded-4 shadow-lg border">
                    <div class="d-flex gap-2 mb-3 px-2">
                        <div class="rounded-circle bg-danger" style="width: 12px; height: 12px;"></div>
                        <div class="rounded-circle bg-warning" style="width: 12px; height: 12px;"></div>
                        <div class="rounded-circle bg-success" style="width: 12px; height: 12px;"></div>
                    </div>
                    <div class="position-relative rounded-3 overflow-hidden border shadow-sm">
                        <img src="<?= APP_URL ?>/assets/images/demo.png" alt="Before and After Demonstration" class="img-fluid w-100" style="object-fit: cover; max-height: 500px;">
                        <div class="position-absolute top-0 start-0 m-3 p-2 bg-white rounded shadow-sm d-flex align-items-center gap-2" style="opacity: 0.9;">
                            <img src="<?= APP_URL ?>/assets/images/logo.svg" width="24" height="24" alt="UNMARKA">
                            <span class="fw-bold fs-6 text-dark mb-0" style="line-height: 1;">UNMARKA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="py-5 bg-white">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">How It Works</h2>
            <p class="text-muted">Four simple steps to a cleaner image.</p>
        </div>
        
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-cloud-arrow-up fs-2 text-primary"></i>
                </div>
                <h5 class="fw-bold">01 — Upload</h5>
                <p class="text-muted small">Choose an image from your device that you want to clean.</p>
            </div>
            <div class="col-md-3">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-brush fs-2 text-primary"></i>
                </div>
                <h5 class="fw-bold">02 — Mark</h5>
                <p class="text-muted small">Paint exactly over the unwanted area you want to remove.</p>
            </div>
            <div class="col-md-3">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-cpu fs-2 text-primary"></i>
                </div>
                <h5 class="fw-bold">03 — Reconstruct</h5>
                <p class="text-muted small">UNMARKA analyzes surrounding pixels to rebuild the area.</p>
            </div>
            <div class="col-md-3">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                    <i class="bi bi-download fs-2 text-primary"></i>
                </div>
                <h5 class="fw-bold">04 — Download</h5>
                <p class="text-muted small">Preview the reconstructed image and download the result.</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Professional features for everyone.</h2>
                
                <div class="d-flex mb-4">
                    <div class="me-3 mt-1 text-primary"><i class="bi bi-check-circle-fill fs-5"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Simple Editing</h5>
                        <p class="text-muted mb-0">Paint exactly where you want UNMARKA to work. Complete control over the removal area.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="me-3 mt-1 text-primary"><i class="bi bi-check-circle-fill fs-5"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">No Account Required</h5>
                        <p class="text-muted mb-0">Try the service immediately. Get 3 free guest removals without signing up.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="me-3 mt-1 text-primary"><i class="bi bi-check-circle-fill fs-5"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Responsive Design</h5>
                        <p class="text-muted mb-0">Works flawlessly on desktop, tablet, and mobile devices with full touch support.</p>
                    </div>
                </div>
                
                <div class="d-flex mb-4">
                    <div class="me-3 mt-1 text-primary"><i class="bi bi-check-circle-fill fs-5"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">Secure Processing</h5>
                        <p class="text-muted mb-0">Your files are temporarily processed and securely handled during reconstruction.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="bg-white p-5 rounded-4 shadow-sm border text-center h-100 d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <img src="<?= APP_URL ?>/assets/images/logo.svg" width="64" alt="UNMARKA">
                    </div>
                    <h3 class="fw-bold mb-3">Ready to clean your images?</h3>
                    <p class="text-muted mb-4">Join users who have discovered the easiest way to remove unwanted marks and rebuild what matters.</p>
                    <div>
                        <a href="<?= APP_URL ?>/public/editor" class="btn btn-primary btn-lg w-100 mb-3">Open Editor Now</a>
                        <?php if(!isLoggedIn()): ?>
                        <a href="<?= APP_URL ?>/public/register" class="text-decoration-none fw-medium text-muted hover-primary">Or create a free account</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
