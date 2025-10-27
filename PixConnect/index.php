<?php
require_once __DIR__ . '/common/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Handle like/unlike
if (isset($_POST['toggle_like'])) {
    $post_id = (int)$_POST['post_id'];
    
    // Check if already liked
    $query = "SELECT id FROM likes WHERE post_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        // Unlike
        $query = "DELETE FROM likes WHERE post_id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);
        mysqli_stmt_execute($stmt);
        
        // Update likes count
        $query = "UPDATE posts SET likes_count = likes_count - 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $post_id);
        mysqli_stmt_execute($stmt);
    } else {
        // Like
        $query = "INSERT INTO likes (post_id, user_id, created_at) VALUES (?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);
        mysqli_stmt_execute($stmt);
        
        // Update likes count
        $query = "UPDATE posts SET likes_count = likes_count + 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $post_id);
        mysqli_stmt_execute($stmt);
        
        // Get post owner
        $query = "SELECT user_id FROM posts WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $post_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $post = mysqli_fetch_assoc($result);
        
        // Create notification
        if ($post['user_id'] != $user_id) {
            $query = "INSERT INTO notifications (user_id, from_user_id, type, message, created_at, is_read) VALUES (?, ?, 'like', 'liked your post', NOW(), 0)";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ii", $post['user_id'], $user_id);
            mysqli_stmt_execute($stmt);
        }
    }
    
    header("Location: " . $_SERVER['PHP_SELF'] . "?page=" . $page);
    exit();
}

// Get posts from followed users
$query = "SELECT p.*, u.username, u.profile_pic, 
          (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) as user_liked
          FROM posts p
          JOIN users u ON p.user_id = u.id
          WHERE p.user_id IN (SELECT following_id FROM followers WHERE follower_id = ?)
          OR p.user_id = ?
          ORDER BY p.created_at DESC
          LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "iiiii", $user_id, $user_id, $user_id, $per_page, $offset);
mysqli_stmt_execute($stmt);
$posts = mysqli_stmt_get_result($stmt);

