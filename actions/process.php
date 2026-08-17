<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/plans.php';
require_once __DIR__ . '/../core/usage.php';
require_once __DIR__ . '/../core/security.php';
require_once __DIR__ . '/../services/AIInpainting.php';
require_once __DIR__ . '/../services/FileService.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'error' => 'Invalid request method'], 405);
}

// Check usage allowance first
$allowance = checkUserProcessingAllowance();
if (!$allowance['allowed']) {
    jsonResponse(['success' => false, 'error' => 'Usage limit reached. Please upgrade your plan or create an account.'], 403);
}

// Get effective plan limits
$plan = getUserEffectivePlan();
if (!$plan && !isLoggedIn()) {
    // Guest fallback limits
    $plan = [
        'max_file_size' => 5 * 1024 * 1024,
        'max_width' => 1500,
        'max_height' => 1500
    ];
}

$imageB64 = $_POST['image_b64'] ?? '';
$maskB64 = $_POST['mask_b64'] ?? '';
$originalFilename = sanitizeInput($_POST['filename'] ?? 'upload.jpg');

if (empty($imageB64) || empty($maskB64)) {
    jsonResponse(['success' => false, 'error' => 'Missing image or mask data']);
}

// Save temporary files
$srcPath = FileService::base64ToImage($imageB64, UPLOAD_DIR, 'src_');
$maskPath = FileService::base64ToImage($maskB64, UPLOAD_DIR, 'mask_');

if (!$srcPath || !$maskPath) {
    if ($srcPath) unlink($srcPath);
    if ($maskPath) unlink($maskPath);
    jsonResponse(['success' => false, 'error' => 'Failed to process upload']);
}

// Validate file limits
if (!FileService::validateImageSizeAndResolution($srcPath, $plan['max_file_size'], $plan['max_width'], $plan['max_height'])) {
    unlink($srcPath);
    unlink($maskPath);
    $sizeMB = round($plan['max_file_size'] / 1024 / 1024);
    jsonResponse(['success' => false, 'error' => "Image exceeds plan limits. Max: {$sizeMB}MB, {$plan['max_width']}x{$plan['max_height']}px."]);
}

// Process
$resultFilename = uniqid('result_') . '.jpg';
$resultPath = RESULT_DIR . $resultFilename;

$processor = new AIInpainting();
try {
    $success = $processor->process($srcPath, $maskPath, $resultPath);
    
    if ($success) {
        // Increment usage
        incrementUsage();
        
        // Log history
        $db = db();
        $fileSize = filesize($srcPath);
        
        if (isLoggedIn()) {
            $stmt = $db->prepare("INSERT INTO processing_history (user_id, original_filename, result_filename, file_size) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $originalFilename, $resultFilename, $fileSize]);
        } else {
            $tokenHash = getGuestTokenHash();
            $stmt = $db->prepare("INSERT INTO processing_history (guest_token_hash, original_filename, result_filename, file_size) VALUES (?, ?, ?, ?)");
            $stmt->execute([$tokenHash, $originalFilename, $resultFilename, $fileSize]);
        }
        
        // Cleanup temps
        unlink($srcPath);
        unlink($maskPath);
        
        // Ensure app url doesn't have trailing slash if not needed
        $url = rtrim(APP_URL, '/');
        
        // Provide the result image via a secure wrapper or direct access if storage is public
        // Assuming storage/results is accessible for this prototype, otherwise we'd need a proxy script
        jsonResponse([
            'success' => true, 
            'result_url' => $url . '/storage/results/' . $resultFilename 
        ]);
        
    } else {
        throw new Exception("Inpainting failed internally.");
    }
} catch (Exception $e) {
    if (file_exists($srcPath)) unlink($srcPath);
    if (file_exists($maskPath)) unlink($maskPath);
    if (file_exists($resultPath)) unlink($resultPath);
    jsonResponse(['success' => false, 'error' => 'Processing failed: ' . $e->getMessage()]);
}
