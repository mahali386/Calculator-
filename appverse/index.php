<?php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/include/functions.php';
require_once __DIR__ . '/include/ai-engine.php';

$page_title = 'Home';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

// Get featured apps
$featured_apps = get_featured_apps($conn, 5);

// Get trending apps
$trending_apps = get_trending_apps($conn, 7, 10);

// Get AI recommendations
$recommended_apps = get_recommended_apps($user_id, $conn, 12);

// Get new releases
$new_releases = get_new_releases($conn, 10);

// Get all categories
$categories_query = "SELECT * FROM categories ORDER BY name ASC";
$categories_result = $conn->query($categories_query);
$categories = [];
while ($row = $categories_result->fetch_assoc()) {
    $categories[] = $row;
}

include __DIR__ . '/common/header.php';
?>

<!-- Featured Apps Carousel -->
<?php if (!empty($featured_apps)): ?>
<section class="bg-gradient-to-r from-blue-900/30 to-purple-900/30 py-12 mb-8">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold mb-6 flex items-center">
            <i class="fas fa-star text-yellow-500 mr-3"></i>Featured Apps
        </h2>
        
        <div data-carousel class="relative">
            <?php foreach ($featured_apps as $index => $app): ?>
                <?php 
                $rating_data = get_app_rating($app['id'], $conn);
                $download_count = get_download_count($app['id'], $conn);
                ?>
                <div data-slide class="<?php echo $index > 0 ? 'hidden' : ''; ?>">
                    <div class="bg-dark-card rounded-lg p-8 flex flex-col md:flex-row items-center gap-6 border border-gray-700">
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
                        
                        <div class="flex-1 text-center md:text-left">
                            <h3 class="text-3xl font-bold mb-2"><?php echo htmlspecialchars($app['name']); ?></h3>
                            <p class="text-gray-400 mb-4 line-clamp-2"><?php echo htmlspecialchars(substr($app['description'], 0, 150)) . '...'; ?></p>
                            
                            <div class="flex flex-wrap items-center justify-center md:justify-start gap-4 mb-4">
                                <div class="flex items-center">
                                    <i class="fas fa-star text-yellow-500 mr-1"></i>
                                    <span class="font-semibold"><?php echo $rating_data['rating']; ?></span>
                                    <span class="text-gray-400 text-sm ml-1">(<?php echo $rating_data['total_reviews']; ?>)</span>
                                </div>
                                <div class="flex items-center text-gray-400">
                                    <i class="fas fa-download mr-1"></i>
                                    <span><?php echo format_number($download_count); ?></span>
                                </div>
                            </div>
                            
                            <a href="app.php?id=<?php echo $app['id']; ?>" class="inline-block bg-blue-600 hover:bg-blue-700 px-8 py-3 rounded-lg font-semibold transition">
                                <i class="fas fa-eye mr-2"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Trending Section -->
<section id="trending" class="container mx-auto px-4 mb-12">
    <h2 class="text-2xl font-bold mb-6 flex items-center">
        <i class="fas fa-fire text-orange-500 mr-3"></i>Trending Now
    </h2>
    
    <div class="overflow-x-auto pb-4 -mx-4 px-4">
        <div class="flex space-x-4" style="width: max-content;">
            <?php foreach ($trending_apps as $app): ?>
                <?php 
                $rating_data = get_app_rating($app['id'], $conn);
                ?>
                <a href="app.php?id=<?php echo $app['id']; ?>" class="block w-32 flex-shrink-0 hover:scale-105 transition-transform">
                    <div class="bg-dark-card rounded-lg p-3 border border-gray-700 hover:border-blue-500 transition">
                        <?php if ($app['icon_url']): ?>
                            <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($app['icon_url']); ?>" 
                                 alt="<?php echo htmlspecialchars($app['name']); ?>" 
                                 class="w-full h-24 rounded-lg object-cover mb-2">
                        <?php else: ?>
                            <div class="w-full h-24 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center mb-2">
                                <i class="fas fa-mobile-alt text-3xl text-white"></i>
                            </div>
                        <?php endif; ?>
                        <h3 class="font-semibold text-sm truncate mb-1"><?php echo htmlspecialchars($app['name']); ?></h3>
                        <div class="flex items-center text-xs text-gray-400">
                            <i class="fas fa-star text-yellow-500 mr-1"></i>
                            <span><?php echo $rating_data['rating']; ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- AI Recommendations -->
