<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/csrf.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . APP_URL . "/admin/users.php");
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    die("Invalid CSRF token.");
}

$targetUserId = intval($_POST['user_id'] ?? 0);

if (!$targetUserId) {
    header("Location: " . APP_URL . "/admin/users.php");
    exit;
}

$db = db();
$stmt = $db->prepare("UPDATE users SET manual_premium = 0, premium_source = NULL, manual_premium_expires = NULL, manual_premium_reason = NULL WHERE id = ?");
$stmt->execute([$targetUserId]);

// Log admin action
$stmt = $db->prepare("INSERT INTO admin_actions (admin_id, target_user_id, action) VALUES (?, ?, 'REVOKE_PREMIUM')");
$stmt->execute([$_SESSION['user_id'], $targetUserId]);

header("Location: " . APP_URL . "/admin/user-details.php?id=" . $targetUserId);
exit;
