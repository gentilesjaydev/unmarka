<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/database.php';

class StripeService {
    
    /**
     * Mock Stripe API call since we don't have composer/stripe-php loaded
     * In a real environment, you'd use \Stripe\StripeClient
     */
    public static function createCheckoutSession($priceId, $userId, $email, $planId) {
        // Since this is a demo, we will simulate a successful session creation
        // normally this would curl to api.stripe.com/v1/checkout/sessions
        
        $sessionId = 'cs_test_' . bin2hex(random_bytes(16));
        $paymentId = 'pay_' . bin2hex(random_bytes(8));
        
        // Save pending payment record to database for webhook simulation
        $db = db();
        $stmt = $db->prepare("INSERT INTO payments (user_id, stripe_payment_id, amount, status, payment_type) VALUES (?, ?, 0, 'pending', 'subscription')");
        $stmt->execute([$userId, $paymentId]);
        
        // To make the demo work smoothly, we'll immediately upgrade the user
        // as if the webhook fired.
        self::simulateWebhookSuccess($userId, $planId, $sessionId);
        
        return [
            'id' => $sessionId,
            'url' => APP_URL . "/public/success.php?session_id=" . $sessionId
        ];
    }
    
    public static function simulateWebhookSuccess($userId, $planId, $sessionId) {
        $db = db();
        
        // Calculate subscription dates
        $start = date('Y-m-d H:i:s');
        $end = date('Y-m-d H:i:s', strtotime('+1 month'));
        
        // Update user
        $stmt = $db->prepare("UPDATE users SET plan_id = ?, subscription_status = 'active', subscription_start = ?, subscription_end = ?, stripe_subscription_id = ? WHERE id = ?");
        $stmt->execute([$planId, $start, $end, 'sub_' . bin2hex(random_bytes(8)), $userId]);
    }
}
