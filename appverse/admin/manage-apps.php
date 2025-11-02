<?php
require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../include/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$page_title = 'Manage Apps';
$message = '';

// Handle app actions
if (isset($_GET['approve']) && isset($_GET['id'])) {
    $app_id = intval($_GET['id']);
    $stmt = $conn->prepare("UPDATE apps SET status = 'published' WHERE id = ?");
    $stmt->bind_param("i", $app_id);
    $stmt->execute();
    $stmt->close();
    $message = 'App approved successfully!';
}

if (isset($_GET['reject']) && isset($_GET['id'])) {
    $app_id = intval($_GET['id']);
    $stmt = $conn->prepare("UPDATE apps SET status = 'rejected' WHERE id = ?");
    $stmt->bind_param("i", $app_id);
    $stmt->execute();
    $stmt->close();
    $message = 'App rejected!';
}

if (isset($_GET['feature']) && isset($_GET['id'])) {
    $app_id = intval($_GET['id']);
    // Check if already featured
    $stmt = $conn->prepare("SELECT id FROM featured_apps WHERE app_id = ? AND (end_date IS NULL OR end_date >= NOW())");
    $stmt->bind_param("i", $app_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO featured_apps (app_id, start_date) VALUES (?, NOW())");
        $stmt->bind_param("i", $app_id);
        $stmt->execute();
        $message = 'App featured successfully!';
    } else {
        $message = 'App is already featured!';
    }
    $stmt->close();
}

if (isset($_GET['delete']) && isset($_GET['id'])) {
    $app_id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM apps WHERE id = ?");
    $stmt->bind_param("i", $app_id);
    $stmt->execute();
    $stmt->close();
    $message = 'App deleted successfully!';
}

// Get filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Get all apps
$query = "SELECT a.*, u.username as developer_name, c.name as category_name 
          FROM apps a 
          JOIN users u ON a.developer_id = u.id 
          JOIN categories c ON a.category_id = c.id";

if ($filter !== 'all') {
    $query .= " WHERE a.status = '" . $conn->real_escape_string($filter) . "'";
}

$query .= " ORDER BY a.created_at DESC";
$result = $conn->query($query);
$apps = [];
while ($row = $result->fetch_assoc()) {
    $apps[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - AppVerse Admin</title>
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
    <nav class="bg-dark-card shadow-lg border-b border-gray-700">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-shield-alt text-2xl text-red-500"></i>
                    <span class="text-xl font-bold">Admin Panel</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="index.php" class="hover:text-blue-400">Dashboard</a>
                    <a href="logout.php" class="text-red-400 hover:text-red-300">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="flex">
        <aside class="w-64 bg-dark-card min-h-screen border-r border-gray-700 hidden md:block">
            <nav class="p-4">
                <a href="index.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-dark-hover rounded-lg mb-2 transition">
                    <i class="fas fa-dashboard"></i>
                    <span>Dashboard</span>
                </a>
                <a href="manage-apps.php" class="flex items-center space-x-3 px-4 py-3 bg-blue-600 rounded-lg mb-2">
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
            </nav>
        </aside>
        
        <main class="flex-1 p-8">
            <h1 class="text-3xl font-bold mb-8">Manage Apps</h1>
            
            <?php if ($message): ?>
                <div class="bg-green-500/10 border border-green-500 text-green-500 rounded-lg p-4 mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <!-- Filters -->
            <div class="flex gap-2 mb-6">
                <a href="manage-apps.php?filter=all" class="px-4 py-2 rounded-lg <?php echo $filter === 'all' ? 'bg-blue-600' : 'bg-dark-card hover:bg-dark-hover'; ?> transition">
                    All Apps
                </a>
                <a href="manage-apps.php?filter=published" class="px-4 py-2 rounded-lg <?php echo $filter === 'published' ? 'bg-blue-600' : 'bg-dark-card hover:bg-dark-hover'; ?> transition">
                    Published
                </a>
                <a href="manage-apps.php?filter=pending" class="px-4 py-2 rounded-lg <?php echo $filter === 'pending' ? 'bg-blue-600' : 'bg-dark-card hover:bg-dark-hover'; ?> transition">
                    Pending
                </a>
                <a href="manage-apps.php?filter=rejected" class="px-4 py-2 rounded-lg <?php echo $filter === 'rejected' ? 'bg-blue-600' : 'bg-dark-card hover:bg-dark-hover'; ?> transition">
                    Rejected
                </a>
            </div>
            
            <!-- Apps Table -->
            <div class="bg-dark-card rounded-lg border border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-dark-hover">
                            <tr>
                                <th class="text-left py-4 px-4">App</th>
                                <th class="text-left py-4 px-4">Developer</th>
                                <th class="text-left py-4 px-4">Category</th>
                                <th class="text-left py-4 px-4">Status</th>
                                <th class="text-left py-4 px-4">Downloads</th>
                                <th class="text-right py-4 px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($apps as $app): ?>
                                <?php $download_count = get_download_count($app['id'], $conn); ?>
                                <tr class="border-t border-gray-700 hover:bg-dark-hover">
                                    <td class="py-4 px-4">
                                        <div class="flex items-center gap-3">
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
                                                <p class="font-semibold"><?php echo htmlspecialchars($app['name']); ?></p>
                                                <p class="text-sm text-gray-400"><?php echo htmlspecialchars($app['version']); ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4"><?php echo htmlspecialchars($app['developer_name']); ?></td>
                                    <td class="py-4 px-4"><?php echo htmlspecialchars($app['category_name']); ?></td>
                                    <td class="py-4 px-4">
                                        <?php if ($app['status'] === 'published'): ?>
                                            <span class="px-3 py-1 bg-green-500/20 text-green-500 rounded-full text-sm">Published</span>
                                        <?php elseif ($app['status'] === 'pending'): ?>
                                            <span class="px-3 py-1 bg-yellow-500/20 text-yellow-500 rounded-full text-sm">Pending</span>
                                        <?php else: ?>
                                            <span class="px-3 py-1 bg-red-500/20 text-red-500 rounded-full text-sm">Rejected</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 px-4"><?php echo format_number($download_count); ?></td>
                                    <td class="py-4 px-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <?php if ($app['status'] === 'pending'): ?>
                                                <a href="?approve=1&id=<?php echo $app['id']; ?>" class="text-green-400 hover:text-green-300" title="Approve">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <a href="?reject=1&id=<?php echo $app['id']; ?>" class="text-red-400 hover:text-red-300" title="Reject">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if ($app['status'] === 'published'): ?>
                                                <a href="?feature=1&id=<?php echo $app['id']; ?>" class="text-yellow-400 hover:text-yellow-300" title="Feature">
                                                    <i class="fas fa-star"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="/appverse/app.php?id=<?php echo $app['id']; ?>" target="_blank" class="text-blue-400 hover:text-blue-300" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="?delete=1&id=<?php echo $app['id']; ?>" onclick="return confirm('Delete this app?')" class="text-red-400 hover:text-red-300" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <script src="/appverse/assets/js/main.js"></script>
</body>
</html>
