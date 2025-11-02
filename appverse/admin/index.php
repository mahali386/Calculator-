<?php
require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../include/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$page_title = 'Admin Dashboard';

// Get statistics
$stats = [];

// Total users
$result = $conn->query("SELECT COUNT(*) as count FROM users");
$stats['total_users'] = $result->fetch_assoc()['count'];

// Total developers
$result = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'developer'");
$stats['total_developers'] = $result->fetch_assoc()['count'];

// Total apps
$result = $conn->query("SELECT COUNT(*) as count FROM apps");
$stats['total_apps'] = $result->fetch_assoc()['count'];

// Total downloads
$result = $conn->query("SELECT COUNT(*) as count FROM downloads");
$stats['total_downloads'] = $result->fetch_assoc()['count'];

// Pending apps
$result = $conn->query("SELECT COUNT(*) as count FROM apps WHERE status = 'pending'");
$stats['pending_apps'] = $result->fetch_assoc()['count'];

// Get pending apps for approval
$pending_apps_query = "SELECT a.*, u.username as developer_name, c.name as category_name 
                       FROM apps a 
                       JOIN users u ON a.developer_id = u.id 
                       JOIN categories c ON a.category_id = c.id 
                       WHERE a.status = 'pending' 
                       ORDER BY a.created_at DESC 
                       LIMIT 10";
$pending_apps_result = $conn->query($pending_apps_query);
$pending_apps = [];
while ($row = $pending_apps_result->fetch_assoc()) {
    $pending_apps[] = $row;
}

// Get recent users
$recent_users_query = "SELECT * FROM users ORDER BY created_at DESC LIMIT 5";
$recent_users_result = $conn->query($recent_users_query);
$recent_users = [];
while ($row = $recent_users_result->fetch_assoc()) {
    $recent_users[] = $row;
}

// Get recent apps
$recent_apps_query = "SELECT a.*, u.username as developer_name 
                      FROM apps a 
                      JOIN users u ON a.developer_id = u.id 
                      ORDER BY a.created_at DESC 
                      LIMIT 5";
