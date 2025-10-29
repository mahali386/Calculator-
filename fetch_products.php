<?php
/**
 * BWM DIGITAL STORE - Fetch Products
 * Returns product list with purchase status for logged-in users
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

header('Content-Type: application/json');

try {
    $category = isset($_GET['category']) && !empty($_GET['category']) ? sanitize($_GET['category']) : null;
    $search = isset($_GET['search']) && !empty($_GET['search']) ? sanitize($_GET['search']) : null;
    $productId = isset($_GET['id']) && !empty($_GET['id']) ? intval($_GET['id']) : null;
    $userId = getCurrentUserId();

    // Build query
    $sql = "SELECT p.*, s.store_name, s.profile_img as seller_img, u.name as seller_name 
            FROM products p 
            LEFT JOIN sellers s ON p.seller_id = s.user_id 
            LEFT JOIN users u ON s.user_id = u.id 
            WHERE 1=1";
    
    $params = [];

    if ($productId) {
        $sql .= " AND p.id = ?";
        $params[] = $productId;
    }

    if ($category) {
        $sql .= " AND p.category = ?";
        $params[] = $category;
    }

    if ($search) {
        $sql .= " AND (p.title LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $sql .= " ORDER BY p.created_at DESC";

    if (!$productId) {
        $sql .= " LIMIT 50";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    // Check purchase status for logged-in users
    if ($userId) {
        foreach ($products as &$product) {
            $stmt = $pdo->prepare("SELECT id FROM orders WHERE buyer_id = ? AND product_id = ?");
            $stmt->execute([$userId, $product['id']]);
            $product['purchased'] = $stmt->fetch() ? true : false;
        }
    } else {
        foreach ($products as &$product) {
            $product['purchased'] = false;
        }
    }

    // If single product requested, return object instead of array
    if ($productId && count($products) > 0) {
        echo json_encode(['success' => true, 'product' => $products[0]]);
    } else {
        echo json_encode(['success' => true, 'products' => $products]);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
