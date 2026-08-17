<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/csrf.php';

requireAdmin();
$db = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        die("Invalid CSRF token.");
    }
    
    $planId = intval($_POST['plan_id'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $monthlyLimit = $_POST['monthly_limit'] === '' ? null : intval($_POST['monthly_limit']);
    $maxFileSize = intval($_POST['max_file_size'] ?? 5) * 1024 * 1024;
    $maxWidth = intval($_POST['max_width'] ?? 1500);
    $maxHeight = intval($_POST['max_height'] ?? 1500);
    $features = $_POST['features'] ?? '';
    
    $stmt = $db->prepare("UPDATE plans SET price = ?, monthly_limit = ?, max_file_size = ?, max_width = ?, max_height = ?, features = ? WHERE id = ?");
    $stmt->execute([$price, $monthlyLimit, $maxFileSize, $maxWidth, $maxHeight, $features, $planId]);
    
    header("Location: " . APP_URL . "/admin/plans.php?updated=1");
    exit;
}

$stmt = $db->query("SELECT * FROM plans ORDER BY priority ASC");
$plans = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manage Plans</h2>
            <p class="text-muted mb-0">Configure pricing, limits, and features.</p>
        </div>
        <a href="<?= APP_URL ?>/admin/index" class="btn btn-outline-secondary px-4 fw-bold">Back to Dashboard</a>
    </div>

    <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success rounded-3 mb-4">Plan updated successfully.</div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach($plans as $plan): ?>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-uppercase"><?= htmlspecialchars($plan['name']) ?></h5>
                    <?php if ($plan['is_unlimited']): ?>
                        <span class="badge bg-primary rounded-pill"><i class="bi bi-infinity"></i> Unlimited</span>
                    <?php endif; ?>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <?= csrfField() ?>
                        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium small text-muted">Price (USD / <?= $plan['billing_interval'] ?>)</label>
                            <input type="number" step="0.01" class="form-control" name="price" value="<?= $plan['price'] ?>">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-medium small text-muted">Monthly Limit (Leave blank for Unlimited)</label>
                            <input type="number" class="form-control" name="monthly_limit" value="<?= $plan['monthly_limit'] ?>" <?= $plan['is_unlimited'] ? 'readonly bg-light' : '' ?>>
                        </div>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-medium small text-muted">Max File Size (MB)</label>
                                <input type="number" class="form-control" name="max_file_size" value="<?= round($plan['max_file_size']/1024/1024) ?>">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-medium small text-muted">Max Width (px)</label>
                                <input type="number" class="form-control" name="max_width" value="<?= $plan['max_width'] ?>">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-medium small text-muted">Features (Comma separated)</label>
                            <textarea class="form-control" name="features" rows="4"><?= htmlspecialchars($plan['features']) ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
