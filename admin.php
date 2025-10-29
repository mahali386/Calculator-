<?php
/**
 * BWM DIGITAL STORE - Admin Operations
 * Handles admin-specific operations
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    if (!hasRole('admin')) {
        throw new Exception('Admin access required');
    }

    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    if ($action === 'get_stats') {
        // Get total users
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $totalUsers = $stmt->fetch()['count'];

        // Get total sellers
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM sellers");
        $totalSellers = $stmt->fetch()['count'];

        // Get total products
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
        $totalProducts = $stmt->fetch()['count'];

        // Get pending wallet requests
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM wallet_requests WHERE status = 'pending'");
        $pendingWalletRequests = $stmt->fetch()['count'];

        // Get pending withdraw requests
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM withdraw_requests WHERE status = 'pending'");
        $pendingWithdrawRequests = $stmt->fetch()['count'];

        // Get platform earnings
        $stmt = $pdo->query("SELECT total FROM platform_earnings LIMIT 1");
        $platformEarnings = $stmt->fetch()['total'] ?? 0.00;

        // Get total orders
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM orders");
        $totalOrders = $stmt->fetch()['count'];

        $response['success'] = true;
        $response['stats'] = [
            'total_users' => $totalUsers,
            'total_sellers' => $totalSellers,
            'total_products' => $totalProducts,
            'pending_wallet_requests' => $pendingWalletRequests,
            'pending_withdraw_requests' => $pendingWithdrawRequests,
            'platform_earnings' => $platformEarnings,
            'total_orders' => $totalOrders
        ];

    } elseif ($action === 'get_all_users') {
        $stmt = $pdo->query("SELECT id, name, email, role, wallet_balance, created_at FROM users ORDER BY created_at DESC");
        $users = $stmt->fetchAll();

        $response['success'] = true;
        $response['users'] = $users;

    } elseif ($action === 'get_all_products') {
        $stmt = $pdo->query("SELECT p.*, s.store_name, u.name as seller_name 
                             FROM products p 
                             LEFT JOIN sellers s ON p.seller_id = s.user_id 
                             LEFT JOIN users u ON s.user_id = u.id 
                             ORDER BY p.created_at DESC");
        $products = $stmt->fetchAll();

        $response['success'] = true;
        $response['products'] = $products;

    } elseif ($action === 'get_wallet_requests') {
        $stmt = $pdo->query("SELECT w.*, u.name, u.email 
                             FROM wallet_requests w 
                             LEFT JOIN users u ON w.user_id = u.id 
                             ORDER BY w.created_at DESC");
        $requests = $stmt->fetchAll();

        $response['success'] = true;
        $response['requests'] = $requests;

    } elseif ($action === 'get_withdraw_requests') {
        $stmt = $pdo->query("SELECT w.*, u.name, u.email, s.store_name 
                             FROM withdraw_requests w 
                             LEFT JOIN users u ON w.seller_id = u.id 
                             LEFT JOIN sellers s ON w.seller_id = s.user_id 
                             ORDER BY w.created_at DESC");
        $requests = $stmt->fetchAll();

        $response['success'] = true;
        $response['requests'] = $requests;

    } elseif ($action === 'update_settings') {
        $updates = [];
        $params = [];

        if (isset($_POST['splash_logo'])) {
            $updates[] = "splash_logo = ?";
            $params[] = sanitize($_POST['splash_logo']);
        }
        if (isset($_POST['splash_text'])) {
            $updates[] = "splash_text = ?";
            $params[] = sanitize($_POST['splash_text']);
        }
        if (isset($_POST['platform_fee']) && floatval($_POST['platform_fee']) >= 0) {
            $updates[] = "platform_fee = ?";
            $params[] = floatval($_POST['platform_fee']);
        }
        if (isset($_POST['qr_image'])) {
            $updates[] = "qr_image = ?";
            $params[] = sanitize($_POST['qr_image']);
        }

        if (empty($updates)) {
            throw new Exception('No fields to update');
        }

        $sql = "UPDATE settings SET " . implode(', ', $updates) . " WHERE id = 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $response['success'] = true;
        $response['message'] = 'Settings updated successfully';

    } elseif ($action === 'get_settings') {
        $stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
        $settings = $stmt->fetch();

        $response['success'] = true;
        $response['settings'] = $settings;

    } elseif ($action === 'delete_user') {
        if (!isset($_POST['user_id']) || empty($_POST['user_id'])) {
            throw new Exception('User ID is required');
        }

        $userId = intval($_POST['user_id']);

        // Prevent deleting self
        if ($userId == getCurrentUserId()) {
            throw new Exception('You cannot delete your own account');
        }

        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);

        $response['success'] = true;
        $response['message'] = 'User deleted successfully';

    } else {
        throw new Exception('Invalid action');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
