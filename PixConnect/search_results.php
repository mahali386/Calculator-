<?php
require_once __DIR__ . '/common/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$current_user_id = $_SESSION['user_id'];
$search_query = isset($_GET['q']) ? sanitize($_GET['q']) : '';

$users = [];
if (!empty($search_query)) {
    $search_term = "%$search_query%";
    $query = "SELECT u.*, 
              (SELECT COUNT(*) FROM followers WHERE follower_id = ? AND following_id = u.id) as is_following
              FROM users u
              WHERE (u.username LIKE ? OR u.full_name LIKE ?) AND u.id != ?
              ORDER BY u.username ASC
              LIMIT 50";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "issi", $current_user_id, $search_term, $search_term, $current_user_id);
    mysqli_stmt_execute($stmt);
    $users = mysqli_stmt_get_result($stmt);
}

// Handle follow/unfollow
if (isset($_POST['toggle_follow'])) {
    $user_id = (int)$_POST['user_id'];
    
    $query = "SELECT id FROM followers WHERE follower_id = ? AND following_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $query = "DELETE FROM followers WHERE follower_id = ? AND following_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $user_id);
        mysqli_stmt_execute($stmt);
    } else {
        $query = "INSERT INTO followers (follower_id, following_id, created_at) VALUES (?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $user_id);
        mysqli_stmt_execute($stmt);
        
        $query = "INSERT INTO notifications (user_id, from_user_id, type, message, created_at, is_read) VALUES (?, ?, 'follow', 'started following you', NOW(), 0)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $current_user_id);
        mysqli_stmt_execute($stmt);
    }
    
    header("Location: " . $_SERVER['PHP_SELF'] . "?q=" . urlencode($search_query));
    exit();
}

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <!-- Search Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold mb-4">
            <i class="fas fa-search text-primary mr-2"></i>Search Users
        </h1>
        
        <!-- Search Form -->
        <form method="GET" class="mb-6">
            <div class="relative">
                <input type="text" name="q" value="<?php echo htmlspecialchars($search_query); ?>" 
                       placeholder="Search by username or name..." 
                       class="w-full px-4 py-3 pl-12 bg-white dark:bg-gray-800 rounded-lg border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary">
                <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
                <button type="submit" class="absolute right-2 top-2 bg-primary text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition">
                    Search
                </button>
            </div>
        </form>
    </div>

    <?php if (empty($search_query)): ?>
    <!-- Empty State -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-users text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold mb-2">Search for Users</h3>
        <p class="text-gray-600 dark:text-gray-400">Enter a username or name to find people</p>
    </div>
    <?php elseif (mysqli_num_rows($users) === 0): ?>
    <!-- No Results -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-user-slash text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold mb-2">No Users Found</h3>
        <p class="text-gray-600 dark:text-gray-400">Try searching with a different term</p>
    </div>
    <?php else: ?>
    
    <!-- User Results -->
    <div class="space-y-4">
        <?php while ($user = mysqli_fetch_assoc($users)): ?>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 flex items-center justify-between">
            <a href="<?php echo BASE_URL; ?>/profile.php?id=<?php echo $user['id']; ?>" class="flex items-center space-x-4 flex-1">
                <?php if ($user['profile_pic']): ?>
                <img src="<?php echo BASE_URL . '/uploads/profile_pics/' . $user['profile_pic']; ?>" 
                     alt="<?php echo htmlspecialchars($user['username']); ?>" 
                     class="w-16 h-16 rounded-full object-cover">
                <?php else: ?>
                <div class="w-16 h-16 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white text-2xl font-bold">
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                </div>
                <?php endif; ?>
                
                <div>
                    <p class="font-semibold text-lg"><?php echo htmlspecialchars($user['username']); ?></p>
                    <p class="text-gray-600 dark:text-gray-400"><?php echo htmlspecialchars($user['full_name']); ?></p>
                    <?php if ($user['bio']): ?>
                    <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars(substr($user['bio'], 0, 60)) . (strlen($user['bio']) > 60 ? '...' : ''); ?></p>
                    <?php endif; ?>
                </div>
            </a>
            
            <form method="POST" class="ml-4">
                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                <button type="submit" name="toggle_follow"
                        class="<?php echo $user['is_following'] > 0 ? 'bg-gray-200 dark:bg-gray-700' : 'bg-gradient-to-r from-primary to-secondary text-white'; ?> px-6 py-2 rounded-lg hover:opacity-90 transition whitespace-nowrap">
                    <?php echo $user['is_following'] > 0 ? 'Unfollow' : 'Follow'; ?>
                </button>
            </form>
        </div>
        <?php endwhile; ?>
    </div>
    
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>
