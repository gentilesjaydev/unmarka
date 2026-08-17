<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/csrf.php';

requireAdmin();

$userId = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$userId) {
    header("Location: " . APP_URL . "/admin/users.php");
    exit;
}

$db = db();
$stmt = $db->prepare("SELECT u.*, p.name as plan_name FROM users u LEFT JOIN plans p ON u.plan_id = p.id WHERE u.id = ?");
$stmt->execute([$userId]);
$targetUser = $stmt->fetch();

if (!$targetUser) {
    header("Location: " . APP_URL . "/admin/users.php");
    exit;
}

// Get their processing history count
$stmt = $db->prepare("SELECT COUNT(*) FROM processing_history WHERE user_id = ?");
$stmt->execute([$userId]);
$totalProcessed = $stmt->fetchColumn();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">User Details</h2>
            <p class="text-muted mb-0">Managing <?= htmlspecialchars($targetUser['name']) ?></p>
        </div>
        <a href="<?= APP_URL ?>/admin/users" class="btn btn-outline-secondary fw-bold px-4">Back to Users</a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 text-center">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-person fs-1 text-secondary"></i>
                    </div>
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($targetUser['name']) ?></h5>
                    <p class="text-muted mb-3"><?= htmlspecialchars($targetUser['email']) ?></p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <?php if ($targetUser['role'] === 'admin'): ?>
                            <span class="badge bg-danger rounded-pill px-3">Admin</span>
                        <?php else: ?>
                            <span class="badge bg-secondary rounded-pill px-3">User</span>
                        <?php endif; ?>
                        
                        <span class="badge bg-light text-dark border rounded-pill px-3"><?= htmlspecialchars($targetUser['plan_name']) ?></span>
                    </div>
                    
                    <hr class="text-muted mb-4">
                    
                    <div class="row text-center mb-2">
                        <div class="col-6">
                            <h4 class="fw-bold mb-0"><?= $totalProcessed ?></h4>
                            <small class="text-muted">Processed</small>
                        </div>
                        <div class="col-6 border-start">
                            <h4 class="fw-bold mb-0 text-success"><?= $targetUser['subscription_status'] === 'active' ? 'Active' : 'None' ?></h4>
                            <small class="text-muted">Stripe Sub</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-star-fill text-warning me-2"></i> Premium Override</h5>
                    </div>
                    
                    <?php if ($targetUser['role'] === 'admin'): ?>
                        <div class="alert alert-info border-0 rounded-3">
                            <i class="bi bi-info-circle-fill me-2"></i> This user is an Administrator and already has permanent unlimited access.
                        </div>
                    <?php else: ?>
                        <?php if ($targetUser['manual_premium'] == 1): ?>
                            <div class="alert alert-success border-0 rounded-3 mb-4">
                                <h6 class="fw-bold mb-2"><i class="bi bi-check-circle-fill me-2"></i> Premium Granted</h6>
                                <p class="mb-1 small"><strong>Source:</strong> <?= htmlspecialchars($targetUser['premium_source']) ?></p>
                                <p class="mb-1 small"><strong>Reason:</strong> <?= htmlspecialchars($targetUser['manual_premium_reason'] ?? 'None specified') ?></p>
                                <p class="mb-0 small"><strong>Expires:</strong> <?= $targetUser['manual_premium_expires'] ? date('M j, Y', strtotime($targetUser['manual_premium_expires'])) : 'Never (Permanent)' ?></p>
                            </div>
                            
                            <form action="<?= APP_URL ?>/actions/remove-premium" method="POST">
                                <?= csrfField() ?>
                                <input type="hidden" name="user_id" value="<?= $targetUser['id'] ?>">
                                <button type="submit" class="btn btn-danger fw-bold px-4" onclick="return confirm('Are you sure you want to revoke Premium access?')">
                                    Revoke Premium Access
                                </button>
                            </form>
                        <?php else: ?>
                            <p class="text-muted mb-4">You can manually grant this user Premium access without a Stripe subscription. This overrides their current plan.</p>
                            
                            <form action="<?= APP_URL ?>/actions/grant-premium" method="POST" class="bg-light p-4 rounded-3">
                                <?= csrfField() ?>
                                <input type="hidden" name="user_id" value="<?= $targetUser['id'] ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label fw-medium">Duration</label>
                                    <select name="duration" class="form-select" required>
                                        <option value="30">30 Days</option>
                                        <option value="90">90 Days</option>
                                        <option value="365">1 Year</option>
                                        <option value="permanent">Permanent</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-medium">Reason (Optional)</label>
                                    <input type="text" name="reason" class="form-control" placeholder="e.g. Customer Support, Promotion">
                                </div>
                                
                                <button type="submit" class="btn btn-warning fw-bold px-4">
                                    <i class="bi bi-gift-fill me-2"></i> Grant Premium Access
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
