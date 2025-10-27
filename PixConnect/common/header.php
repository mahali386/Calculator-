<?php
if (!isset($conn)) {
    require_once __DIR__ . '/config.php';
}

$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isLoggedIn();
$user_id = $is_logged_in ? $_SESSION['user_id'] : null;

// Get user info if logged in
$user_info = null;
if ($is_logged_in) {
    $query = "SELECT username, profile_pic FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user_info = mysqli_fetch_assoc($result);
}

// Get unread notifications count
$unread_count = 0;
if ($is_logged_in) {
    $query = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    $unread_count = $row['count'];
}
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $theme === 'dark' ? 'dark' : ''; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PixConnect - Social Media Platform</title>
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
        
        input, textarea {
            -webkit-user-select: text;
            -moz-user-select: text;
            -ms-user-select: text;
            user-select: text;
        }
        
        body {
            touch-action: pan-x pan-y;
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen">
    <script>
        // Disable right-click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
        
        // Disable text selection
        document.addEventListener('selectstart', function(e) {
            if (e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
                e.preventDefault();
            }
        });
        
        // Disable zoom
        document.addEventListener('wheel', function(e) {
            if (e.ctrlKey) {
                e.preventDefault();
            }
        }, { passive: false });
        
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === '+' || e.key === '-' || e.key === '=')) {
                e.preventDefault();
            }
        });
        
        // Disable pinch zoom on mobile
        document.addEventListener('touchmove', function(e) {
            if (e.touches.length > 1) {
                e.preventDefault();
            }
        }, { passive: false });
    </script>

    <?php if ($is_logged_in): ?>
    <!-- Top Navigation Bar (Desktop) -->
    <nav class="hidden md:block fixed top-0 left-0 right-0 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 z-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="<?php echo BASE_URL; ?>/index.php" class="flex items-center space-x-2">
                    <i class="fas fa-camera-retro text-2xl text-primary"></i>
                    <span class="text-xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">PixConnect</span>
                </a>

                <!-- Search Bar -->
                <form action="<?php echo BASE_URL; ?>/search_results.php" method="GET" class="flex-1 max-w-md mx-8">
                    <div class="relative">
                        <input type="text" name="q" placeholder="Search users..." 
                               class="w-full px-4 py-2 pl-10 bg-gray-100 dark:bg-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </form>

                <!-- Navigation Icons -->
                <div class="flex items-center space-x-6">
                    <a href="<?php echo BASE_URL; ?>/index.php" class="<?php echo $current_page === 'index.php' ? 'text-primary' : 'text-gray-600 dark:text-gray-400 hover:text-primary'; ?>">
                        <i class="fas fa-home text-2xl"></i>
                    </a>
                    <a href="<?php echo BASE_URL; ?>/explore.php" class="<?php echo $current_page === 'explore.php' ? 'text-primary' : 'text-gray-600 dark:text-gray-400 hover:text-primary'; ?>">
                        <i class="fas fa-compass text-2xl"></i>
                    </a>
                    <a href="<?php echo BASE_URL; ?>/notifications.php" class="relative <?php echo $current_page === 'notifications.php' ? 'text-primary' : 'text-gray-600 dark:text-gray-400 hover:text-primary'; ?>">
                        <i class="fas fa-bell text-2xl"></i>
                        <?php if ($unread_count > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?php echo $unread_count > 9 ? '9+' : $unread_count; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?php echo BASE_URL; ?>/profile.php?id=<?php echo $user_id; ?>" class="<?php echo $current_page === 'profile.php' ? 'text-primary' : 'text-gray-600 dark:text-gray-400 hover:text-primary'; ?>">
                        <?php if ($user_info && $user_info['profile_pic']): ?>
                        <img src="<?php echo BASE_URL . '/uploads/profile_pics/' . $user_info['profile_pic']; ?>" alt="Profile" class="w-8 h-8 rounded-full object-cover border-2 border-primary">
                        <?php else: ?>
                        <i class="fas fa-user-circle text-2xl"></i>
                        <?php endif; ?>
                    </a>
                    
                    <!-- Theme Toggle -->
                    <form method="POST" class="inline">
                        <button type="submit" name="toggle_theme" class="text-gray-600 dark:text-gray-400 hover:text-primary">
                            <i class="fas fa-<?php echo $theme === 'dark' ? 'sun' : 'moon'; ?> text-2xl"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Top Bar -->
    <div class="md:hidden fixed top-0 left-0 right-0 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 z-50">
        <div class="flex items-center justify-between px-4 h-14">
            <a href="<?php echo BASE_URL; ?>/index.php" class="flex items-center space-x-2">
                <i class="fas fa-camera-retro text-xl text-primary"></i>
                <span class="text-lg font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">PixConnect</span>
            </a>
            <div class="flex items-center space-x-4">
                <a href="<?php echo BASE_URL; ?>/notifications.php" class="relative text-gray-600 dark:text-gray-400">
                    <i class="fas fa-bell text-xl"></i>
                    <?php if ($unread_count > 0): ?>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center"><?php echo $unread_count > 9 ? '9+' : $unread_count; ?></span>
                    <?php endif; ?>
                </a>
                <form method="POST" class="inline">
                    <button type="submit" name="toggle_theme" class="text-gray-600 dark:text-gray-400">
                        <i class="fas fa-<?php echo $theme === 'dark' ? 'sun' : 'moon'; ?> text-xl"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content Wrapper -->
    <div class="pt-16 md:pt-16 pb-16 md:pb-0">
    <?php endif; ?>
