<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5 text-center min-vh-100 d-flex flex-column justify-content-center">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
            <h1 class="fw-bold mt-4 mb-3">Subscription Successful!</h1>
            <p class="text-muted fs-5 mb-5">Thank you for upgrading. Your account has been updated with your new plan features.</p>
            
            <a href="<?= APP_URL ?>/public/dashboard" class="btn btn-primary btn-lg fw-bold px-5">Go to Dashboard</a>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
