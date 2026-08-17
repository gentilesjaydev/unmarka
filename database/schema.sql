-- UNMARKA Database Schema

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    plan_id INT DEFAULT 1,
    stripe_customer_id VARCHAR(255) DEFAULT NULL,
    stripe_subscription_id VARCHAR(255) DEFAULT NULL,
    subscription_status VARCHAR(50) DEFAULT NULL,
    subscription_start DATETIME DEFAULT NULL,
    subscription_end DATETIME DEFAULT NULL,
    manual_premium TINYINT(1) DEFAULT 0,
    premium_source VARCHAR(50) DEFAULT NULL,
    manual_premium_expires DATETIME DEFAULT NULL,
    manual_premium_reason VARCHAR(255) DEFAULT NULL,
    granted_by INT DEFAULT NULL,
    granted_at DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(50) NOT NULL UNIQUE,
    price DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'PHP',
    billing_interval VARCHAR(20) DEFAULT 'month',
    monthly_limit INT DEFAULT NULL,
    is_unlimited TINYINT(1) DEFAULT 0,
    max_file_size INT NOT NULL, -- in bytes
    max_width INT NOT NULL,
    max_height INT NOT NULL,
    priority INT DEFAULT 0,
    features TEXT,
    stripe_price_id VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS usage_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    period_start DATETIME NOT NULL,
    period_end DATETIME NOT NULL,
    images_processed INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS guest_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    guest_token_hash VARCHAR(255) NOT NULL UNIQUE,
    usage_count INT DEFAULT 0,
    last_used_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS processing_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    guest_token_hash VARCHAR(255) DEFAULT NULL,
    original_filename VARCHAR(255) NOT NULL,
    result_filename VARCHAR(255) NOT NULL,
    file_size INT NOT NULL,
    processing_method VARCHAR(50) DEFAULT 'traditional',
    status ENUM('success', 'failed', 'processing') DEFAULT 'success',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    stripe_payment_id VARCHAR(255) DEFAULT NULL,
    stripe_customer_id VARCHAR(255) DEFAULT NULL,
    stripe_subscription_id VARCHAR(255) DEFAULT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10) DEFAULT 'PHP',
    status VARCHAR(50) NOT NULL,
    payment_type VARCHAR(50) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS admin_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    target_user_id INT NOT NULL,
    action VARCHAR(100) NOT NULL,
    old_plan INT DEFAULT NULL,
    new_plan INT DEFAULT NULL,
    reason VARCHAR(255) DEFAULT NULL,
    expires_at DATETIME DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (target_user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Seed Initial Plans
INSERT IGNORE INTO plans (id, name, slug, price, currency, billing_interval, monthly_limit, is_unlimited, max_file_size, max_width, max_height, priority, features) VALUES
(1, 'Free', 'free', 0.00, 'USD', 'month', 10, 0, 5242880, 1500, 1500, 1, 'Basic processing speed, Standard support, 5MB file size limit, 1500px max resolution'),
(2, 'Pro', 'pro', 2.99, 'USD', 'month', 100, 0, 15728640, 3000, 3000, 2, 'Faster processing, Priority support, 15MB file size limit, 3000px max resolution, Remove watermarks easily'),
(3, 'Premium', 'premium', 7.99, 'USD', 'month', NULL, 1, 31457280, 6000, 6000, 3, 'Unlimited processing, Maximum priority, 30MB file size limit, 6000px max resolution, Commercial usage rights');

-- Seed Admin User (password is 'admin123')
INSERT IGNORE INTO users (id, name, email, password, role, plan_id) VALUES
(1, 'Admin', 'admin@unmarka.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 3);
