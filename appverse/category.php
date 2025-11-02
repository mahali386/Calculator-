<?php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/include/functions.php';

$page_title = 'Categories';

// Get category ID if provided
$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get all categories
$categories_query = "SELECT * FROM categories ORDER BY name ASC";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

// Get apps for selected category
$apps = [];
$selected_category = null;

if ($category_id > 0) {
    // Get category details
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $selected_category = $result->fetch_assoc();
        $page_title = $selected_category['name'];
    }
    $stmt->close();
    
    // Get apps in this category
    $stmt = $conn->prepare("SELECT * FROM apps WHERE category_id = ? AND status = 'published' ORDER BY created_at DESC");
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $apps[] = $row;
    }
    $stmt->close();
}

include __DIR__ . '/common/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <!-- Categories Grid -->
    <?php if (!$selected_category): ?>
        <h1 class="text-3xl font-bold mb-8">
            <i class="fas fa-th-large text-blue-500 mr-3"></i>All Categories
        </h1>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            <?php foreach ($categories as $category): ?>
                <a href="category.php?id=<?php echo $category['id']; ?>" class="block hover:scale-105 transition-transform">
                    <div class="bg-dark-card rounded-lg p-8 text-center border border-gray-700 hover:border-blue-500 transition">
                        <i class="fas <?php echo htmlspecialchars($category['icon_class']); ?> text-5xl text-blue-500 mb-4"></i>
                        <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($category['name']); ?></h3>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    
    <?php else: ?>
        <!-- Category Header -->
        <div class="mb-8">
            <a href="category.php" class="text-blue-400 hover:text-blue-300 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Back to Categories
            </a>
            
            <div class="flex items-center mb-4">
                <i class="fas <?php echo htmlspecialchars($selected_category['icon_class']); ?> text-5xl text-blue-500 mr-4"></i>
                <h1 class="text-3xl font-bold"><?php echo htmlspecialchars($selected_category['name']); ?></h1>
            </div>
            
            <p class="text-gray-400"><?php echo count($apps); ?> apps available</p>
        </div>
        
        <!-- Apps Grid -->
        <?php if (!empty($apps)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php foreach ($apps as $app): ?>
                    <?php 
                    $rating_data = get_app_rating($app['id'], $conn);
                    $download_count = get_download_count($app['id'], $conn);
                    ?>
                    <a href="app.php?id=<?php echo $app['id']; ?>" class="block hover:scale-105 transition-transform">
                        <div class="bg-dark-card rounded-lg p-4 border border-gray-700 hover:border-blue-500 transition h-full">
                            <?php if ($app['icon_url']): ?>
                                <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($app['icon_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($app['name']); ?>" 
                                     class="w-full h-32 rounded-lg object-cover mb-3">
                            <?php else: ?>
                                <div class="w-full h-32 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center mb-3">
                                    <i class="fas fa-mobile-alt text-4xl text-white"></i>
                                </div>
                            <?php endif; ?>
                            
                            <h3 class="font-semibold mb-2 truncate"><?php echo htmlspecialchars($app['name']); ?></h3>
                            <p class="text-sm text-gray-400 mb-3 line-clamp-2"><?php echo htmlspecialchars(substr($app['description'], 0, 80)) . '...'; ?></p>
                            
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center text-gray-400">
                                    <i class="fas fa-star text-yellow-500 mr-1"></i>
                                    <span><?php echo $rating_data['rating']; ?></span>
                                </div>
                                <div class="flex items-center text-gray-400">
                                    <i class="fas fa-download mr-1"></i>
                                    <span><?php echo format_number($download_count); ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-16">
                <i class="fas fa-inbox text-6xl text-gray-600 mb-4"></i>
                <p class="text-gray-400 text-lg">No apps found in this category yet.</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
