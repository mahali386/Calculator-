<?php
/**
 * BWM DIGITAL STORE - Secure Download Handler
 * Validates purchase before allowing download
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

try {
    if (!isLoggedIn()) {
        header('Location: index.html?error=login_required');
        exit;
    }

    if (!isset($_GET['product_id']) || empty($_GET['product_id'])) {
        header('Location: index.html?error=invalid_product');
        exit;
    }

    $userId = getCurrentUserId();
    $productId = intval($_GET['product_id']);

    // Verify purchase
    $stmt = $pdo->prepare("SELECT o.id, p.download_url, p.title 
                           FROM orders o 
                           LEFT JOIN products p ON o.product_id = p.id 
                           WHERE o.buyer_id = ? AND o.product_id = ?");
    $stmt->execute([$userId, $productId]);
    $order = $stmt->fetch();

    if (!$order) {
        header('Location: index.html?error=not_purchased');
        exit;
    }

    if (empty($order['download_url'])) {
        header('Location: index.html?error=download_unavailable');
        exit;
    }

    // Redirect to download URL
    header('Location: ' . $order['download_url']);
    exit;

} catch (Exception $e) {
    error_log("Download error: " . $e->getMessage());
    header('Location: index.html?error=download_failed');
    exit;
}
?>
