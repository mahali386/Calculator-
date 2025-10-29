<?php
/**
 * Core Reusable Functions
 * FireBattle Rewards
 */

/**
 * Sanitize input
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Get user by ID
 */
function get_user_by_id($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

/**
 * Get user wallet balance
 */
function get_wallet_balance($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT balance FROM wallets WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $wallet = $stmt->fetch();
    return $wallet ? $wallet['balance'] : 0;
}

/**
 * Update wallet balance
 */
function update_wallet($pdo, $user_id, $amount, $type = 'earn', $meta = '') {
    try {
        $pdo->beginTransaction();
        
        // Get or create wallet
        $stmt = $pdo->prepare("SELECT id, balance FROM wallets WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $wallet = $stmt->fetch();
        
        if (!$wallet) {
            $stmt = $pdo->prepare("INSERT INTO wallets (user_id, balance) VALUES (?, 0)");
            $stmt->execute([$user_id]);
            $wallet = ['balance' => 0];
        }
        
        // Update balance
        $new_balance = $wallet['balance'] + $amount;
        if ($new_balance < 0) {
            throw new Exception("Insufficient balance");
        }
        
        $stmt = $pdo->prepare("UPDATE wallets SET balance = ? WHERE user_id = ?");
        $stmt->execute([$new_balance, $user_id]);
        
        // Record transaction
        $stmt = $pdo->prepare("INSERT INTO transactions (user_id, type, amount, meta, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$user_id, $type, $amount, $meta]);
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

/**
 * Upload file
 */
function upload_file($file, $allowed_types = ['image/jpeg', 'image/png', 'image/jpg']) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'No file uploaded or upload error'];
    }
    
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'message' => 'File too large. Max 5MB'];
    }
    
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime, $allowed_types)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $ext;
    $destination = UPLOAD_DIR . $filename;
    
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename, 'url' => UPLOAD_URL . $filename];
    }
    
    return ['success' => false, 'message' => 'Failed to move uploaded file'];
}

/**
 * Generate referral code
 */
function generate_referral_code($length = 8) {
    return strtoupper(substr(md5(uniqid(rand(), true)), 0, $length));
}

/**
 * Time ago format
 */
function time_ago($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) return $diff . ' seconds ago';
    if ($diff < 3600) return floor($diff / 60) . ' minutes ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    
    return date('M d, Y', $timestamp);
}

/**
 * Format currency
 */
function format_coins($amount) {
    return number_format($amount) . ' FC';
}

/**
 * Get site settings
 */
function get_settings($pdo) {
    $stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
    return $stmt->fetch();
}

/**
 * Check daily task limit
 */
function check_task_limit($pdo, $user_id, $task_id, $daily_limit) {
    if ($daily_limit <= 0) return true;
    
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as count 
        FROM task_attempts 
        WHERE user_id = ? AND task_id = ? AND DATE(submitted_at) = CURDATE()
    ");
    $stmt->execute([$user_id, $task_id]);
    $result = $stmt->fetch();
    
    return $result['count'] < $daily_limit;
}

/**
 * Get user IP
 */
function get_user_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * Prevent multiple accounts from same IP (basic check)
 */
function check_ip_abuse($pdo, $ip) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE last_ip = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 DAY)");
    $stmt->execute([$ip]);
    $result = $stmt->fetch();
    return $result['count'] < 3; // Max 3 accounts per IP per day
}
?>
