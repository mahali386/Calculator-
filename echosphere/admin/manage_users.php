<?php
require_once '../common/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireAdminLogin();

$error = '';
$success = '';

// Handle Delete User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $user_id = intval($_POST['user_id']);
    
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        $success = 'User deleted successfully';
    } else {
        $error = 'Failed to delete user';
    }
}

// Handle Search
$search_query = '';
$where_clause = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = sanitize($_GET['search']);
    $where_clause = "WHERE username LIKE '%$search_query%' OR email LIKE '%$search_query%'";
}

// Get users
$query = "SELECT id, username, email, created_at FROM users $where_clause ORDER BY created_at DESC LIMIT 50";
$users = $conn->query($query);

$page_title = 'Manage Users';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - EchoSphere Admin</title>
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
                <a href="index.php" class="text-gray-400 hover:text-purple-400">
                    <i class="fas fa-home mr-2"></i>Dashboard
                </a>
                <a href="manage_users.php" class="text-purple-400 font-semibold">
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
        <div class="mb-6 flex items-center justify-between">
            <h2 class="text-2xl font-bold text-white">Manage Users</h2>
        </div>
        
        <?php if ($error): ?>
        <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded-lg mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded-lg mb-4">
            <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
        </div>
        <?php endif; ?>
        
        <!-- Search Bar -->
        <div class="mb-6">
            <form method="GET" action="">
                <div class="relative">
                    <input type="text" 
                           name="search" 
                           value="<?php echo htmlspecialchars($search_query); ?>"
                           class="w-full px-4 py-3 pl-12 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200"
                           placeholder="Search users by username or email...">
                    <i class="fas fa-search absolute left-4 top-4 text-gray-400"></i>
                </div>
            </form>
        </div>
        
        <!-- Users Table -->
        <div class="admin-card rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Username</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Joined</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <?php if ($users->num_rows === 0): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-400">
                                <i class="fas fa-users text-4xl mb-2"></i>
                                <p>No users found</p>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php while ($user = $users->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-800">
                            <td class="px-6 py-4 text-sm text-gray-300"><?php echo $user['id']; ?></td>
                            <td class="px-6 py-4 text-sm font-semibold text-white"><?php echo htmlspecialchars($user['username']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-300"><?php echo htmlspecialchars($user['email']); ?></td>
                            <td class="px-6 py-4 text-sm text-gray-400"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex space-x-2">
                                    <a href="../profile.php?user=<?php echo $user['id']; ?>" 
                                       target="_blank"
                                       class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                        <button type="submit" name="delete_user" class="text-red-400 hover:text-red-300">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
