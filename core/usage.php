<?php
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/plans.php';

function checkUserProcessingAllowance($userId = null) {
    if (!$userId && isLoggedIn()) {
        $userId = $_SESSION['user_id'];
    }
    
    if (!$userId) {
        // Guest mode
        $tokenHash = getGuestTokenHash();
        $db = db();
        $stmt = $db->prepare("SELECT usage_count FROM guest_usage WHERE guest_token_hash = ?");
        $stmt->execute([$tokenHash]);
        $guest = $stmt->fetch();
        
        return [
            'allowed' => ($guest && $guest['usage_count'] < MAX_GUEST_REMOVALS),
            'limit' => MAX_GUEST_REMOVALS,
            'used' => $guest ? $guest['usage_count'] : 0,
            'is_unlimited' => false,
            'type' => 'guest'
        ];
    }
    
    // Registered User
    $plan = getUserEffectivePlan($userId);
    if (!$plan) return ['allowed' => false];
    
    if ($plan['is_unlimited'] == 1) {
        return [
            'allowed' => true,
            'limit' => null,
            'used' => null,
            'is_unlimited' => true,
            'type' => 'user'
        ];
    }
    
    $db = db();
    // Get usage for current month
    $periodStart = date('Y-m-01 00:00:00');
    $periodEnd = date('Y-m-t 23:59:59');
    
    $stmt = $db->prepare("SELECT COALESCE(SUM(images_processed), 0) as total FROM usage_records WHERE user_id = ? AND period_start >= ? AND period_end <= ?");
    $stmt->execute([$userId, $periodStart, $periodEnd]);
    $result = $stmt->fetch();
    $used = (int)$result['total'];
    
    return [
        'allowed' => ($used < $plan['monthly_limit']),
        'limit' => $plan['monthly_limit'],
        'used' => $used,
        'is_unlimited' => false,
        'type' => 'user'
    ];
}

function incrementUsage($userId = null) {
    $db = db();
    
    if (!$userId && isLoggedIn()) {
        $userId = $_SESSION['user_id'];
    }
    
    if (!$userId) {
        // Increment guest usage
        $tokenHash = getGuestTokenHash();
        $stmt = $db->prepare("UPDATE guest_usage SET usage_count = usage_count + 1, last_used_at = NOW() WHERE guest_token_hash = ?");
        $stmt->execute([$tokenHash]);
        return;
    }
    
    // User usage
    $periodStart = date('Y-m-01 00:00:00');
    $periodEnd = date('Y-m-t 23:59:59');
    
    // Check if record exists for this period
    $stmt = $db->prepare("SELECT id FROM usage_records WHERE user_id = ? AND period_start = ?");
    $stmt->execute([$userId, $periodStart]);
    
    if ($stmt->rowCount() > 0) {
        $update = $db->prepare("UPDATE usage_records SET images_processed = images_processed + 1 WHERE user_id = ? AND period_start = ?");
        $update->execute([$userId, $periodStart]);
    } else {
        $insert = $db->prepare("INSERT INTO usage_records (user_id, period_start, period_end, images_processed) VALUES (?, ?, ?, 1)");
        $insert->execute([$userId, $periodStart, $periodEnd]);
    }
}
