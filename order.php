<?php
/**
 * BWM DIGITAL STORE - Order Processing
 * Handles product purchases with wallet system
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    if ($action === 'create_order') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        if (!isset($_POST['product_id']) || empty($_POST['product_id'])) {
            throw new Exception('Product ID is required');
        }

        $buyerId = getCurrentUserId();
        $productId = intval($_POST['product_id']);

        // Check if already purchased
        $stmt = $pdo->prepare("SELECT id FROM orders WHERE buyer_id = ? AND product_id = ?");
        $stmt->execute([$buyerId, $productId]);
        if ($stmt->fetch()) {
            throw new Exception('You have already purchased this product');
        }

        // Get product details
        $stmt = $pdo->prepare("SELECT p.*, s.user_id as seller_user_id FROM products p LEFT JOIN sellers s ON p.seller_id = s.user_id WHERE p.id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if (!$product) {
            throw new Exception('Product not found');
        }

        if ($product['seller_user_id'] == $buyerId) {
            throw new Exception('You cannot buy your own product');
        }

        // Get buyer wallet balance
        $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE id = ?");
        $stmt->execute([$buyerId]);
        $buyer = $stmt->fetch();

        if (!$buyer) {
            throw new Exception('User not found');
        }

        if ($buyer['wallet_balance'] < $product['price']) {
            throw new Exception('Insufficient wallet balance. Please add money to your wallet.');
        }

        // Get platform fee
        $stmt = $pdo->query("SELECT platform_fee FROM settings LIMIT 1");
        $settings = $stmt->fetch();
        $platformFeePercent = $settings['platform_fee'] ?? 10.00;
        $platformFee = ($product['price'] * $platformFeePercent) / 100;
        $sellerAmount = $product['price'] - $platformFee;

        // Start transaction
        $pdo->beginTransaction();

        try {
            // Deduct from buyer wallet
            $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
            $stmt->execute([$product['price'], $buyerId]);

            // Credit seller wallet
            $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
            $stmt->execute([$sellerAmount, $product['seller_user_id']]);

            // Create order
            $stmt = $pdo->prepare("INSERT INTO orders (buyer_id, product_id, amount) VALUES (?, ?, ?)");
            $stmt->execute([$buyerId, $productId, $product['price']]);

            // Record buyer transaction
            $stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, amount, type, fee) VALUES (?, ?, ?, 'purchase', ?)");
            $stmt->execute([$buyerId, $product['seller_user_id'], $product['price'], $platformFee]);

            // Record seller transaction
            $stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, amount, type, fee) VALUES (?, ?, ?, 'sale', ?)");
            $stmt->execute([$buyerId, $product['seller_user_id'], $sellerAmount, $platformFee]);

            // Update platform earnings
            $stmt = $pdo->prepare("UPDATE platform_earnings SET total = total + ? WHERE id = 1");
            $stmt->execute([$platformFee]);

            $pdo->commit();

            $response['success'] = true;
            $response['message'] = 'Purchase successful! You can now download the product.';
            $response['order_id'] = $pdo->lastInsertId();

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }

    } elseif ($action === 'get_orders') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        $userId = getCurrentUserId();
        $stmt = $pdo->prepare("SELECT o.*, p.title, p.img_url, p.download_url, s.store_name 
                               FROM orders o 
                               LEFT JOIN products p ON o.product_id = p.id 
                               LEFT JOIN sellers s ON p.seller_id = s.user_id 
                               WHERE o.buyer_id = ? 
                               ORDER BY o.created_at DESC");
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll();

        $response['success'] = true;
        $response['orders'] = $orders;

    } elseif ($action === 'check_purchase') {
        if (!isLoggedIn()) {
            $response['success'] = true;
            $response['purchased'] = false;
            echo json_encode($response);
            exit;
        }

        if (!isset($_GET['product_id']) || empty($_GET['product_id'])) {
            throw new Exception('Product ID is required');
        }

        $userId = getCurrentUserId();
        $productId = intval($_GET['product_id']);

        $stmt = $pdo->prepare("SELECT id FROM orders WHERE buyer_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        $order = $stmt->fetch();

        $response['success'] = true;
        $response['purchased'] = $order ? true : false;

    } else {
        throw new Exception('Invalid action');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
