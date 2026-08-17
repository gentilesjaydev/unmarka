<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/csrf.php';

if (isLoggedIn()) {
    header("Location: " . APP_URL . "/public/dashboard.php");
    exit;
}

$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);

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
                        <h3 class="fw-bold">Welcome back</h3>
                        <p class="text-muted">Sign in to continue to UNMARKA.</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="alert alert-danger rounded-3"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form action="<?= APP_URL ?>/actions/login" method="POST">
                        <?= csrfField() ?>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email address</label>
                            <input type="email" name="email" class="form-control form-control-lg" required autofocus>
                        </div>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label fw-medium mb-0">Password</label>
                                <a href="#" class="text-decoration-none small text-primary">Forgot password?</a>
                            </div>
                            <input type="password" name="password" class="form-control form-control-lg mt-2" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold mb-4">Login</button>
                    </form>
                    
                    <div class="text-center">
                        <p class="text-muted mb-4">Don't have an account? <a href="<?= APP_URL ?>/public/register" class="text-primary text-decoration-none fw-bold">Create Account</a></p>
                        
                        <div class="position-relative mb-4">
                            <hr class="text-muted">
                            <span class="position-absolute top-50 start-50 translate-middle px-3 bg-white text-muted small fw-medium">OR</span>
                        </div>
                        
                        <a href="<?= APP_URL ?>/public/editor" class="btn btn-outline-secondary w-100 fw-medium">Continue Free Without Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
