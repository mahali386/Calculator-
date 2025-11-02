<?php
require_once __DIR__ . '/../common/db.php';
require_once __DIR__ . '/../include/functions.php';

if (!is_admin_logged_in()) {
    redirect('login.php');
}

$page_title = 'Manage Users';
$message = '';

// Handle user actions
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->close();
    $message = 'User deleted successfully!';
}

// Get all users
$query = "SELECT * FROM users ORDER BY created_at DESC";
$result = $conn->query($query);
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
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
                <a href="manage-apps.php" class="flex items-center space-x-3 px-4 py-3 hover:bg-dark-hover rounded-lg mb-2 transition">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Manage Apps</span>
                </a>
                <a href="manage-users.php" class="flex items-center space-x-3 px-4 py-3 bg-blue-600 rounded-lg mb-2">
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
            <h1 class="text-3xl font-bold mb-8">Manage Users</h1>
            
            <?php if ($message): ?>
                <div class="bg-green-500/10 border border-green-500 text-green-500 rounded-lg p-4 mb-6">
                    <i class="fas fa-check-circle mr-2"></i><?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="bg-dark-card rounded-lg border border-gray-700 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-dark-hover">
                            <tr>
                                <th class="text-left py-4 px-4">ID</th>
                                <th class="text-left py-4 px-4">Username</th>
                                <th class="text-left py-4 px-4">Email</th>
                                <th class="text-left py-4 px-4">Role</th>
                                <th class="text-left py-4 px-4">Joined</th>
                                <th class="text-right py-4 px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr class="border-t border-gray-700 hover:bg-dark-hover">
                                    <td class="py-4 px-4"><?php echo $user['id']; ?></td>
                                    <td class="py-4 px-4 font-semibold"><?php echo htmlspecialchars($user['username']); ?></td>
                                    <td class="py-4 px-4"><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td class="py-4 px-4">
                                        <span class="px-3 py-1 <?php echo $user['role'] === 'developer' ? 'bg-purple-500/20 text-purple-500' : 'bg-blue-500/20 text-blue-500'; ?> rounded-full text-sm">
                                            <?php echo ucfirst($user['role']); ?>
                                        </span>
                                    </td>
                                    <td class="py-4 px-4"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                    <td class="py-4 px-4 text-right">
                                        <a href="?delete=1&id=<?php echo $user['id']; ?>" onclick="return confirm('Delete this user?')" class="text-red-400 hover:text-red-300">
                                            <i class="fas fa-trash"></i>
                                        </a>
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
