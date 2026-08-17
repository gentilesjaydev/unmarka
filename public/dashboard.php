<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/plans.php';
require_once __DIR__ . '/../core/usage.php';

requireLogin();

$user = getCurrentUser();
$plan = getUserEffectivePlan($user['id']);
$allowance = checkUserProcessingAllowance($user['id']);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-1">Welcome back, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?></h2>
            <p class="text-muted mb-0">Manage your account and view your processing usage.</p>
        </div>
        <a href="<?= APP_URL ?>/public/editor" class="btn btn-primary fw-bold px-4 shadow-sm">
            <i class="bi bi-magic me-2"></i> Open Editor
        </a>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="fw-bold mb-0">Current Plan</h5>
                        <i class="bi bi-star-fill text-warning fs-4"></i>
                    </div>
                    
                    <h2 class="display-6 fw-bold text-primary mb-1"><?= htmlspecialchars($plan['name']) ?></h2>
                    
                    <?php if ($user['role'] === 'admin'): ?>
                        <span class="badge bg-danger mb-3">ADMIN ACCESS</span>
                    <?php elseif ($user['manual_premium'] == 1): ?>
                        <span class="badge bg-info text-dark mb-3">Admin Granted Premium</span>
                    <?php else: ?>
                        <span class="badge bg-secondary mb-3">Active Subscription</span>
                    <?php endif; ?>
                    
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Max File Size: <?= round($plan['max_file_size']/1024/1024) ?> MB</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i> Max Resolution: <?= $plan['max_width'] ?>x<?= $plan['max_height'] ?></li>
                    </ul>
                    
                    <a href="<?= APP_URL ?>/pricing" class="btn btn-outline-primary w-100 fw-bold">View Plans</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold mb-0">Monthly Usage</h5>
                        <i class="bi bi-graph-up text-primary fs-4"></i>
                    </div>
                    
                    <div class="flex-grow-1 d-flex flex-column justify-content-center">
                        <?php if ($allowance['is_unlimited']): ?>
                            <div class="text-center">
                                <h1 class="display-3 fw-bolder text-success mb-2"><i class="bi bi-infinity"></i></h1>
                                <h4>Unlimited Processing</h4>
                                <p class="text-muted">You have no limits on monthly image processing.</p>
                            </div>
                        <?php else: ?>
                            <?php 
                                $used = $allowance['used'];
                                $limit = $allowance['limit'];
                                $percentage = ($limit > 0) ? min(100, round(($used / $limit) * 100)) : 100;
                                
                                $barClass = 'bg-primary';
                                if ($percentage > 80) $barClass = 'bg-warning';
                                if ($percentage >= 100) $barClass = 'bg-danger';
                            ?>
                            <div class="d-flex justify-content-between align-items-end mb-2">
                                <span class="fs-4 fw-bold"><?= $used ?> <span class="text-muted fs-6 fw-normal">images processed</span></span>
                                <span class="text-muted fw-medium"><?= $limit ?> limit</span>
                            </div>
                            
                            <div class="progress mb-3" style="height: 12px; border-radius: 6px;">
                                <div class="progress-bar <?= $barClass ?>" role="progressbar" style="width: <?= $percentage ?>%"></div>
                            </div>
                            
                            <?php if ($percentage >= 100): ?>
                                <div class="alert alert-danger border-0 rounded-3 py-2 mt-3 mb-0">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i> You have reached your monthly limit. <a href="<?= APP_URL ?>/pricing" class="fw-bold text-danger text-decoration-underline">Upgrade now</a>.
                                </div>
                            <?php else: ?>
                                <p class="text-muted small mt-2 mb-0">Usage resets at the beginning of each calendar month.</p>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <h4 class="fw-bold mb-4">Recent Activity</h4>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <?php
            $db = db();
            $stmt = $db->prepare("SELECT * FROM processing_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
            $stmt->execute([$user['id']]);
            $recent = $stmt->fetchAll();
            ?>
            
            <?php if (count($recent) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Date</th>
                                <th>File Name</th>
                                <th>Size</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent as $item): ?>
                            <tr>
                                <td class="ps-4 text-muted"><?= date('M j, Y g:i A', strtotime($item['created_at'])) ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($item['original_filename']) ?></td>
                                <td class="text-muted"><?= round($item['file_size'] / 1024, 1) ?> KB</td>
                                <td>
                                    <?php if($item['status'] === 'success'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Success</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">Failed</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if($item['status'] === 'success'): ?>
                                        <a href="<?= APP_URL ?>/storage/results/<?= $item['result_filename'] ?>" class="btn btn-sm btn-light border shadow-sm" download="unmarka_<?= htmlspecialchars($item['original_filename']) ?>">
                                            <i class="bi bi-download"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="p-3 text-center bg-light border-top">
                    <a href="<?= APP_URL ?>/public/history" class="text-decoration-none fw-bold text-primary">View Full History</a>
                </div>
            <?php else: ?>
                <div class="text-center p-5">
                    <div class="text-muted mb-3"><i class="bi bi-image display-4"></i></div>
                    <h5>No images processed yet</h5>
                    <p class="text-muted mb-4">Start by removing unwanted marks from your first image.</p>
                    <a href="<?= APP_URL ?>/public/editor" class="btn btn-primary fw-bold">Open Editor</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
