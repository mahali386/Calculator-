<?php
require_once __DIR__ . '/common/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$post_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle like/unlike
if (isset($_POST['toggle_like'])) {
    $query = "SELECT id FROM likes WHERE post_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        $query = "DELETE FROM likes WHERE post_id = ? AND user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);
        mysqli_stmt_execute($stmt);
        
        $query = "UPDATE posts SET likes_count = likes_count - 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $post_id);
        mysqli_stmt_execute($stmt);
    } else {
        $query = "INSERT INTO likes (post_id, user_id, created_at) VALUES (?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "ii", $post_id, $user_id);
        mysqli_stmt_execute($stmt);
        
        $query = "UPDATE posts SET likes_count = likes_count + 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $post_id);
        mysqli_stmt_execute($stmt);
    }
    
    header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $post_id);
    exit();
}

// Handle comment submission
if (isset($_POST['add_comment'])) {
    $comment_text = sanitize($_POST['comment_text']);
    
    if (!empty($comment_text)) {
        $query = "INSERT INTO comments (post_id, user_id, comment_text, created_at) VALUES (?, ?, ?, NOW())";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "iis", $post_id, $user_id, $comment_text);
        mysqli_stmt_execute($stmt);
        
        $query = "UPDATE posts SET comments_count = comments_count + 1 WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $post_id);
        mysqli_stmt_execute($stmt);
        
        header("Location: " . $_SERVER['PHP_SELF'] . "?id=" . $post_id);
        exit();
    }
}

// Handle report
if (isset($_POST['report_post'])) {
    $reason = sanitize($_POST['reason']);
    
    $query = "INSERT INTO reports (post_id, user_id, reason, created_at) VALUES (?, ?, ?, NOW())";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "iis", $post_id, $user_id, $reason);
    mysqli_stmt_execute($stmt);
    
    $success = 'Post reported successfully';
}

// Get post details
$query = "SELECT p.*, u.username, u.profile_pic, 
          (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) as user_liked
          FROM posts p
          JOIN users u ON p.user_id = u.id
          WHERE p.id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $user_id, $post_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$post = mysqli_fetch_assoc($result);

if (!$post) {
    redirect('index.php');
}

// Get comments
$query = "SELECT c.*, u.username, u.profile_pic FROM comments c
          JOIN users u ON c.user_id = u.id
          WHERE c.post_id = ?
          ORDER BY c.created_at DESC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $post_id);
mysqli_stmt_execute($stmt);
$comments = mysqli_stmt_get_result($stmt);

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-4xl mx-auto px-4 py-6">
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Post Media -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
            <?php if ($post['media_type'] === 'image'): ?>
            <img src="<?php echo BASE_URL . '/uploads/posts/' . $post['media_path']; ?>" 
                 alt="Post" 
                 class="w-full h-auto">
            <?php elseif ($post['media_type'] === 'video'): ?>
            <video controls class="w-full">
                <source src="<?php echo BASE_URL . '/uploads/posts/' . $post['media_path']; ?>" type="video/mp4">
            </video>
            <?php endif; ?>
        </div>

        <!-- Post Details -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg flex flex-col">
            <!-- Post Header -->
            <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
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
                
                <!-- Report Button -->
                <button onclick="document.getElementById('reportModal').classList.remove('hidden')" 
                        class="text-gray-600 dark:text-gray-400 hover:text-red-500">
                    <i class="fas fa-flag"></i>
                </button>
            </div>

            <!-- Comments Section -->
            <div class="flex-1 overflow-y-auto p-4 space-y-4" style="max-height: 400px;">
                <!-- Caption -->
                <?php if ($post['caption']): ?>
                <div class="flex space-x-3">
                    <?php if ($post['profile_pic']): ?>
                    <img src="<?php echo BASE_URL . '/uploads/profile_pics/' . $post['profile_pic']; ?>" 
                         alt="<?php echo htmlspecialchars($post['username']); ?>" 
                         class="w-8 h-8 rounded-full object-cover">
                    <?php else: ?>
                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white text-sm font-bold">
                        <?php echo strtoupper(substr($post['username'], 0, 1)); ?>
                    </div>
                    <?php endif; ?>
                    <div>
                        <p><span class="font-semibold"><?php echo htmlspecialchars($post['username']); ?></span> <?php echo nl2br(htmlspecialchars($post['caption'])); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Comments -->
                <?php while ($comment = mysqli_fetch_assoc($comments)): ?>
                <div class="flex space-x-3">
                    <?php if ($comment['profile_pic']): ?>
                    <img src="<?php echo BASE_URL . '/uploads/profile_pics/' . $comment['profile_pic']; ?>" 
                         alt="<?php echo htmlspecialchars($comment['username']); ?>" 
                         class="w-8 h-8 rounded-full object-cover">
                    <?php else: ?>
                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white text-sm font-bold">
                        <?php echo strtoupper(substr($comment['username'], 0, 1)); ?>
                    </div>
                    <?php endif; ?>
                    <div class="flex-1">
                        <p><span class="font-semibold"><?php echo htmlspecialchars($comment['username']); ?></span> <?php echo htmlspecialchars($comment['comment_text']); ?></p>
                        <p class="text-xs text-gray-500 mt-1"><?php echo timeAgo($comment['created_at']); ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <!-- Post Actions -->
            <div class="border-t border-gray-200 dark:border-gray-700 p-4">
                <div class="flex items-center space-x-4 mb-3">
                    <form method="POST" class="inline">
                        <button type="submit" name="toggle_like" class="<?php echo $post['user_liked'] > 0 ? 'text-red-500' : 'text-gray-600 dark:text-gray-400'; ?> hover:text-red-500 transition">
                            <i class="<?php echo $post['user_liked'] > 0 ? 'fas' : 'far'; ?> fa-heart text-2xl"></i>
                        </button>
                    </form>
                    <button class="text-gray-600 dark:text-gray-400 hover:text-primary transition">
                        <i class="far fa-comment text-2xl"></i>
                    </button>
                    <button class="text-gray-600 dark:text-gray-400 hover:text-primary transition">
                        <i class="far fa-paper-plane text-2xl"></i>
                    </button>
                </div>

                <p class="font-semibold mb-3"><?php echo $post['likes_count']; ?> likes</p>

                <!-- Add Comment Form -->
                <form method="POST" class="flex space-x-2">
                    <input type="text" name="comment_text" required
                           class="flex-1 px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary"
                           placeholder="Add a comment...">
                    <button type="submit" name="add_comment"
                            class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition">
                        Post
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Report Modal -->
<div id="reportModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full">
        <h3 class="text-xl font-bold mb-4">Report Post</h3>
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">Reason</label>
                <select name="reason" required class="w-full px-4 py-2 rounded-lg bg-gray-100 dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary">
                    <option value="spam">Spam</option>
                    <option value="inappropriate">Inappropriate Content</option>
                    <option value="harassment">Harassment</option>
                    <option value="violence">Violence</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="flex space-x-3">
                <button type="submit" name="report_post" class="flex-1 bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">
                    Report
                </button>
                <button type="button" onclick="document.getElementById('reportModal').classList.add('hidden')" 
                        class="flex-1 bg-gray-300 dark:bg-gray-700 py-2 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-600">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>
