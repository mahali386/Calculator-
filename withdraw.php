<?php
/**
 * BWM DIGITAL STORE - Withdrawal Management
 * Handles seller withdrawal requests
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    if ($action === 'create_request') {
        if (!hasRole('seller') && !hasRole('admin')) {
            throw new Exception('Seller access required');
        }

        if (!isset($_POST['amount']) || floatval($_POST['amount']) <= 0) {
            throw new Exception('Valid amount is required');
        }

        $userId = getCurrentUserId();
        $amount = floatval($_POST['amount']);

        // Get seller info
        $stmt = $pdo->prepare("SELECT upi_id FROM sellers WHERE user_id = ?");
        $stmt->execute([$userId]);
        $seller = $stmt->fetch();

        if (!$seller || empty($seller['upi_id'])) {
            throw new Exception('Please update your UPI ID in seller settings');
        }

        // Check wallet balance
        $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user || $user['wallet_balance'] < $amount) {
            throw new Exception('Insufficient wallet balance');
        }

        // Create withdrawal request
        $stmt = $pdo->prepare("INSERT INTO withdraw_requests (seller_id, upi_id, amount, status) VALUES (?, ?, ?, 'pending')");
        $stmt->execute([$userId, $seller['upi_id'], $amount]);

        $response['success'] = true;
        $response['message'] = 'Withdrawal request submitted successfully. Please wait for admin approval.';

    } elseif ($action === 'get_requests') {
        if (!hasRole('seller') && !hasRole('admin')) {
            throw new Exception('Seller access required');
        }

        $userId = getCurrentUserId();
        $stmt = $pdo->prepare("SELECT * FROM withdraw_requests WHERE seller_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $requests = $stmt->fetchAll();

        $response['success'] = true;
        $response['requests'] = $requests;

    } elseif ($action === 'admin_approve') {
        if (!hasRole('admin')) {
            throw new Exception('Admin access required');
        }

        if (!isset($_POST['request_id']) || empty($_POST['request_id'])) {
            throw new Exception('Request ID is required');
        }

        $requestId = intval($_POST['request_id']);

        // Get request details
        $stmt = $pdo->prepare("SELECT * FROM withdraw_requests WHERE id = ? AND status = 'pending'");
        $stmt->execute([$requestId]);
        $request = $stmt->fetch();

        if (!$request) {
            throw new Exception('Request not found or already processed');
        }

        // Check seller balance
        $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE id = ?");
        $stmt->execute([$request['seller_id']]);
        $user = $stmt->fetch();

        if (!$user || $user['wallet_balance'] < $request['amount']) {
            throw new Exception('Seller has insufficient balance');
        }

        // Start transaction
        $pdo->beginTransaction();

        try {
            // Update request status
            $stmt = $pdo->prepare("UPDATE withdraw_requests SET status = 'approved' WHERE id = ?");
            $stmt->execute([$requestId]);

            // Deduct from seller wallet
            $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance - ? WHERE id = ?");
            $stmt->execute([$request['amount'], $request['seller_id']]);

            // Record transaction
            $stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, amount, type, fee) VALUES (?, NULL, ?, 'withdrawal', 0.00)");
            $stmt->execute([$request['seller_id'], $request['amount']]);

            $pdo->commit();

            $response['success'] = true;
            $response['message'] = 'Withdrawal request approved. Please transfer funds to seller UPI.';

        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }

    } elseif ($action === 'admin_reject') {
        if (!hasRole('admin')) {
            throw new Exception('Admin access required');
        }

        if (!isset($_POST['request_id']) || empty($_POST['request_id'])) {
            throw new Exception('Request ID is required');
        }

        $requestId = intval($_POST['request_id']);

        $stmt = $pdo->prepare("UPDATE withdraw_requests SET status = 'rejected' WHERE id = ? AND status = 'pending'");
        $stmt->execute([$requestId]);

        if ($stmt->rowCount() > 0) {
            $response['success'] = true;
            $response['message'] = 'Withdrawal request rejected';
        } else {
            throw new Exception('Request not found or already processed');
        }

    } else {
        throw new Exception('Invalid action');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
