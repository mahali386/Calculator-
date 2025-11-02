<?php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/include/functions.php';

$page_title = 'App Details';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Get app ID from URL
$app_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($app_id <= 0) {
    header("Location: index.php");
    exit();
}

// Get app details
$stmt = $conn->prepare("SELECT a.*, c.name as category_name, u.username as developer_name 
                        FROM apps a 
                        JOIN categories c ON a.category_id = c.id 
                        JOIN users u ON a.developer_id = u.id 
                        WHERE a.id = ? AND a.status = 'published'");
$stmt->bind_param("i", $app_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: index.php");
    exit();
}

$app = $result->fetch_assoc();
$stmt->close();

// Record view
if ($user_id) {
    record_app_view($app_id, $user_id, $conn);
}

// Get app screenshots
$stmt = $conn->prepare("SELECT * FROM app_screenshots WHERE app_id = ?");
$stmt->bind_param("i", $app_id);
$stmt->execute();
$screenshots_result = $stmt->get_result();
$screenshots = [];
while ($row = $screenshots_result->fetch_assoc()) {
    $screenshots[] = $row;
}
$stmt->close();

// Get rating and reviews
$rating_data = get_app_rating($app_id, $conn);
$download_count = get_download_count($app_id, $conn);

// Get reviews
$stmt = $conn->prepare("SELECT r.*, u.username FROM reviews r 
                        JOIN users u ON r.user_id = u.id 
                        WHERE r.app_id = ? 
                        ORDER BY r.created_at DESC LIMIT 10");
$stmt->bind_param("i", $app_id);
$stmt->execute();
$reviews_result = $stmt->get_result();
$reviews = [];
while ($row = $reviews_result->fetch_assoc()) {
    $reviews[] = $row;
}
$stmt->close();

// Handle review submission
$review_error = '';
$review_success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review']) && $user_id) {
    $rating = intval($_POST['rating']);
    $comment = sanitize_input($_POST['comment']);
    
    if ($rating < 1 || $rating > 5) {
        $review_error = 'Invalid rating';
    } else {
        // Check if user already reviewed
        $stmt = $conn->prepare("SELECT id FROM reviews WHERE app_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $app_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $review_error = 'You have already reviewed this app';
        } else {
            $stmt = $conn->prepare("INSERT INTO reviews (app_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiis", $app_id, $user_id, $rating, $comment);
            if ($stmt->execute()) {
                $review_success = 'Review submitted successfully!';
                header("Refresh:0");
            } else {
                $review_error = 'Failed to submit review';
            }
        }
        $stmt->close();
    }
}

// Handle download
if (isset($_GET['download']) && $user_id) {
    record_app_download($app_id, $user_id, $conn);
    // In a real app, this would trigger the actual download
    header("Location: app.php?id=$app_id&downloaded=1");
    exit();
}

$page_title = $app['name'];
include __DIR__ . '/common/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <!-- App Header -->
    <div class="bg-dark-card rounded-lg p-6 mb-6 border border-gray-700">
        <div class="flex flex-col md:flex-row gap-6">
            <div class="flex-shrink-0">
                <?php if ($app['icon_url']): ?>
                    <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($app['icon_url']); ?>" 
                         alt="<?php echo htmlspecialchars($app['name']); ?>" 
                         class="w-32 h-32 rounded-2xl object-cover shadow-lg">
                <?php else: ?>
                    <div class="w-32 h-32 rounded-2xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center shadow-lg">
                        <i class="fas fa-mobile-alt text-5xl text-white"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="flex-1">
                <h1 class="text-3xl font-bold mb-2"><?php echo htmlspecialchars($app['name']); ?></h1>
                <p class="text-gray-400 mb-4">
                    <i class="fas fa-user mr-2"></i>by <?php echo htmlspecialchars($app['developer_name']); ?>
                </p>
                
                <div class="flex flex-wrap items-center gap-4 mb-4">
                    <div class="flex items-center">
                        <i class="fas fa-star text-yellow-500 mr-1"></i>
                        <span class="font-semibold text-lg"><?php echo $rating_data['rating']; ?></span>
                        <span class="text-gray-400 text-sm ml-1">(<?php echo $rating_data['total_reviews']; ?> reviews)</span>
                    </div>
                    <div class="flex items-center text-gray-400">
                        <i class="fas fa-download mr-2"></i>
                        <span><?php echo format_number($download_count); ?> downloads</span>
                    </div>
                    <div class="flex items-center text-gray-400">
                        <i class="fas fa-tag mr-2"></i>
                        <span><?php echo htmlspecialchars($app['category_name']); ?></span>
                    </div>
                </div>
                
                <?php if ($user_id): ?>
                    <a href="app.php?id=<?php echo $app_id; ?>&download=1" class="inline-block bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-download mr-2"></i>Download
                    </a>
                <?php else: ?>
                    <a href="login.php" class="inline-block bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg font-semibold transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login to Download
                    </a>
                <?php endif; ?>
                
                <?php if (isset($_GET['downloaded'])): ?>
                    <div class="mt-4 bg-green-500/10 border border-green-500 text-green-500 rounded-lg p-3 inline-block">
                        <i class="fas fa-check-circle mr-2"></i>Download started!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Screenshots Carousel -->
    <?php if (!empty($screenshots)): ?>
    <div class="bg-dark-card rounded-lg p-6 mb-6 border border-gray-700">
        <h2 class="text-xl font-bold mb-4">
            <i class="fas fa-images mr-2"></i>Screenshots
        </h2>
        
        <div class="overflow-x-auto pb-4 -mx-4 px-4">
            <div class="flex space-x-4" style="width: max-content;">
                <?php foreach ($screenshots as $screenshot): ?>
                    <img src="/appverse/assets/uploads/app_screenshots/<?php echo htmlspecialchars($screenshot['image_url']); ?>" 
                         alt="Screenshot" 
                         class="h-64 rounded-lg object-cover shadow-lg">
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- App Details -->
    <div class="bg-dark-card rounded-lg p-6 mb-6 border border-gray-700">
        <h2 class="text-xl font-bold mb-4">
            <i class="fas fa-info-circle mr-2"></i>About This App
        </h2>
        
        <div class="prose prose-invert max-w-none mb-6">
            <p class="text-gray-300 whitespace-pre-line"><?php echo htmlspecialchars($app['description']); ?></p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-4 border-t border-gray-700">
            <div>
                <p class="text-gray-400 text-sm mb-1">Version</p>
                <p class="font-semibold"><?php echo htmlspecialchars($app['version']); ?></p>
            </div>
            <div>
                <p class="text-gray-400 text-sm mb-1">Size</p>
                <p class="font-semibold"><?php echo htmlspecialchars($app['size']); ?></p>
            </div>
            <div>
                <p class="text-gray-400 text-sm mb-1">Updated</p>
                <p class="font-semibold"><?php echo time_ago($app['updated_at']); ?></p>
            </div>
            <div>
                <p class="text-gray-400 text-sm mb-1">Category</p>
                <p class="font-semibold"><?php echo htmlspecialchars($app['category_name']); ?></p>
            </div>
        </div>
    </div>
    
    <!-- Ratings & Reviews -->
    <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
        <h2 class="text-xl font-bold mb-4">
            <i class="fas fa-star mr-2"></i>Ratings & Reviews
        </h2>
        
        <!-- Submit Review Form -->
        <?php if ($user_id): ?>
            <div class="mb-6 p-4 bg-dark-bg rounded-lg border border-gray-700">
                <h3 class="font-semibold mb-3">Write a Review</h3>
                
                <?php if ($review_error): ?>
                    <div class="bg-red-500/10 border border-red-500 text-red-500 rounded-lg p-3 mb-4">
                        <i class="fas fa-exclamation-circle mr-2"></i><?php echo htmlspecialchars($review_error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($review_success): ?>
                    <div class="bg-green-500/10 border border-green-500 text-green-500 rounded-lg p-3 mb-4">
                        <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($review_success); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Rating</label>
                        <select name="rating" required class="bg-dark-card text-gray-100 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                            <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                            <option value="4">⭐⭐⭐⭐ Good</option>
                            <option value="3">⭐⭐⭐ Average</option>
                            <option value="2">⭐⭐ Poor</option>
                            <option value="1">⭐ Terrible</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Comment</label>
                        <textarea name="comment" rows="3" required 
                                  class="w-full bg-dark-card text-gray-100 rounded-lg py-2 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700"></textarea>
                    </div>
                    
                    <button type="submit" name="submit_review" class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-lg font-semibold transition">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Review
                    </button>
                </form>
            </div>
        <?php endif; ?>
        
        <!-- Reviews List -->
        <?php if (!empty($reviews)): ?>
            <div class="space-y-4">
                <?php foreach ($reviews as $review): ?>
                    <div class="p-4 bg-dark-bg rounded-lg border border-gray-700">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <i class="fas fa-user-circle text-2xl text-gray-400 mr-2"></i>
                                <div>
                                    <p class="font-semibold"><?php echo htmlspecialchars($review['username']); ?></p>
                                    <p class="text-sm text-gray-400"><?php echo time_ago($review['created_at']); ?></p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                    <i class="fas fa-star text-yellow-500"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <p class="text-gray-300"><?php echo htmlspecialchars($review['comment']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-400 text-center py-8">No reviews yet. Be the first to review!</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