// Get total posts count for pagination
$query = "SELECT COUNT(*) as total FROM posts WHERE user_id IN (SELECT following_id FROM followers WHERE follower_id = ?) OR user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$total_row = mysqli_fetch_assoc($result);
$total_posts = $total_row['total'];
$total_pages = ceil($total_posts / $per_page);

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <!-- Create Post Button (Desktop) -->
    <div class="hidden md:block mb-6">
        <a href="<?php echo BASE_URL; ?>/create_post.php" 
           class="flex items-center justify-center space-x-2 bg-gradient-to-r from-primary to-secondary text-white py-3 px-6 rounded-lg hover:shadow-lg transform hover:scale-105 transition duration-200">
            <i class="fas fa-plus"></i>
            <span>Create New Post</span>
        </a>
    </div>

    <?php if (mysqli_num_rows($posts) === 0): ?>
    <!-- Empty State -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-images text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold mb-2">No Posts Yet</h3>
        <p class="text-gray-600 dark:text-gray-400 mb-6">Follow users or create your first post to see content here</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo BASE_URL; ?>/explore.php" 
               class="bg-primary text-white py-2 px-6 rounded-lg hover:bg-opacity-90 transition">
                <i class="fas fa-compass mr-2"></i>Explore
            </a>
            <a href="<?php echo BASE_URL; ?>/create_post.php" 
               class="bg-secondary text-white py-2 px-6 rounded-lg hover:bg-opacity-90 transition">
                <i class="fas fa-plus mr-2"></i>Create Post
            </a>
        </div>
    </div>
    <?php else: ?>
    
    <!-- Posts Feed -->
    <?php while ($post = mysqli_fetch_assoc($posts)): ?>
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg mb-6 overflow-hidden">
        <!-- Post Header -->
        <div class="flex items-center justify-between p-4">
            <a href="<?php echo BASE_URL; ?>/profile.php?id=<?php echo $post['user_id']; ?>" class="flex items-center space-x-3">
                <?php if ($post['profile_pic']): ?>
                <img src="<?php echo BASE_URL . '/uploads/profile_pics/' . $post['profile_pic']; ?>" 
                     alt="<?php echo htmlspecialchars($post['username']); ?>" 
                     class="w-10 h-10 rounded-full object-cover">
                <?php else: ?>
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white font-bold">
                    <?php echo strtoupper(substr($post['username'], 0, 1)); ?>
                </div>
                <?php endif; ?>
                <div>
                    <p class="font-semibold"><?php echo htmlspecialchars($post['username']); ?></p>
                    <p class="text-xs text-gray-500"><?php echo timeAgo($post['created_at']); ?></p>
                </div>
            </a>
            <button class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
                <i class="fas fa-ellipsis-v"></i>
            </button>
        </div>

        <!-- Post Media -->
        <?php if ($post['media_path']): ?>
        <div class="relative bg-black">
            <?php if ($post['media_type'] === 'image'): ?>
            <img src="<?php echo BASE_URL . '/uploads/posts/' . $post['media_path']; ?>" 
                 alt="Post" 
                 class="w-full max-h-96 object-contain">
            <?php elseif ($post['media_type'] === 'video'): ?>
            <video controls class="w-full max-h-96">
                <source src="<?php echo BASE_URL . '/uploads/posts/' . $post['media_path']; ?>" type="video/mp4">
            </video>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Post Actions -->
        <div class="p-4">
            <div class="flex items-center space-x-4 mb-3">
                <form method="POST" class="inline">
                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                    <button type="submit" name="toggle_like" class="<?php echo $post['user_liked'] > 0 ? 'text-red-500' : 'text-gray-600 dark:text-gray-400'; ?> hover:text-red-500 transition">
                        <i class="<?php echo $post['user_liked'] > 0 ? 'fas' : 'far'; ?> fa-heart text-2xl"></i>
                    </button>
                </form>
                <a href="<?php echo BASE_URL; ?>/post.php?id=<?php echo $post['id']; ?>" class="text-gray-600 dark:text-gray-400 hover:text-primary transition">
                    <i class="far fa-comment text-2xl"></i>
                </a>
                <button class="text-gray-600 dark:text-gray-400 hover:text-primary transition">
                    <i class="far fa-paper-plane text-2xl"></i>
                </button>
            </div>

            <!-- Likes Count -->
            <p class="font-semibold mb-2"><?php echo $post['likes_count']; ?> likes</p>

            <!-- Caption -->
            <?php if ($post['caption']): ?>
            <p class="mb-2">
                <span class="font-semibold"><?php echo htmlspecialchars($post['username']); ?></span>
                <span class="ml-2"><?php echo nl2br(htmlspecialchars($post['caption'])); ?></span>
            </p>
            <?php endif; ?>

            <!-- View Comments -->
            <?php if ($post['comments_count'] > 0): ?>
            <a href="<?php echo BASE_URL; ?>/post.php?id=<?php echo $post['id']; ?>" class="text-gray-500 text-sm hover:underline">
                View all <?php echo $post['comments_count']; ?> comments
            </a>
            <?php endif; ?>
        </div>
    </div>
    <?php endwhile; ?>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="flex justify-center space-x-2 mb-6">
        <?php if ($page > 1): ?>
        <a href="?page=<?php echo $page - 1; ?>" class="bg-white dark:bg-gray-800 px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
            <i class="fas fa-chevron-left"></i>
        </a>
        <?php endif; ?>
        
        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
        <a href="?page=<?php echo $i; ?>" 
           class="px-4 py-2 rounded-lg <?php echo $i === $page ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
            <?php echo $i; ?>
        </a>
        <?php endfor; ?>
        
        <?php if ($page < $total_pages): ?>
        <a href="?page=<?php echo $page + 1; ?>" class="bg-white dark:bg-gray-800 px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
            <i class="fas fa-chevron-right"></i>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>
