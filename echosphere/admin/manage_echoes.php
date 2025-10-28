<?php
require_once '../common/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireAdminLogin();

$error = '';
$success = '';

// Handle Delete Echo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_echo'])) {
    $echo_id = intval($_POST['echo_id']);
    
    $stmt = $conn->prepare("DELETE FROM echoes WHERE id = ?");
    $stmt->bind_param("i", $echo_id);
    
    if ($stmt->execute()) {
        $success = 'Echo deleted successfully';
    } else {
        $error = 'Failed to delete echo';
    }
}

// Get echoes
$query = "SELECT e.*, u.username,
          (SELECT COUNT(*) FROM reports WHERE echo_id = e.id) as report_count
          FROM echoes e
          INNER JOIN users u ON e.user_id = u.id
          ORDER BY e.created_at DESC
          LIMIT 50";
$echoes = $conn->query($query);

$page_title = 'Manage Echoes';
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
                <a href="manage_users.php" class="text-gray-400 hover:text-purple-400">
                    <i class="fas fa-users mr-2"></i>Users
                </a>
                <a href="manage_echoes.php" class="text-purple-400 font-semibold">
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
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">Manage Echoes</h2>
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
        
        <!-- Echoes Table -->
        <div class="admin-card rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Content</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Creator</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Reports</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-300 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <?php if ($echoes->num_rows === 0): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-400">
                                <i class="fas fa-broadcast-tower text-4xl mb-2"></i>
                                <p>No echoes found</p>
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php while ($echo = $echoes->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-800">
                            <td class="px-6 py-4 text-sm text-gray-300"><?php echo $echo['id']; ?></td>
                            <td class="px-6 py-4 text-sm text-gray-300 max-w-xs truncate">
                                <?php echo htmlspecialchars(substr($echo['content_text'], 0, 50)); ?>
                                <?php echo strlen($echo['content_text']) > 50 ? '...' : ''; ?>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-white"><?php echo htmlspecialchars($echo['username']); ?></td>
                            <td class="px-6 py-4 text-sm">
                                <span class="px-2 py-1 bg-gray-700 text-gray-300 rounded text-xs">
                                    <?php echo $echo['content_type']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <?php if ($echo['report_count'] > 0): ?>
                                <span class="px-2 py-1 bg-red-900 text-red-200 rounded text-xs font-semibold">
                                    <?php echo $echo['report_count']; ?> reports
                                </span>
                                <?php else: ?>
                                <span class="text-gray-500">0</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-400"><?php echo timeAgo($echo['created_at']); ?></td>
                            <td class="px-6 py-4 text-sm">
                                <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this echo?')">
                                    <input type="hidden" name="echo_id" value="<?php echo $echo['id']; ?>">
                                    <button type="submit" name="delete_echo" class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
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
