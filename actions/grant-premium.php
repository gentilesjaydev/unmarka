<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/security.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . APP_URL . "/admin/users.php");
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    die("Invalid CSRF token.");
}

$targetUserId = intval($_POST['user_id'] ?? 0);
$duration = $_POST['duration'] ?? '30';
$reason = sanitizeInput($_POST['reason'] ?? 'Admin Override');

if (!$targetUserId) {
    header("Location: " . APP_URL . "/admin/users.php");
    exit;
}

$expiresAt = null;
if ($duration !== 'permanent') {
    $days = intval($duration);
    if ($days > 0) {
        $expiresAt = date('Y-m-d H:i:s', strtotime("+$days days"));
    }
}

$db = db();
$stmt = $db->prepare("UPDATE users SET manual_premium = 1, premium_source = 'ADMIN', manual_premium_expires = ?, manual_premium_reason = ?, granted_by = ?, granted_at = NOW() WHERE id = ? AND role != 'admin'");
$stmt->execute([$expiresAt, $reason, $_SESSION['user_id'], $targetUserId]);

// Log admin action
$stmt = $db->prepare("INSERT INTO admin_actions (admin_id, target_user_id, action, reason, expires_at) VALUES (?, ?, 'GRANT_PREMIUM', ?, ?)");
$stmt->execute([$_SESSION['user_id'], $targetUserId, $reason, $expiresAt]);

header("Location: " . APP_URL . "/admin/user-details.php?id=" . $targetUserId);
exit;
