<?php
require_once __DIR__ . '/database.php';

// Initialize session securely
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}

/**
 * Ensures a guest token exists and returns the hash.
 * This is used for server-side guest tracking.
 */
function getGuestTokenHash() {
    $db = db();
    
    // Check if we already have a guest token in cookie
    if (isset($_COOKIE[GUEST_TOKEN_COOKIE])) {
        $token = $_COOKIE[GUEST_TOKEN_COOKIE];
    } else {
        // Generate new secure token
        $token = bin2hex(random_bytes(32));
        setcookie(GUEST_TOKEN_COOKIE, $token, time() + GUEST_TOKEN_EXPIRY, '/', '', false, true);
    }
    
    $tokenHash = hash('sha256', $token);
    
    // Ensure it exists in the database
    $stmt = $db->prepare("SELECT id FROM guest_usage WHERE guest_token_hash = ?");
    $stmt->execute([$tokenHash]);
    
    if ($stmt->rowCount() === 0) {
        $expires = date('Y-m-d H:i:s', time() + GUEST_TOKEN_EXPIRY);
        $insert = $db->prepare("INSERT INTO guest_usage (guest_token_hash, expires_at) VALUES (?, ?)");
        $insert->execute([$tokenHash, $expires]);
    }
    
    return $tokenHash;
}
