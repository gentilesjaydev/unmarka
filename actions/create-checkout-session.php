<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../services/StripeService.php';

requireLogin();
$user = getCurrentUser();

if (!isset($_GET['plan_id'])) {
    header("Location: " . APP_URL . "/pricing.php");
    exit;
}

$planId = intval($_GET['plan_id']);

$db = db();
$stmt = $db->prepare("SELECT * FROM plans WHERE id = ? AND is_active = 1");
$stmt->execute([$planId]);
$plan = $stmt->fetch();

if (!$plan || $plan['price'] <= 0) {
    header("Location: " . APP_URL . "/pricing.php");
    exit;
}

// In a real environment we'd use Stripe's price ID
$stripePriceId = $plan['stripe_price_id'] ?? 'price_dummy';

try {
    $session = StripeService::createCheckoutSession($stripePriceId, $user['id'], $user['email'], $planId);
    
    // Redirect to Stripe (or our simulated success page)
    header("Location: " . $session['url']);
    exit;
} catch (Exception $e) {
    // Log error
    die("Payment initialization failed: " . $e->getMessage());
}
