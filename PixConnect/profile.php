<?php
require_once __DIR__ . '/common/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$current_user_id = $_SESSION['user_id'];
$profile_user_id = isset($_GET['id']) ? (int)$_GET['id'] : $current_user_id;
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'posts';

// Handle follow/unfollow
if (isset($_POST['toggle_follow'])) {
    $query = "SELECT id FROM followers WHERE follower_id = ? AND following_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $profile_user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $query = "DELETE FROM followers WHERE follower_id = ? AND following_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $profile_user_id);
        mysqli_stmt_execute($stmt);
    } else {
        $query = "INSERT INTO followers (follower_id, following_id, created_at) VALUES (?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $profile_user_id);
        mysqli_stmt_execute($stmt);
        
        $query = "INSERT INTO notifications (user_id, from_user_id, type, message, created_at, is_read) VALUES (?, ?, 'follow', 'started following you', NOW(), 0)";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $profile_user_id, $current_user_id);
        mysqli_stmt_execute($stmt);
    }
    
    header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $profile_user_id);
    exit();
}

// Get user info
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $profile_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    redirect('index.php');
}

// Get follower/following counts
$query = "SELECT 
          (SELECT COUNT(*) FROM followers WHERE following_id = ?) as followers_count,
          (SELECT COUNT(*) FROM followers WHERE follower_id = ?) as following_count,
          (SELECT COUNT(*) FROM posts WHERE user_id = ?) as posts_count";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "iii", $profile_user_id, $profile_user_id, $profile_user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$stats = mysqli_fetch_assoc($result);

// Check if current user follows this profile
$is_following = false;
if ($current_user_id != $profile_user_id) {
    $query = "SELECT id FROM followers WHERE follower_id = ? AND following_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $current_user_id, $profile_user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $is_following = mysqli_num_rows($result) > 0;
}

// Get posts based on tab
if ($tab === 'posts') {
    $query = "SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $profile_user_id);
} elseif ($tab === 'saved') {
    $query = "SELECT p.* FROM posts p
              JOIN bookmarks b ON p.id = b.post_id
              WHERE b.user_id = ?
              ORDER BY b.created_at DESC";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $current_user_id);
}

mysqli_stmt_execute($stmt);
$posts = mysqli_stmt_get_result($stmt);

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-4xl mx-auto px-4 py-6">
    <!-- Profile Header -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-8">
            <!-- Profile Picture -->
            <div class="flex-shrink-0">
                <?php if ($user['profile_pic']): ?>
                <img src="<?php echo BASE_URL . '/uploads/profile_pics/' . $user['profile_pic']; ?>" 
                     alt="<?php echo htmlspecialchars($user['username']); ?>" 
                     class="w-32 h-32 rounded-full object-cover border-4 border-primary">
                <?php else: ?>
                <div class="w-32 h-32 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white text-4xl font-bold border-4 border-primary">
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Profile Info -->
            <div class="flex-1 text-center md:text-left">
                <div class="flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-4 mb-4">
                    <h2 class="text-2xl font-bold"><?php echo htmlspecialchars($user['username']); ?></h2>
                    
                    <?php if ($current_user_id === $profile_user_id): ?>
                    <a href="<?php echo BASE_URL; ?>/settings.php" 
                       class="bg-gray-200 dark:bg-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                        <i class="fas fa-cog mr-2"></i>Edit Profile
                    </a>
                    <?php else: ?>
                    <form method="POST" class="inline">
                        <button type="submit" name="toggle_follow"
                                class="<?php echo $is_following ? 'bg-gray-200 dark:bg-gray-700' : 'bg-gradient-to-r from-primary to-secondary text-white'; ?> px-6 py-2 rounded-lg hover:opacity-90 transition">
                            <?php echo $is_following ? 'Unfollow' : 'Follow'; ?>
                        </button>
                    </form>
                    <?php endif; ?>
                </div>

                <!-- Stats -->
                <div class="flex justify-center md:justify-start space-x-8 mb-4">
                    <div class="text-center">
                        <p class="font-bold text-xl"><?php echo $stats['posts_count']; ?></p>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Posts</p>
                    </div>
                    <div class="text-center">
                        <p class="font-bold text-xl"><?php echo $stats['followers_count']; ?></p>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Followers</p>
                    </div>
                    <div class="text-center">
                        <p class="font-bold text-xl"><?php echo $stats['following_count']; ?></p>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Following</p>
                    </div>
                </div>

                <!-- Bio -->
                <div>
                    <p class="font-semibold"><?php echo htmlspecialchars($user['full_name']); ?></p>
                    <?php if ($user['bio']): ?>
                    <p class="text-gray-600 dark:text-gray-400 mt-2"><?php echo nl2br(htmlspecialchars($user['bio'])); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg mb-6">
        <div class="flex border-b border-gray-200 dark:border-gray-700">
            <a href="?id=<?php echo $profile_user_id; ?>&tab=posts" 
               class="flex-1 text-center py-4 <?php echo $tab === 'posts' ? 'border-b-2 border-primary text-primary' : 'text-gray-600 dark:text-gray-400'; ?> hover:text-primary transition">
                <i class="fas fa-th mr-2"></i>Posts
            </a>
            <?php if ($current_user_id === $profile_user_id): ?>
            <a href="?id=<?php echo $profile_user_id; ?>&tab=saved" 
               class="flex-1 text-center py-4 <?php echo $tab === 'saved' ? 'border-b-2 border-primary text-primary' : 'text-gray-600 dark:text-gray-400'; ?> hover:text-primary transition">
                <i class="fas fa-bookmark mr-2"></i>Saved
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Posts Grid -->
    <?php if (mysqli_num_rows($posts) === 0): ?>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-images text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold mb-2">No Posts Yet</h3>
        <p class="text-gray-600 dark:text-gray-400">
            <?php echo $current_user_id === $profile_user_id ? 'Share your first photo or video' : 'This user hasn\'t posted anything yet'; ?>
        </p>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-3 gap-1 md:gap-4">
        <?php while ($post = mysqli_fetch_assoc($posts)): ?>
        <a href="<?php echo BASE_URL; ?>/post.php?id=<?php echo $post['id']; ?>" 
           class="relative aspect-square bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden group">
            <?php if ($post['media_type'] === 'image'): ?>
            <img src="<?php echo BASE_URL . '/uploads/posts/' . $post['media_path']; ?>" 
                 alt="Post" 
                 class="w-full h-full object-cover">
            <?php elseif ($post['media_type'] === 'video'): ?>
            <video class="w-full h-full object-cover">
                <source src="<?php echo BASE_URL . '/uploads/posts/' . $post['media_path']; ?>" type="video/mp4">
            </video>
            <div class="absolute top-2 right-2">
                <i class="fas fa-play-circle text-white text-2xl"></i>
            </div>
            <?php endif; ?>
            
            <!-- Hover Overlay -->
            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-6 text-white">
                <div class="flex items-center">
                    <i class="fas fa-heart mr-2"></i>
                    <span><?php echo $post['likes_count']; ?></span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-comment mr-2"></i>
                    <span><?php echo $post['comments_count']; ?></span>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>