<section class="container mx-auto px-4 mb-12">
    <h2 class="text-2xl font-bold mb-6 flex items-center">
        <i class="fas fa-magic text-purple-500 mr-3"></i>Just For You
    </h2>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
        <?php foreach ($recommended_apps as $app): ?>
            <?php 
            $rating_data = get_app_rating($app['id'], $conn);
            ?>
            <a href="app.php?id=<?php echo $app['id']; ?>" class="block hover:scale-105 transition-transform">
                <div class="bg-dark-card rounded-lg p-4 border border-gray-700 hover:border-purple-500 transition">
                    <?php if ($app['icon_url']): ?>
                        <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($app['icon_url']); ?>" 
                             alt="<?php echo htmlspecialchars($app['name']); ?>" 
                             class="w-full h-24 rounded-lg object-cover mb-3">
                    <?php else: ?>
                        <div class="w-full h-24 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center mb-3">
                            <i class="fas fa-mobile-alt text-3xl text-white"></i>
                        </div>
                    <?php endif; ?>
                    <h3 class="font-semibold text-sm truncate mb-1"><?php echo htmlspecialchars($app['name']); ?></h3>
                    <div class="flex items-center text-xs text-gray-400">
                        <i class="fas fa-star text-yellow-500 mr-1"></i>
                        <span><?php echo $rating_data['rating']; ?></span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- New Releases -->
<section class="container mx-auto px-4 mb-12">
    <h2 class="text-2xl font-bold mb-6 flex items-center">
        <i class="fas fa-sparkles text-green-500 mr-3"></i>New Releases
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach (array_slice($new_releases, 0, 6) as $app): ?>
            <?php 
            $rating_data = get_app_rating($app['id'], $conn);
            $download_count = get_download_count($app['id'], $conn);
            ?>
            <a href="app.php?id=<?php echo $app['id']; ?>" class="block hover:scale-102 transition-transform">
                <div class="bg-dark-card rounded-lg p-4 flex items-center gap-4 border border-gray-700 hover:border-green-500 transition">
                    <?php if ($app['icon_url']): ?>
                        <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($app['icon_url']); ?>" 
                             alt="<?php echo htmlspecialchars($app['name']); ?>" 
                             class="w-16 h-16 rounded-lg object-cover flex-shrink-0">
                    <?php else: ?>
                        <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-mobile-alt text-2xl text-white"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div class="flex-1 min-w-0">
                        <h3 class="font-semibold truncate mb-1"><?php echo htmlspecialchars($app['name']); ?></h3>
                        <div class="flex items-center gap-3 text-sm text-gray-400">
                            <div class="flex items-center">
                                <i class="fas fa-star text-yellow-500 mr-1"></i>
                                <span><?php echo $rating_data['rating']; ?></span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-download mr-1"></i>
                                <span><?php echo format_number($download_count); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Categories -->
<section class="container mx-auto px-4 mb-12">
    <h2 class="text-2xl font-bold mb-6 flex items-center">
        <i class="fas fa-th-large text-blue-500 mr-3"></i>Browse by Category
    </h2>
    
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <?php foreach ($categories as $category): ?>
            <a href="category.php?id=<?php echo $category['id']; ?>" class="block hover:scale-105 transition-transform">
                <div class="bg-dark-card rounded-lg p-6 text-center border border-gray-700 hover:border-blue-500 transition">
                    <i class="fas <?php echo htmlspecialchars($category['icon_class']); ?> text-4xl text-blue-500 mb-3"></i>
                    <h3 class="font-semibold"><?php echo htmlspecialchars($category['name']); ?></h3>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/common/footer.php'; ?>
