<?php
// UNMARKA Configuration

// Set timezone
date_default_timezone_set('UTC');

// Display errors for development (should be disabled in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Base URL (Change for production)
define('APP_URL', 'http://localhost/Unmarka');

// Load environment variables from .env if it exists
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $envVars = parse_ini_file($envFile);
    foreach ($envVars as $key => $value) {
        putenv("$key=$value");
        $_ENV[$key] = $value;
    }
}

define('REPLICATE_API_TOKEN', $_ENV['REPLICATE_API_TOKEN'] ?? getenv('REPLICATE_API_TOKEN') ?? '');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'unmarka');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Stripe Configuration (Test Keys)
define('STRIPE_PUBLIC_KEY', 'pk_test_placeholder');
define('STRIPE_SECRET_KEY', 'sk_test_mock_secret_key');
define('STRIPE_WEBHOOK_SECRET', 'whsec_mock_webhook_secret');

// AI Integration Settings
define('IOPAINT_URL', 'http://127.0.0.1:8080');

// Application Settings
define('MAX_GUEST_REMOVALS', 3);
define('GUEST_TOKEN_COOKIE', 'unmarka_guest_session');
define('GUEST_TOKEN_EXPIRY', 60 * 60 * 24 * 30); // 30 days

// Path Configuration
define('UPLOAD_DIR', __DIR__ . '/../storage/uploads/');
define('RESULT_DIR', __DIR__ . '/../storage/results/');

// Ensure storage directories exist
if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
if (!is_dir(RESULT_DIR)) mkdir(RESULT_DIR, 0755, true);
