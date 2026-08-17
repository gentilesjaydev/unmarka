<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';

requireLogin();
$user = getCurrentUser();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold mb-4">Profile Settings</h2>
            
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Account Information</h5>
                    
                    <form action="#" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Full Name</label>
                                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Email Address</label>
                                <input type="email" class="form-control bg-light" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                                <div class="form-text small">Email cannot be changed directly.</div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="button" class="btn btn-primary fw-bold px-4" onclick="Swal.fire('Notice', 'Profile updates are disabled in this demo.', 'info')">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Security</h5>
                    
                    <form action="#" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-medium">Current Password</label>
                            <input type="password" class="form-control" name="current_password">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium">New Password</label>
                                <input type="password" class="form-control" name="new_password">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-medium">Confirm New Password</label>
                                <input type="password" class="form-control" name="confirm_password">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="button" class="btn btn-outline-primary fw-bold px-4" onclick="Swal.fire('Notice', 'Password updates are disabled in this demo.', 'info')">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
