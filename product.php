<?php
/**
 * BWM DIGITAL STORE - Product Management
 * Handles product CRUD operations for sellers
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';

    if ($action === 'add_product') {
        if (!hasRole('seller') && !hasRole('admin')) {
            throw new Exception('Seller access required');
        }

        // Validate inputs
        if (!isset($_POST['title']) || empty(trim($_POST['title']))) {
            throw new Exception('Product title is required');
        }
        if (!isset($_POST['price']) || floatval($_POST['price']) <= 0) {
            throw new Exception('Valid price is required');
        }
        if (!isset($_POST['download_url']) || empty(trim($_POST['download_url']))) {
            throw new Exception('Download URL is required');
        }

        $userId = getCurrentUserId();
        $title = sanitize($_POST['title']);
        $description = isset($_POST['description']) ? sanitize($_POST['description']) : '';
        $category = isset($_POST['category']) ? sanitize($_POST['category']) : 'General';
        $price = floatval($_POST['price']);
        $imgUrl = isset($_POST['img_url']) ? sanitize($_POST['img_url']) : 'https://via.placeholder.com/400x300?text=Product';
        $youtubeUrl = isset($_POST['youtube_url']) ? sanitize($_POST['youtube_url']) : '';
        $downloadUrl = sanitize($_POST['download_url']);

        // Insert product
        $stmt = $pdo->prepare("INSERT INTO products (seller_id, title, description, category, price, img_url, youtube_url, download_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $title, $description, $category, $price, $imgUrl, $youtubeUrl, $downloadUrl]);

        $response['success'] = true;
        $response['message'] = 'Product added successfully';
        $response['product_id'] = $pdo->lastInsertId();

    } elseif ($action === 'update_product') {
        if (!hasRole('seller') && !hasRole('admin')) {
            throw new Exception('Seller access required');
        }

        if (!isset($_POST['product_id']) || empty($_POST['product_id'])) {
            throw new Exception('Product ID is required');
        }

        $productId = intval($_POST['product_id']);
        $userId = getCurrentUserId();

        // Verify ownership (unless admin)
        if (!hasRole('admin')) {
            $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND seller_id = ?");
            $stmt->execute([$productId, $userId]);
            if (!$stmt->fetch()) {
                throw new Exception('Product not found or access denied');
            }
        }

        $updates = [];
        $params = [];

        if (isset($_POST['title']) && !empty(trim($_POST['title']))) {
            $updates[] = "title = ?";
            $params[] = sanitize($_POST['title']);
        }
        if (isset($_POST['description'])) {
            $updates[] = "description = ?";
            $params[] = sanitize($_POST['description']);
        }
        if (isset($_POST['category'])) {
            $updates[] = "category = ?";
            $params[] = sanitize($_POST['category']);
        }
        if (isset($_POST['price']) && floatval($_POST['price']) > 0) {
            $updates[] = "price = ?";
            $params[] = floatval($_POST['price']);
        }
        if (isset($_POST['img_url'])) {
            $updates[] = "img_url = ?";
            $params[] = sanitize($_POST['img_url']);
        }
        if (isset($_POST['youtube_url'])) {
            $updates[] = "youtube_url = ?";
            $params[] = sanitize($_POST['youtube_url']);
        }
        if (isset($_POST['download_url']) && !empty(trim($_POST['download_url']))) {
            $updates[] = "download_url = ?";
            $params[] = sanitize($_POST['download_url']);
        }

        if (empty($updates)) {
            throw new Exception('No fields to update');
        }

        $params[] = $productId;
        $sql = "UPDATE products SET " . implode(', ', $updates) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $response['success'] = true;
        $response['message'] = 'Product updated successfully';

    } elseif ($action === 'delete_product') {
        if (!hasRole('seller') && !hasRole('admin')) {
            throw new Exception('Seller access required');
        }

        if (!isset($_POST['product_id']) || empty($_POST['product_id'])) {
            throw new Exception('Product ID is required');
        }

        $productId = intval($_POST['product_id']);
        $userId = getCurrentUserId();

        // Verify ownership (unless admin)
        if (!hasRole('admin')) {
            $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND seller_id = ?");
            $stmt->execute([$productId, $userId]);
            if (!$stmt->fetch()) {
                throw new Exception('Product not found or access denied');
            }
        }

        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$productId]);

        $response['success'] = true;
        $response['message'] = 'Product deleted successfully';

    } elseif ($action === 'get_seller_products') {
        if (!hasRole('seller') && !hasRole('admin')) {
            throw new Exception('Seller access required');
        }

        $userId = getCurrentUserId();
        $stmt = $pdo->prepare("SELECT p.*, COUNT(o.id) as sales_count 
                               FROM products p 
                               LEFT JOIN orders o ON p.id = o.product_id 
                               WHERE p.seller_id = ? 
                               GROUP BY p.id 
                               ORDER BY p.created_at DESC");
        $stmt->execute([$userId]);
        $products = $stmt->fetchAll();

        $response['success'] = true;
        $response['products'] = $products;

    } elseif ($action === 'get_categories') {
        $stmt = $pdo->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category != '' ORDER BY category");
        $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $response['success'] = true;
        $response['categories'] = $categories;

    } else {
        throw new Exception('Invalid action');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
