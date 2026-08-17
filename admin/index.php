<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/database.php';

requireAdmin();
$db = db();

// Stats
$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$activeUsers = $db->query("SELECT COUNT(*) FROM users WHERE subscription_status = 'active'")->fetchColumn();
$premiumUsers = $db->query("SELECT COUNT(*) FROM users WHERE plan_id = 3 OR manual_premium = 1")->fetchColumn();
$totalProcessing = $db->query("SELECT SUM(images_processed) FROM usage_records")->fetchColumn() ?: 0;
$guestProcessing = $db->query("SELECT SUM(usage_count) FROM guest_usage")->fetchColumn() ?: 0;
$totalProcessing += $guestProcessing;

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-1">Admin Dashboard</h2>
            <p class="text-muted mb-0">Platform overview and statistics.</p>
        </div>
    </div>
    
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-primary text-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-white-50 text-uppercase mb-3">Total Users</h6>
                    <h2 class="display-5 fw-bold mb-0"><?= number_format($totalUsers) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-success text-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-white-50 text-uppercase mb-3">Active Subs</h6>
                    <h2 class="display-5 fw-bold mb-0"><?= number_format($activeUsers) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-warning text-dark">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark text-uppercase mb-3" style="opacity: 0.6">Premium Users</h6>
                    <h2 class="display-5 fw-bold mb-0"><?= number_format($premiumUsers) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-info text-white">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-white-50 text-uppercase mb-3">Images Processed</h6>
                    <h2 class="display-5 fw-bold mb-0"><?= number_format($totalProcessing) ?></h2>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Admin Actions</h5>
                    </div>
                    
                    <div class="d-flex gap-3">
                        <a href="<?= APP_URL ?>/admin/users" class="btn btn-outline-primary fw-bold px-4">
                            <i class="bi bi-people me-2"></i> Manage Users
                        </a>
                        <button class="btn btn-outline-secondary fw-bold px-4" onclick="Swal.fire('Info', 'Plans management is coming soon.', 'info')">
                            <i class="bi bi-tags me-2"></i> Manage Plans
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
