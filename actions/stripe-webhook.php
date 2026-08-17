<?php
// Mock Stripe Webhook endpoint
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/database.php';

// Retrieve the request's body and parse it as JSON
$payload = @file_get_contents('php://input');
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

// In a real environment, verify signature using stripe-php library
// $event = \Stripe\Webhook::constructEvent($payload, $sig_header, STRIPE_WEBHOOK_SECRET);

$event = json_decode($payload, true);

if (!$event) {
    http_response_code(400);
    exit();
}

$db = db();

switch ($event['type']) {
    case 'checkout.session.completed':
        $session = $event['data']['object'];
        
        // Fulfill the purchase...
        // Find user by customer email, update plan, etc.
        break;
        
    case 'customer.subscription.deleted':
        $subscription = $event['data']['object'];
        // Downgrade user to free plan
        $stmt = $db->prepare("UPDATE users SET plan_id = 1, subscription_status = 'canceled' WHERE stripe_subscription_id = ?");
        $stmt->execute([$subscription['id']]);
        break;
        
    default:
        // Unexpected event type
        break;
}

http_response_code(200);
