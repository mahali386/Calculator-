<?php
/**
 * BWM DIGITAL STORE - Wallet Management
 * Handles wallet requests and balance operations
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    if ($action === 'create_request') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        if (!isset($_POST['amount']) || floatval($_POST['amount']) <= 0) {
            throw new Exception('Valid amount is required');
        }

        $userId = getCurrentUserId();
        $amount = floatval($_POST['amount']);
        $proofImg = isset($_POST['proof_img']) ? sanitize($_POST['proof_img']) : '';
        $txnId = isset($_POST['txn_id']) ? sanitize($_POST['txn_id']) : '';

        if (empty($proofImg) && empty($txnId)) {
            throw new Exception('Payment proof or transaction ID is required');
        }

        // Create wallet request
        $stmt = $pdo->prepare("INSERT INTO wallet_requests (user_id, amount, proof_img, txn_id, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$userId, $amount, $proofImg, $txnId]);

        $response['success'] = true;
        $response['message'] = 'Wallet request submitted successfully. Please wait for admin approval.';

    } elseif ($action === 'get_requests') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        $userId = getCurrentUserId();
        $stmt = $pdo->prepare("SELECT * FROM wallet_requests WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $requests = $stmt->fetchAll();

        $response['success'] = true;
        $response['requests'] = $requests;

    } elseif ($action === 'get_balance') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        $userId = getCurrentUserId();
        $stmt = $pdo->prepare("SELECT wallet_balance FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        $response['success'] = true;
        $response['balance'] = $user['wallet_balance'] ?? 0.00;

    } elseif ($action === 'get_transactions') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        $userId = getCurrentUserId();
        $stmt = $pdo->prepare("SELECT * FROM transactions WHERE sender_id = ? OR receiver_id = ? ORDER BY created_at DESC LIMIT 50");
        $stmt->execute([$userId, $userId]);
        $transactions = $stmt->fetchAll();

        $response['success'] = true;
        $response['transactions'] = $transactions;

    } elseif ($action === 'admin_approve') {
        if (!hasRole('admin')) {
            throw new Exception('Admin access required');
        }

        if (!isset($_POST['request_id']) || empty($_POST['request_id'])) {
            throw new Exception('Request ID is required');
        }

        $requestId = intval($_POST['request_id']);

        // Get request details
        $stmt = $pdo->prepare("SELECT * FROM wallet_requests WHERE id = ? AND status = 'pending'");
        $stmt->execute([$requestId]);
        $request = $stmt->fetch();

        if (!$request) {
            throw new Exception('Request not found or already processed');
        }

        // Start transaction
        $pdo->beginTransaction();

        try {
            // Update request status
            $stmt = $pdo->prepare("UPDATE wallet_requests SET status = 'approved' WHERE id = ?");
            $stmt->execute([$requestId]);

            // Credit user wallet
            $stmt = $pdo->prepare("UPDATE users SET wallet_balance = wallet_balance + ? WHERE id = ?");
            $stmt->execute([$request['amount'], $request['user_id']]);

            // Record transaction
            $stmt = $pdo->prepare("INSERT INTO transactions (sender_id, receiver_id, amount, type, fee) VALUES (NULL, ?, ?, 'wallet_credit', 0.00)");
            $stmt->execute([$request['user_id'], $request['amount']]);

            $pdo->commit();

            $response['success'] = true;
            $response['message'] = 'Wallet request approved and credited';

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

        $stmt = $pdo->prepare("UPDATE wallet_requests SET status = 'rejected' WHERE id = ? AND status = 'pending'");
        $stmt->execute([$requestId]);

        if ($stmt->rowCount() > 0) {
            $response['success'] = true;
            $response['message'] = 'Wallet request rejected';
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
