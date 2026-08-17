<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/csrf.php';

if (isLoggedIn()) {
    header("Location: " . APP_URL . "/public/dashboard.php");
    exit;
}

$error = $_SESSION['register_error'] ?? null;
unset($_SESSION['register_error']);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <a href="<?= APP_URL ?>/index">
                            <img src="<?= APP_URL ?>/assets/images/logo.svg" alt="UNMARKA" width="64" class="mb-3">
                        </a>
                        <h3 class="fw-bold">Create your UNMARKA account</h3>
                        <p class="text-muted">Free account includes 10 removals per month.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-3"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="<?= APP_URL ?>/actions/register" method="POST">
                        <?= csrfField() ?>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-lg" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email address</label>
                            <input type="email" name="email" class="form-control form-control-lg" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required minlength="8">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-medium">Confirm Password</label>
                            <input type="password" name="password_confirm" class="form-control form-control-lg" required minlength="8">
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold mb-4">Create Free Account</button>
                    </form>
                    
                    <div class="text-center">
                        <p class="text-muted mb-4">Already have an account? <a href="<?= APP_URL ?>/public/login" class="text-primary text-decoration-none fw-bold">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
