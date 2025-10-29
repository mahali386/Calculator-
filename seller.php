<?php
/**
 * BWM DIGITAL STORE - Seller Management
 * Handles seller registration and product management
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    if ($action === 'become_seller') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        if (!isset($_POST['store_name']) || empty(trim($_POST['store_name']))) {
            throw new Exception('Store name is required');
        }
        if (!isset($_POST['upi_id']) || empty(trim($_POST['upi_id']))) {
            throw new Exception('UPI ID is required');
        }

        $userId = getCurrentUserId();
        $storeName = sanitize($_POST['store_name']);
        $upiId = sanitize($_POST['upi_id']);
        $profileImg = isset($_POST['profile_img']) ? sanitize($_POST['profile_img']) : 'https://via.placeholder.com/150';

        // Check if already a seller
        $stmt = $pdo->prepare("SELECT id FROM sellers WHERE user_id = ?");
        $stmt->execute([$userId]);
        if ($stmt->fetch()) {
            throw new Exception('You are already a seller');
        }

        // Start transaction
        $pdo->beginTransaction();

        try {
            // Create seller record
            $stmt = $pdo->prepare("INSERT INTO sellers (user_id, store_name, upi_id, profile_img, verified) VALUES (?, ?, ?, ?, 1)");
            $stmt->execute([$userId, $storeName, $upiId, $profileImg]);

            // Update user role
            $stmt = $pdo->prepare("UPDATE users SET role = 'seller' WHERE id = ?");
            $stmt->execute([$userId]);

            // Update session
            $_SESSION['role'] = 'seller';

            $pdo->commit();

            $response['success'] = true;
            $response['message'] = 'Congratulations! You are now a seller.';

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }

    } elseif ($action === 'get_seller_info') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        $userId = getCurrentUserId();
        $stmt = $pdo->prepare("SELECT * FROM sellers WHERE user_id = ?");
        $stmt->execute([$userId]);
        $seller = $stmt->fetch();

        $response['success'] = true;
        $response['seller'] = $seller;
        $response['is_seller'] = $seller ? true : false;

    } elseif ($action === 'update_seller') {
        if (!hasRole('seller') && !hasRole('admin')) {
            throw new Exception('Seller access required');
        }

        $userId = getCurrentUserId();
        $storeName = isset($_POST['store_name']) ? sanitize($_POST['store_name']) : null;
        $upiId = isset($_POST['upi_id']) ? sanitize($_POST['upi_id']) : null;
        $profileImg = isset($_POST['profile_img']) ? sanitize($_POST['profile_img']) : null;

        $updates = [];
        $params = [];

        if ($storeName) {
            $updates[] = "store_name = ?";
            $params[] = $storeName;
        }
        if ($upiId) {
            $updates[] = "upi_id = ?";
            $params[] = $upiId;
        }
        if ($profileImg) {
            $updates[] = "profile_img = ?";
            $params[] = $profileImg;
        }

        if (empty($updates)) {
            throw new Exception('No fields to update');
        }

        $params[] = $userId;
        $sql = "UPDATE sellers SET " . implode(', ', $updates) . " WHERE user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $response['success'] = true;
        $response['message'] = 'Seller information updated';

    } elseif ($action === 'get_earnings') {
        if (!hasRole('seller') && !hasRole('admin')) {
            throw new Exception('Seller access required');
        }

        $userId = getCurrentUserId();
        
        // Get total earnings
        $stmt = $pdo->prepare("SELECT SUM(amount) as total FROM transactions WHERE receiver_id = ? AND type = 'sale'");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        $totalEarnings = $result['total'] ?? 0.00;

        // Get total sales count
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM orders o LEFT JOIN products p ON o.product_id = p.id WHERE p.seller_id = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        $totalSales = $result['count'] ?? 0;

        $response['success'] = true;
        $response['total_earnings'] = $totalEarnings;
        $response['total_sales'] = $totalSales;

    } else {
        throw new Exception('Invalid action');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
