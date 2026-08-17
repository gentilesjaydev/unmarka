<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/csrf.php';
require_once __DIR__ . '/../core/database.php';
require_once __DIR__ . '/../core/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: " . APP_URL . "/public/register.php");
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $_SESSION['register_error'] = "Invalid CSRF token. Please try again.";
    header("Location: " . APP_URL . "/public/register.php");
    exit;
}

$name = sanitizeInput($_POST['name'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

if (empty($name) || empty($email) || empty($password)) {
    $_SESSION['register_error'] = "Please fill in all required fields.";
    header("Location: " . APP_URL . "/public/register.php");
    exit;
}

if (!validateEmail($email)) {
    $_SESSION['register_error'] = "Please enter a valid email address.";
    header("Location: " . APP_URL . "/public/register.php");
    exit;
}

if ($password !== $password_confirm) {
    $_SESSION['register_error'] = "Passwords do not match.";
    header("Location: " . APP_URL . "/public/register.php");
    exit;
}

if (strlen($password) < 8) {
    $_SESSION['register_error'] = "Password must be at least 8 characters long.";
    header("Location: " . APP_URL . "/public/register.php");
    exit;
}

$db = db();

// Check if email exists
$stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->rowCount() > 0) {
    $_SESSION['register_error'] = "An account with this email already exists.";
    header("Location: " . APP_URL . "/public/register.php");
    exit;
}

// Default to Free Plan (id=1)
$freePlanId = 1;

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare("INSERT INTO users (name, email, password, role, plan_id) VALUES (?, ?, ?, 'user', ?)");
if ($stmt->execute([$name, $email, $hashedPassword, $freePlanId])) {
    $userId = $db->lastInsertId();
    loginUser($userId, 'user');
    
    // Redirect to dashboard
    header("Location: " . APP_URL . "/public/dashboard.php");
    exit;
} else {
    $_SESSION['register_error'] = "Registration failed. Please try again later.";
    header("Location: " . APP_URL . "/public/register.php");
    exit;
}
