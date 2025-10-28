<?php
require_once 'common/config.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = getCurrentUserId();
$search_query = '';
$search_results = [];

// Handle Search
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $search_query = sanitize($_GET['q']);
    
    $stmt = $conn->prepare("SELECT id, username, email, profile_pic_url, bio, created_at 
                           FROM users 
                           WHERE (username LIKE ? OR email LIKE ? OR bio LIKE ?) AND id != ?
                           LIMIT 20");
    $search_param = "%$search_query%";
    $stmt->bind_param("sssi", $search_param, $search_param, $search_param, $user_id);
    $stmt->execute();
    $search_results = $stmt->get_result();
}

// Get suggested users (users not followed)
$suggested_query = "SELECT u.id, u.username, u.profile_pic_url, u.bio,
                   (SELECT COUNT(*) FROM followers WHERE following_id = u.id) as follower_count
                   FROM users u
                   WHERE u.id != ? 
                   AND u.id NOT IN (SELECT following_id FROM followers WHERE follower_id = ?)
                   ORDER BY follower_count DESC
                   LIMIT 10";
$stmt = $conn->prepare($suggested_query);
$stmt->bind_param("ii", $user_id, $user_id);
$stmt->execute();
$suggested_users = $stmt->get_result();

$page_title = 'Search';
include 'common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white mb-4">Search</h2>
        
        <!-- Search Form -->
        <form method="GET" action="" class="mb-6">
            <div class="relative">
                <input type="text" 
                       name="q" 
                       value="<?php echo htmlspecialchars($search_query); ?>"
                       class="w-full px-4 py-3 pl-12 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200"
                       placeholder="Search users, topics, hashtags...">
                <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
            </div>
        </form>
    </div>
    
    <?php if (!empty($search_query)): ?>
    <!-- Search Results -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-white mb-4">
            Search Results for "<?php echo htmlspecialchars($search_query); ?>"
        </h3>
        
        <?php if ($search_results->num_rows === 0): ?>
        <div class="text-center py-8">
            <i class="fas fa-search text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-400 mb-2">No Results Found</h3>
            <p class="text-gray-500">Try different keywords</p>
        </div>
        <?php else: ?>
        <div class="space-y-3">
            <?php while ($user = $search_results->fetch_assoc()): ?>
            <div class="echo-card rounded-xl p-4">
                <div class="flex items-center space-x-3">
                    <img src="assets/uploads/<?php echo htmlspecialchars($user['profile_pic_url']); ?>" 
                         alt="<?php echo htmlspecialchars($user['username']); ?>"
                         class="w-12 h-12 rounded-full object-cover"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&background=667eea&color=fff'">
                    
                    <div class="flex-1">
                        <a href="profile.php?user=<?php echo $user['id']; ?>" 
                           class="font-semibold text-white hover:text-purple-400">
                            <?php echo htmlspecialchars($user['username']); ?>
                        </a>
                        <?php if ($user['bio']): ?>
                        <p class="text-sm text-gray-400 truncate"><?php echo htmlspecialchars($user['bio']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <a href="profile.php?user=<?php echo $user['id']; ?>" 
                       class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        View
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <!-- Suggested Users -->
    <div>
        <h3 class="text-lg font-semibold text-white mb-4">
            <i class="fas fa-user-plus mr-2"></i>Suggested Users
        </h3>
        
        <?php if ($suggested_users->num_rows === 0): ?>
        <div class="text-center py-8">
            <i class="fas fa-users text-6xl text-gray-600 mb-4"></i>
            <p class="text-gray-500">No suggestions available</p>
        </div>
        <?php else: ?>
        <div class="space-y-3">
            <?php while ($user = $suggested_users->fetch_assoc()): ?>
            <div class="echo-card rounded-xl p-4">
                <div class="flex items-center space-x-3">
                    <img src="assets/uploads/<?php echo htmlspecialchars($user['profile_pic_url']); ?>" 
                         alt="<?php echo htmlspecialchars($user['username']); ?>"
                         class="w-12 h-12 rounded-full object-cover"
                         onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&background=667eea&color=fff'">
                    
                    <div class="flex-1">
                        <a href="profile.php?user=<?php echo $user['id']; ?>" 
                           class="font-semibold text-white hover:text-purple-400">
                            <?php echo htmlspecialchars($user['username']); ?>
                        </a>
                        <p class="text-xs text-gray-400">
                            <i class="fas fa-users mr-1"></i>
                            <?php echo $user['follower_count']; ?> followers
                        </p>
                        <?php if ($user['bio']): ?>
                        <p class="text-sm text-gray-400 truncate mt-1"><?php echo htmlspecialchars($user['bio']); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <a href="profile.php?user=<?php echo $user['id']; ?>" 
                       class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        View
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Trending Topics -->
    <div class="mt-6 p-4 bg-gradient-to-r from-purple-900 to-pink-900 rounded-lg">
        <h3 class="text-white font-semibold mb-3">
            <i class="fas fa-fire mr-2"></i>Trending Topics
        </h3>
        <div class="flex flex-wrap gap-2">
            <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">#Technology</span>
            <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">#Music</span>
            <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">#Art</span>
            <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">#Gaming</span>
            <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">#Fitness</span>
            <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">#Travel</span>
        </div>
    </div>
</div>

<?php include 'common/bottom_nav.php'; ?>
