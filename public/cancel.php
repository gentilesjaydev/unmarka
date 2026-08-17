<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 text-center min-vh-100 d-flex flex-column justify-content-center">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <i class="bi bi-x-circle-fill text-danger" style="font-size: 5rem;"></i>
            <h1 class="fw-bold mt-4 mb-3">Payment Cancelled</h1>
            <p class="text-muted fs-5 mb-5">Your checkout session was cancelled. No charges were made.</p>
            
            <a href="<?= APP_URL ?>/pricing" class="btn btn-primary btn-lg fw-bold px-5">View Plans</a>
            <a href="<?= APP_URL ?>/public/dashboard" class="btn btn-outline-secondary btn-lg fw-bold px-5 ms-3">Return to Dashboard</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
