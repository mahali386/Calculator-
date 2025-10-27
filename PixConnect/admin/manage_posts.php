<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'pixconnect_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
mysqli_set_charset($conn, "utf8mb4");

$success = '';

// Handle post deletion
if (isset($_POST['delete_post'])) {
    $post_id = (int)$_POST['post_id'];
    
    // Get post media path
    $query = "SELECT media_path FROM posts WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $post_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $post = mysqli_fetch_assoc($result);
    
    if ($post) {
        // Delete file
        $file_path = __DIR__ . '/../uploads/posts/' . $post['media_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // Delete from database
        $query = "DELETE FROM posts WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $post_id);
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Post deleted successfully';
        }
    }
}

// Get all posts
$query = "SELECT p.*, u.username, u.profile_pic FROM posts p
          JOIN users u ON p.user_id = u.id
          ORDER BY p.created_at DESC";
$posts = mysqli_query($conn, $query);

$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'dark';
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $theme === 'dark' ? 'dark' : ''; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Posts - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#8B5CF6',
                        secondary: '#EC4899',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-3">
                    <a href="index.php" class="flex items-center space-x-3">
                        <i class="fas fa-shield-alt text-2xl text-primary"></i>
                        <span class="text-xl font-bold">Admin Panel</span>
                    </a>
                </div>
                <a href="logout.php" class="text-red-500 hover:text-red-600">
                    <i class="fas fa-sign-out-alt text-xl"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">
                <i class="fas fa-images text-primary mr-2"></i>Manage Posts
            </h1>
            <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>

        <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
        </div>
        <?php endif; ?>

        <!-- Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php while ($post = mysqli_fetch_assoc($posts)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                <!-- Post Media -->
                <div class="relative bg-black aspect-square">
                    <?php if ($post['media_type'] === 'image'): ?>
                    <img src="../uploads/posts/<?php echo $post['media_path']; ?>" 
                         alt="Post" 
                         class="w-full h-full object-contain">
                    <?php elseif ($post['media_type'] === 'video'): ?>
                    <video class="w-full h-full object-contain">
                        <source src="../uploads/posts/<?php echo $post['media_path']; ?>" type="video/mp4">
                    </video>
                    <div class="absolute top-2 right-2">
                        <i class="fas fa-play-circle text-white text-3xl"></i>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Post Info -->
                <div class="p-4">
                    <div class="flex items-center space-x-3 mb-3">
                        <?php if ($post['profile_pic']): ?>
                        <img src="../uploads/profile_pics/<?php echo $post['profile_pic']; ?>" 
                             class="w-10 h-10 rounded-full object-cover">
                        <?php else: ?>
                        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white font-bold">
                            <?php echo strtoupper(substr($post['username'], 0, 1)); ?>
                        </div>
                        <?php endif; ?>
                        <div>
                            <p class="font-semibold"><?php echo htmlspecialchars($post['username']); ?></p>
                            <p class="text-xs text-gray-500"><?php echo date('M j, Y', strtotime($post['created_at'])); ?></p>
                        </div>
                    </div>

                    <?php if ($post['caption']): ?>
                    <p class="text-sm mb-3"><?php echo htmlspecialchars(substr($post['caption'], 0, 100)) . (strlen($post['caption']) > 100 ? '...' : ''); ?></p>
                    <?php endif; ?>

                    <div class="flex items-center justify-between text-sm text-gray-500 mb-3">
                        <span><i class="fas fa-heart text-red-500 mr-1"></i><?php echo $post['likes_count']; ?></span>
                        <span><i class="fas fa-comment text-blue-500 mr-1"></i><?php echo $post['comments_count']; ?></span>
                    </div>

                    <div class="flex space-x-2">
                        <a href="../post.php?id=<?php echo $post['id']; ?>" target="_blank" 
                           class="flex-1 bg-blue-500 text-white py-2 rounded-lg text-center hover:bg-blue-600">
                            <i class="fas fa-eye mr-1"></i>View
                        </a>
                        <form method="POST" class="flex-1" onsubmit="return confirm('Delete this post permanently?');">
                            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                            <button type="submit" name="delete_post" 
                                    class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
