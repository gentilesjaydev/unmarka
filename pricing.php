<?php
require_once __DIR__ . '/core/database.php';
session_start();

$db = db();
$stmt = $db->query("SELECT * FROM plans WHERE is_active = 1 ORDER BY price ASC");
$plans = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bolder">Simple, Transparent Pricing</h1>
        <p class="text-muted fs-5">Choose the perfect plan for your image processing needs.</p>
    </div>

    <div class="row justify-content-center g-4">
        <?php foreach ($plans as $plan): 
            $isPremium = $plan['slug'] === 'premium';
            $features = explode(',', $plan['features']);
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 pricing-card <?= $isPremium ? 'premium shadow' : 'border-0 shadow-sm' ?>">
                <?php if ($isPremium): ?>
                    <div class="pricing-badge text-uppercase">Best Value</div>
                <?php endif; ?>
                
                <div class="card-body p-4 d-flex flex-column">
                    <h4 class="fw-bold text-center mb-1 text-uppercase"><?= htmlspecialchars($plan['name']) ?></h4>
                    <div class="text-center mb-4">
                        <span class="display-5 fw-bolder">$<?= number_format($plan['price'], 0) ?></span>
                        <span class="text-muted">/<?= $plan['billing_interval'] ?></span>
                    </div>
                    
                    <ul class="list-unstyled mb-4 flex-grow-1">
                        <?php foreach ($features as $feature): ?>
                        <li class="mb-3 d-flex align-items-start">
                            <i class="bi bi-check-circle-fill text-primary me-2 mt-1"></i>
                            <span><?= htmlspecialchars(trim($feature)) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    
                    <?php if (isLoggedIn()): ?>
                        <?php if (isset($_SESSION['user_plan_id']) && $_SESSION['user_plan_id'] == $plan['id']): ?>
                            <button class="btn btn-outline-secondary w-100 fw-bold" disabled>Current Plan</button>
                        <?php else: ?>
                            <?php if ($plan['price'] > 0): ?>
                                <a href="<?= APP_URL ?>/actions/create-checkout-session.php?plan_id=<?= $plan['id'] ?>" class="btn <?= $isPremium ? 'btn-primary' : 'btn-outline-primary' ?> w-100 fw-bold">Upgrade to <?= htmlspecialchars($plan['name']) ?></a>
                            <?php else: ?>
                                <a href="<?= APP_URL ?>/public/profile" class="btn btn-outline-primary w-100 fw-bold">Manage Account</a>
                            <?php endif; ?>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/public/register" class="btn <?= $isPremium ? 'btn-primary' : 'btn-outline-primary' ?> w-100 fw-bold">Get Started</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <div class="text-center mt-5">
        <p class="text-muted fw-medium">All plans include secure processing. Unlimited means no monthly processing limits.</p>
        <p class="text-muted small">Technical constraints on file size and resolution remain active to ensure platform stability.</p>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
