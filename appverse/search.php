<?php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/include/functions.php';

$page_title = 'Search';

$search_query = isset($_GET['q']) ? sanitize_input($_GET['q']) : '';
$apps = [];

if (!empty($search_query)) {
    $search_term = "%$search_query%";
    $stmt = $conn->prepare("SELECT a.*, c.name as category_name 
                            FROM apps a 
                            JOIN categories c ON a.category_id = c.id 
                            WHERE (a.name LIKE ? OR a.description LIKE ?) 
                            AND a.status = 'published' 
                            ORDER BY a.name ASC");
    $stmt->bind_param("ss", $search_term, $search_term);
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
    <h1 class="text-3xl font-bold mb-2">
        <i class="fas fa-search text-blue-500 mr-3"></i>Search Results
    </h1>
    
    <?php if (!empty($search_query)): ?>
        <p class="text-gray-400 mb-8">
            Showing results for "<span class="text-white font-semibold"><?php echo htmlspecialchars($search_query); ?></span>" 
            (<?php echo count($apps); ?> results)
        </p>
        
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
                            
                            <h3 class="font-semibold mb-1 truncate"><?php echo htmlspecialchars($app['name']); ?></h3>
                            <p class="text-xs text-gray-500 mb-2"><?php echo htmlspecialchars($app['category_name']); ?></p>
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
                <i class="fas fa-search text-6xl text-gray-600 mb-4"></i>
                <p class="text-gray-400 text-lg mb-2">No apps found matching your search.</p>
                <p class="text-gray-500">Try different keywords or browse by category.</p>
                <a href="category.php" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold transition">
                    <i class="fas fa-th-large mr-2"></i>Browse Categories
                </a>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="text-center py-16">
            <i class="fas fa-search text-6xl text-gray-600 mb-4"></i>
            <p class="text-gray-400 text-lg">Enter a search term to find apps.</p>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
