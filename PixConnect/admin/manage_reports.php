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

// Handle report actions
if (isset($_POST['delete_post'])) {
    $post_id = (int)$_POST['post_id'];
    $report_id = (int)$_POST['report_id'];
    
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
        
        // Delete post
        $query = "DELETE FROM posts WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $post_id);
        mysqli_stmt_execute($stmt);
        
        // Delete report
        $query = "DELETE FROM reports WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $report_id);
        mysqli_stmt_execute($stmt);
        
        $success = 'Post deleted and report resolved';
    }
}

if (isset($_POST['dismiss_report'])) {
    $report_id = (int)$_POST['report_id'];
    $query = "DELETE FROM reports WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $report_id);
    if (mysqli_stmt_execute($stmt)) {
        $success = 'Report dismissed';
    }
}

// Get all reports
$query = "SELECT r.*, p.media_path, p.media_type, p.caption, 
          u1.username as reporter_username,
          u2.username as post_owner_username
          FROM reports r
          JOIN posts p ON r.post_id = p.id
          JOIN users u1 ON r.user_id = u1.id
          JOIN users u2 ON p.user_id = u2.id
          ORDER BY r.created_at DESC";
$reports = mysqli_query($conn, $query);

$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'dark';
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $theme === 'dark' ? 'dark' : ''; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports - Admin</title>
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
                <i class="fas fa-flag text-primary mr-2"></i>Manage Reports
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

        <?php if (mysqli_num_rows($reports) === 0): ?>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">No Reports</h3>
            <p class="text-gray-600 dark:text-gray-400">All reports have been resolved</p>
        </div>
        <?php else: ?>

        <!-- Reports List -->
        <div class="space-y-6">
            <?php while ($report = mysqli_fetch_assoc($reports)): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Post Preview -->
                    <div>
                        <h3 class="font-bold mb-3">Reported Post</h3>
                        <div class="bg-black rounded-lg overflow-hidden mb-3">
                            <?php if ($report['media_type'] === 'image'): ?>
                            <img src="../uploads/posts/<?php echo $report['media_path']; ?>" 
                                 alt="Post" 
                                 class="w-full h-64 object-contain">
                            <?php elseif ($report['media_type'] === 'video'): ?>
                            <video class="w-full h-64 object-contain">
                                <source src="../uploads/posts/<?php echo $report['media_path']; ?>" type="video/mp4">
                            </video>
                            <?php endif; ?>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <strong>Posted by:</strong> @<?php echo htmlspecialchars($report['post_owner_username']); ?>
                        </p>
                        <?php if ($report['caption']): ?>
                        <p class="text-sm mt-2"><?php echo htmlspecialchars(substr($report['caption'], 0, 150)) . (strlen($report['caption']) > 150 ? '...' : ''); ?></p>
                        <?php endif; ?>
                    </div>

                    <!-- Report Details -->
                    <div>
                        <h3 class="font-bold mb-3">Report Details</h3>
                        <div class="space-y-3">
                            <div>
                                <p class="text-sm text-gray-500">Reported by</p>
                                <p class="font-semibold">@<?php echo htmlspecialchars($report['reporter_username']); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Reason</p>
                                <p class="font-semibold capitalize"><?php echo htmlspecialchars($report['reason']); ?></p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Reported on</p>
                                <p class="font-semibold"><?php echo date('M j, Y g:i A', strtotime($report['created_at'])); ?></p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-6 space-y-3">
                            <a href="../post.php?id=<?php echo $report['post_id']; ?>" target="_blank" 
                               class="block w-full bg-blue-500 text-white py-2 rounded-lg text-center hover:bg-blue-600">
                                <i class="fas fa-eye mr-2"></i>View Full Post
                            </a>
                            <form method="POST" onsubmit="return confirm('Delete this post permanently?');">
                                <input type="hidden" name="post_id" value="<?php echo $report['post_id']; ?>">
                                <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                                <button type="submit" name="delete_post" 
                                        class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600">
                                    <i class="fas fa-trash mr-2"></i>Delete Post
                                </button>
                            </form>
                            <form method="POST">
                                <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                                <button type="submit" name="dismiss_report" 
                                        class="w-full bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600">
                                    <i class="fas fa-times mr-2"></i>Dismiss Report
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <?php endif; ?>
    </div>
</body>
</html>
