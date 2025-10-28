<?php
require_once '../common/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireAdminLogin();

// Get statistics
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_echoes = $conn->query("SELECT COUNT(*) as count FROM echoes")->fetch_assoc()['count'];
$active_rooms = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE is_active = 1")->fetch_assoc()['count'];
$reported_content = $conn->query("SELECT COUNT(*) as count FROM reports")->fetch_assoc()['count'];

// Get recent users
$recent_users = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY created_at DESC LIMIT 5");

// Get recent echoes
$recent_echoes = $conn->query("SELECT e.id, e.content_text, e.created_at, u.username 
                               FROM echoes e 
                               INNER JOIN users u ON e.user_id = u.id 
                               ORDER BY e.created_at DESC LIMIT 5");

$page_title = 'Admin Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - EchoSphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="../assets/js/custom.js" defer></script>
    <style>
        body {
            background: #0f172a;
            color: #e2e8f0;
        }
        .admin-card {
            background: #1e293b;
            border: 1px solid #334155;
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="font-sans">
    <!-- Admin Header -->
    <header class="bg-gray-900 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <i class="fas fa-shield-alt text-2xl text-blue-500"></i>
                    <h1 class="text-xl font-bold text-white">EchoSphere Admin</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-400">
                        <i class="fas fa-user-shield mr-2"></i><?php echo $_SESSION['admin_username']; ?>
                    </span>
                    <a href="logout.php" class="text-red-400 hover:text-red-300">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Admin Navigation -->
    <nav class="bg-gray-900 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex space-x-6 py-3">
                <a href="index.php" class="text-purple-400 font-semibold">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
                <a href="manage_users.php" class="text-gray-400 hover:text-purple-400">
                    <i class="fas fa-users mr-2"></i>Users
                </a>
                <a href="manage_echoes.php" class="text-gray-400 hover:text-purple-400">
                    <i class="fas fa-broadcast-tower mr-2"></i>Echoes
                </a>
                <a href="manage_reports.php" class="text-gray-400 hover:text-purple-400">
                    <i class="fas fa-flag mr-2"></i>Reports
                </a>
                <a href="settings.php" class="text-gray-400 hover:text-purple-400">
                    <i class="fas fa-cog mr-2"></i>Settings
                </a>
            </div>
        </div>
    </nav>
    
    <div class="max-w-7xl mx-auto px-4 py-6">
        <h2 class="text-2xl font-bold text-white mb-6">Dashboard Overview</h2>
        
        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="stat-card rounded-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-80 mb-1">Total Users</p>
                        <p class="text-3xl font-bold"><?php echo $total_users; ?></p>
                    </div>
                    <i class="fas fa-users text-4xl opacity-50"></i>
                </div>
            </div>
            
            <div class="stat-card rounded-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-80 mb-1">Total Echoes</p>
                        <p class="text-3xl font-bold"><?php echo $total_echoes; ?></p>
                    </div>
                    <i class="fas fa-broadcast-tower text-4xl opacity-50"></i>
                </div>
            </div>
            
            <div class="stat-card rounded-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-80 mb-1">Active Rooms</p>
                        <p class="text-3xl font-bold"><?php echo $active_rooms; ?></p>
                    </div>
                    <i class="fas fa-door-open text-4xl opacity-50"></i>
                </div>
            </div>
            
            <div class="stat-card rounded-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-80 mb-1">Reported Content</p>
                        <p class="text-3xl font-bold"><?php echo $reported_content; ?></p>
                    </div>
                    <i class="fas fa-flag text-4xl opacity-50"></i>
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Users -->
            <div class="admin-card rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">
                    <i class="fas fa-user-plus mr-2"></i>Recent Users
                </h3>
                <div class="space-y-3">
                    <?php while ($user = $recent_users->fetch_assoc()): ?>
                    <div class="flex items-center justify-between p-3 bg-gray-800 rounded-lg">
                        <div>
                            <p class="font-semibold text-white"><?php echo htmlspecialchars($user['username']); ?></p>
                            <p class="text-xs text-gray-400"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <span class="text-xs text-gray-500"><?php echo timeAgo($user['created_at']); ?></span>
                    </div>
                    <?php endwhile; ?>
                </div>
                <a href="manage_users.php" class="block text-center mt-4 text-purple-400 hover:text-purple-300 text-sm font-semibold">
                    View All Users <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            <!-- Recent Echoes -->
            <div class="admin-card rounded-xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">
                    <i class="fas fa-broadcast-tower mr-2"></i>Recent Echoes
                </h3>
                <div class="space-y-3">
                    <?php while ($echo = $recent_echoes->fetch_assoc()): ?>
                    <div class="p-3 bg-gray-800 rounded-lg">
                        <p class="text-sm text-gray-300 mb-2">
                            <?php echo htmlspecialchars(substr($echo['content_text'], 0, 100)); ?>
                            <?php echo strlen($echo['content_text']) > 100 ? '...' : ''; ?>
                        </p>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-gray-400">by <?php echo htmlspecialchars($echo['username']); ?></span>
                            <span class="text-gray-500"><?php echo timeAgo($echo['created_at']); ?></span>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
                <a href="manage_echoes.php" class="block text-center mt-4 text-purple-400 hover:text-purple-300 text-sm font-semibold">
                    View All Echoes <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