$recent_apps_result = $conn->query($recent_apps_query);
$recent_apps = [];
while ($row = $recent_apps_result->fetch_assoc()) {
    $recent_apps[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $page_title; ?> - AppVerse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0f172a',
                            card: '#1e293b',
                            hover: '#334155',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark-bg text-gray-100">
    <!-- Admin Navigation -->
    <nav class="bg-dark-card shadow-lg border-b border-gray-700">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-shield-alt text-2xl text-red-500"></i>
                    <span class="text-xl font-bold">Admin Panel</span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-gray-400">Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
                    <a href="logout.php" class="text-red-400 hover:text-red-300 transition">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Admin Sidebar & Content -->
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-dark-card min-h-screen border-r border-gray-700 hidden md:block">
            <nav class="p-4">
                <a href="index.php" class="flex items-center space-x-3 px-4 py-3 bg-blue-600 rounded-lg mb-2">
                    <i class="fas fa-dashboard"></i>
                    <span>Dashboard</span>
                </a>
                <a href="manage-apps.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-dark-hover rounded-lg mb-2 transition">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Manage Apps</span>
                </a>
                <a href="manage-users.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-dark-hover rounded-lg mb-2 transition">
                    <i class="fas fa-users"></i>
                    <span>Manage Users</span>
                </a>
                <a href="manage-categories.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-dark-hover rounded-lg mb-2 transition">
                    <i class="fas fa-th-large"></i>
                    <span>Categories</span>
                </a>
                <a href="analytics.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-dark-hover rounded-lg mb-2 transition">
                    <i class="fas fa-chart-line"></i>
                    <span>Analytics</span>
                </a>
                <a href="/appverse/index.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-dark-hover rounded-lg mb-2 transition text-gray-400">
                    <i class="fas fa-globe"></i>
                    <span>View Site</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="flex-1 p-8">
            <h1 class="text-3xl font-bold mb-8">Dashboard</h1>
            
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-users text-3xl text-blue-500"></i>
                        <span class="text-3xl font-bold"><?php echo $stats['total_users']; ?></span>
                    </div>
                    <p class="text-gray-400">Total Users</p>
                </div>
                
                <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-code text-3xl text-purple-500"></i>
                        <span class="text-3xl font-bold"><?php echo $stats['total_developers']; ?></span>
                    </div>
                    <p class="text-gray-400">Developers</p>
                </div>
                
                <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-mobile-alt text-3xl text-green-500"></i>
                        <span class="text-3xl font-bold"><?php echo $stats['total_apps']; ?></span>
                    </div>
                    <p class="text-gray-400">Total Apps</p>
                </div>
                
                <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-download text-3xl text-yellow-500"></i>
                        <span class="text-3xl font-bold"><?php echo format_number($stats['total_downloads']); ?></span>
                    </div>
                    <p class="text-gray-400">Downloads</p>
                </div>
                
                <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
                    <div class="flex items-center justify-between mb-2">
                        <i class="fas fa-clock text-3xl text-orange-500"></i>
                        <span class="text-3xl font-bold"><?php echo $stats['pending_apps']; ?></span>
                    </div>
                    <p class="text-gray-400">Pending Apps</p>
                </div>
            </div>
            
            <!-- Pending Approvals -->
            <?php if (!empty($pending_apps)): ?>
            <div class="bg-dark-card rounded-lg p-6 border border-gray-700 mb-8">
                <h2 class="text-xl font-bold mb-4">
                    <i class="fas fa-clock text-orange-500 mr-2"></i>Pending Approvals
                </h2>
                
                <div class="space-y-4">
                    <?php foreach ($pending_apps as $app): ?>
                        <div class="flex items-center justify-between p-4 bg-dark-bg rounded-lg border border-gray-700">
                            <div class="flex items-center gap-4">
                                <?php if ($app['icon_url']): ?>
                                    <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($app['icon_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($app['name']); ?>" 
                                         class="w-12 h-12 rounded-lg object-cover">
                                <?php else: ?>
                                    <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                        <i class="fas fa-mobile-alt text-xl text-white"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div>
                                    <h3 class="font-semibold"><?php echo htmlspecialchars($app['name']); ?></h3>
                                    <p class="text-sm text-gray-400">by <?php echo htmlspecialchars($app['developer_name']); ?> • <?php echo htmlspecialchars($app['category_name']); ?></p>
                                </div>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="manage-apps.php?approve=<?php echo $app['id']; ?>" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded-lg transition">
                                    <i class="fas fa-check mr-1"></i>Approve
                                </a>
                                <a href="manage-apps.php?reject=<?php echo $app['id']; ?>" class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition">
                                    <i class="fas fa-times mr-1"></i>Reject
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Users -->
                <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
                    <h2 class="text-xl font-bold mb-4">
                        <i class="fas fa-user-plus text-blue-500 mr-2"></i>Recent Users
                    </h2>
                    
                    <div class="space-y-3">
                        <?php foreach ($recent_users as $user): ?>
                            <div class="flex items-center justify-between p-3 bg-dark-bg rounded-lg">
                                <div>
                                    <p class="font-semibold"><?php echo htmlspecialchars($user['username']); ?></p>
                                    <p class="text-sm text-gray-400"><?php echo htmlspecialchars($user['email']); ?></p>
                                </div>
                                <span class="px-3 py-1 bg-blue-600 rounded-full text-sm"><?php echo ucfirst($user['role']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Recent Apps -->
                <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
                    <h2 class="text-xl font-bold mb-4">
                        <i class="fas fa-mobile-alt text-green-500 mr-2"></i>Recent Apps
                    </h2>
                    
                    <div class="space-y-3">
                        <?php foreach ($recent_apps as $app): ?>
                            <div class="flex items-center justify-between p-3 bg-dark-bg rounded-lg">
                                <div>
                                    <p class="font-semibold"><?php echo htmlspecialchars($app['name']); ?></p>
                                    <p class="text-sm text-gray-400">by <?php echo htmlspecialchars($app['developer_name']); ?></p>
                                </div>
                                <?php if ($app['status'] === 'published'): ?>
                                    <span class="px-3 py-1 bg-green-500/20 text-green-500 rounded-full text-sm">Published</span>
                                <?php elseif ($app['status'] === 'pending'): ?>
                                    <span class="px-3 py-1 bg-yellow-500/20 text-yellow-500 rounded-full text-sm">Pending</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 bg-red-500/20 text-red-500 rounded-full text-sm">Rejected</span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script src="/appverse/assets/js/main.js"></script>
</body>
</html>
