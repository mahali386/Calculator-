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

// Get statistics
$stats = [];

$query = "SELECT COUNT(*) as total FROM users";
$result = mysqli_query($conn, $query);
$stats['users'] = mysqli_fetch_assoc($result)['total'];

$query = "SELECT COUNT(*) as total FROM posts";
$result = mysqli_query($conn, $query);
$stats['posts'] = mysqli_fetch_assoc($result)['total'];

$query = "SELECT SUM(likes_count) as total FROM posts";
$result = mysqli_query($conn, $query);
$stats['likes'] = mysqli_fetch_assoc($result)['total'] ?? 0;

$query = "SELECT COUNT(*) as total FROM comments";
$result = mysqli_query($conn, $query);
$stats['comments'] = mysqli_fetch_assoc($result)['total'];

$query = "SELECT COUNT(*) as total FROM reports";
$result = mysqli_query($conn, $query);
$stats['reports'] = mysqli_fetch_assoc($result)['total'];

// Get recent users
$query = "SELECT * FROM users ORDER BY created_at DESC LIMIT 5";
$recent_users = mysqli_query($conn, $query);

// Get recent posts
$query = "SELECT p.*, u.username FROM posts p JOIN users u ON p.user_id = u.id ORDER BY p.created_at DESC LIMIT 5";
$recent_posts = mysqli_query($conn, $query);

$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'dark';
if (isset($_POST['toggle_theme'])) {
    $_SESSION['theme'] = $_SESSION['theme'] === 'dark' ? 'light' : 'dark';
    $theme = $_SESSION['theme'];
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $theme === 'dark' ? 'dark' : ''; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PixConnect</title>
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
    <style>
        * {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <script>
        document.addEventListener('contextmenu', function(e) { e.preventDefault(); });
        document.addEventListener('selectstart', function(e) { e.preventDefault(); });
        document.addEventListener('wheel', function(e) {
            if (e.ctrlKey) { e.preventDefault(); }
        }, { passive: false });
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === '+' || e.key === '-' || e.key === '=')) {
                e.preventDefault();
            }
        });
    </script>

    <!-- Admin Navigation -->
    <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-shield-alt text-2xl text-primary"></i>
                    <span class="text-xl font-bold">Admin Panel</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <form method="POST" class="inline">
                        <button type="submit" name="toggle_theme" class="text-gray-600 dark:text-gray-400 hover:text-primary">
                            <i class="fas fa-<?php echo $theme === 'dark' ? 'sun' : 'moon'; ?> text-xl"></i>
                        </button>
                    </form>
                    <a href="logout.php" class="text-red-500 hover:text-red-600">
                        <i class="fas fa-sign-out-alt text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6">
        <!-- Admin Menu -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <a href="index.php" class="bg-gradient-to-r from-primary to-secondary text-white p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-chart-line text-3xl mb-2"></i>
                <p class="font-semibold">Dashboard</p>
            </a>
            <a href="manage_users.php" class="bg-white dark:bg-gray-800 p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-users text-3xl mb-2 text-blue-500"></i>
                <p class="font-semibold">Manage Users</p>
            </a>
            <a href="manage_posts.php" class="bg-white dark:bg-gray-800 p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-images text-3xl mb-2 text-green-500"></i>
                <p class="font-semibold">Manage Posts</p>
            </a>
            <a href="manage_reports.php" class="bg-white dark:bg-gray-800 p-4 rounded-lg text-center hover:shadow-lg transition">
                <i class="fas fa-flag text-3xl mb-2 text-red-500"></i>
                <p class="font-semibold">Reports (<?php echo $stats['reports']; ?>)</p>
            </a>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Users</p>
                        <p class="text-3xl font-bold"><?php echo $stats['users']; ?></p>
                    </div>
                    <i class="fas fa-users text-4xl text-blue-500"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Posts</p>
                        <p class="text-3xl font-bold"><?php echo $stats['posts']; ?></p>
                    </div>
                    <i class="fas fa-images text-4xl text-green-500"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Likes</p>
                        <p class="text-3xl font-bold"><?php echo $stats['likes']; ?></p>
                    </div>
                    <i class="fas fa-heart text-4xl text-red-500"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Comments</p>
                        <p class="text-3xl font-bold"><?php echo $stats['comments']; ?></p>
                    </div>
                    <i class="fas fa-comments text-4xl text-purple-500"></i>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Pending Reports</p>
                        <p class="text-3xl font-bold"><?php echo $stats['reports']; ?></p>
                    </div>
                    <i class="fas fa-flag text-4xl text-orange-500"></i>
                </div>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Recent Users -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-user-plus text-primary mr-2"></i>Recent Users
                </h3>
                <div class="space-y-3">
                    <?php while ($user = mysqli_fetch_assoc($recent_users)): ?>
                    <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                        <div>
                            <p class="font-semibold"><?php echo htmlspecialchars($user['username']); ?></p>
                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <a href="manage_users.php" class="text-primary hover:underline text-sm">View</a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>

            <!-- Recent Posts -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">
                    <i class="fas fa-image text-primary mr-2"></i>Recent Posts
                </h3>
                <div class="space-y-3">
                    <?php while ($post = mysqli_fetch_assoc($recent_posts)): ?>
                    <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-3">
                        <div>
                            <p class="font-semibold">@<?php echo htmlspecialchars($post['username']); ?></p>
                            <p class="text-sm text-gray-500"><?php echo htmlspecialchars(substr($post['caption'], 0, 50)) . (strlen($post['caption']) > 50 ? '...' : ''); ?></p>
                        </div>
                        <a href="manage_posts.php" class="text-primary hover:underline text-sm">View</a>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
