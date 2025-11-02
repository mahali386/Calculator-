<?php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/include/functions.php';

if (!is_logged_in()) {
    redirect('login.php');
}

$page_title = 'Profile';
$user_id = $_SESSION['user_id'];

// Get user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Get user's downloaded apps
$stmt = $conn->prepare("SELECT DISTINCT a.*, d.download_time 
                        FROM apps a 
                        JOIN downloads d ON a.id = d.app_id 
                        WHERE d.user_id = ? 
                        ORDER BY d.download_time DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$downloaded_apps = [];
while ($row = $result->fetch_assoc()) {
    $downloaded_apps[] = $row;
}
$stmt->close();

// Get user's reviews
$stmt = $conn->prepare("SELECT r.*, a.name as app_name, a.icon_url 
                        FROM reviews r 
                        JOIN apps a ON r.app_id = a.id 
                        WHERE r.user_id = ? 
                        ORDER BY r.created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_reviews = [];
while ($row = $result->fetch_assoc()) {
    $user_reviews[] = $row;
}
$stmt->close();

include __DIR__ . '/common/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <!-- Profile Header -->
    <div class="bg-dark-card rounded-lg p-6 mb-6 border border-gray-700">
        <div class="flex items-center gap-4 mb-4">
            <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                <i class="fas fa-user text-3xl text-white"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold"><?php echo htmlspecialchars($user['username']); ?></h1>
                <p class="text-gray-400"><?php echo htmlspecialchars($user['email']); ?></p>
                <span class="inline-block mt-2 px-3 py-1 bg-blue-600 rounded-full text-sm">
                    <?php echo ucfirst($user['role']); ?>
                </span>
            </div>
        </div>
        
        <div class="flex gap-4 pt-4 border-t border-gray-700">
            <?php if ($user['role'] === 'developer'): ?>
                <a href="dashboard.php" class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-lg font-semibold transition">
                    <i class="fas fa-dashboard mr-2"></i>Developer Dashboard
                </a>
            <?php endif; ?>
            <a href="logout.php" class="bg-red-600 hover:bg-red-700 px-6 py-2 rounded-lg font-semibold transition">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
        </div>
    </div>
    
    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-dark-card rounded-lg p-6 border border-gray-700 text-center">
            <i class="fas fa-download text-3xl text-blue-500 mb-2"></i>
            <p class="text-2xl font-bold"><?php echo count($downloaded_apps); ?></p>
            <p class="text-gray-400 text-sm">Downloads</p>
        </div>
        <div class="bg-dark-card rounded-lg p-6 border border-gray-700 text-center">
            <i class="fas fa-star text-3xl text-yellow-500 mb-2"></i>
            <p class="text-2xl font-bold"><?php echo count($user_reviews); ?></p>
            <p class="text-gray-400 text-sm">Reviews</p>
        </div>
        <div class="bg-dark-card rounded-lg p-6 border border-gray-700 text-center">
            <i class="fas fa-calendar text-3xl text-green-500 mb-2"></i>
            <p class="text-2xl font-bold"><?php echo date('M Y', strtotime($user['created_at'])); ?></p>
            <p class="text-gray-400 text-sm">Member Since</p>
        </div>
    </div>
    
    <!-- Downloaded Apps -->
    <div class="bg-dark-card rounded-lg p-6 mb-6 border border-gray-700">
        <h2 class="text-xl font-bold mb-4">
            <i class="fas fa-download text-blue-500 mr-2"></i>My Downloads
        </h2>
        
        <?php if (!empty($downloaded_apps)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($downloaded_apps as $app): ?>
                    <?php $rating_data = get_app_rating($app['id'], $conn); ?>
                    <a href="app.php?id=<?php echo $app['id']; ?>" class="block hover:scale-105 transition-transform">
                        <div class="bg-dark-bg rounded-lg p-4 flex items-center gap-4 border border-gray-700 hover:border-blue-500 transition">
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
                                <div class="flex items-center text-sm text-gray-400">
                                    <i class="fas fa-star text-yellow-500 mr-1"></i>
                                    <span><?php echo $rating_data['rating']; ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-400 text-center py-8">You haven't downloaded any apps yet.</p>
        <?php endif; ?>
    </div>
    
    <!-- My Reviews -->
    <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
        <h2 class="text-xl font-bold mb-4">
            <i class="fas fa-star text-yellow-500 mr-2"></i>My Reviews
        </h2>
        
        <?php if (!empty($user_reviews)): ?>
            <div class="space-y-4">
                <?php foreach ($user_reviews as $review): ?>
                    <div class="bg-dark-bg rounded-lg p-4 border border-gray-700">
                        <div class="flex items-start gap-4">
                            <?php if ($review['icon_url']): ?>
                                <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($review['icon_url']); ?>" 
                                     alt="<?php echo htmlspecialchars($review['app_name']); ?>" 
                                     class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                            <?php else: ?>
                                <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-mobile-alt text-xl text-white"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <a href="app.php?id=<?php echo $review['app_id']; ?>" class="font-semibold hover:text-blue-400">
                                        <?php echo htmlspecialchars($review['app_name']); ?>
                                    </a>
                                    <div class="flex items-center">
                                        <?php for ($i = 0; $i < $review['rating']; $i++): ?>
                                            <i class="fas fa-star text-yellow-500"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="text-gray-300 mb-2"><?php echo htmlspecialchars($review['comment']); ?></p>
                                <p class="text-sm text-gray-500"><?php echo time_ago($review['created_at']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-gray-400 text-center py-8">You haven't written any reviews yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
