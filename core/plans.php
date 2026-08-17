<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/auth.php';

/**
 * Returns the effective plan limits for a user, resolving Admin, Manual Premium, Stripe, and Free.
 */
function getUserEffectivePlan($userId = null) {
    if (!$userId && isLoggedIn()) {
        $userId = $_SESSION['user_id'];
    }
    
    if (!$userId) return null;
    
    $db = db();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!$user) return null;
    
    // Check if user is admin - automatic highest plan
    if ($user['role'] === 'admin') {
        $stmt = $db->query("SELECT * FROM plans ORDER BY priority DESC LIMIT 1");
        return $stmt->fetch();
    }
    
    // Check for active manual premium override
    if ($user['manual_premium'] == 1 && (is_null($user['manual_premium_expires']) || strtotime($user['manual_premium_expires']) > time())) {
        $stmt = $db->query("SELECT * FROM plans WHERE slug = 'premium' LIMIT 1");
        $plan = $stmt->fetch();
        if ($plan) return $plan;
    }
    
    // Fall back to user's assigned plan (managed by Stripe or default Free)
    $stmt = $db->prepare("SELECT * FROM plans WHERE id = ?");
    $stmt->execute([$user['plan_id']]);
    return $stmt->fetch();
}

function getPlanBySlug($slug) {
    $db = db();
    $stmt = $db->prepare("SELECT * FROM plans WHERE slug = ?");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}
