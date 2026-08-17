<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . APP_URL . "/public/login.php");
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $_SESSION['login_error'] = "Invalid CSRF token. Please try again.";
    header("Location: " . APP_URL . "/public/login.php");
    exit;
}

$email = sanitizeInput($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = "Please fill in all fields.";
    header("Location: " . APP_URL . "/public/login.php");
    exit;
}

$db = db();
$stmt = $db->prepare("SELECT id, password, role FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['password'])) {
    loginUser($user['id'], $user['role']);
    
    // Redirect to dashboard or admin based on role
    if ($user['role'] === 'admin') {
        header("Location: " . APP_URL . "/admin/index.php");
    } else {
        header("Location: " . APP_URL . "/public/dashboard.php");
    }
    exit;
} else {
    $_SESSION['login_error'] = "Invalid email or password.";
    header("Location: " . APP_URL . "/public/login.php");
    exit;
}
