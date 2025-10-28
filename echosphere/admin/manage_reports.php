<?php
require_once '../common/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireAdminLogin();

$error = '';
$success = '';

// Handle Delete Report
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_report'])) {
    $report_id = intval($_POST['report_id']);
    
    $stmt = $conn->prepare("DELETE FROM reports WHERE id = ?");
    $stmt->bind_param("i", $report_id);
    
    if ($stmt->execute()) {
        $success = 'Report dismissed successfully';
    } else {
        $error = 'Failed to dismiss report';
    }
}

// Handle Delete Echo from Report
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_echo_from_report'])) {
    $echo_id = intval($_POST['echo_id']);
    
    $stmt = $conn->prepare("DELETE FROM echoes WHERE id = ?");
    $stmt->bind_param("i", $echo_id);
    
    if ($stmt->execute()) {
        $success = 'Echo deleted successfully';
    } else {
        $error = 'Failed to delete echo';
    }
}

// Get reports
$query = "SELECT r.*, e.content_text, e.content_type, u1.username as reporter, u2.username as echo_creator
          FROM reports r
          INNER JOIN echoes e ON r.echo_id = e.id
          INNER JOIN users u1 ON r.reported_by_user_id = u1.id
          INNER JOIN users u2 ON e.user_id = u2.id
          ORDER BY r.created_at DESC
          LIMIT 50";
$reports = $conn->query($query);

$page_title = 'Manage Reports';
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
                <a href="manage_echoes.php" class="text-gray-400 hover:text-purple-400">
                    <i class="fas fa-broadcast-tower mr-2"></i>Echoes
                </a>
                <a href="manage_reports.php" class="text-purple-400 font-semibold">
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
            <h2 class="text-2xl font-bold text-white">Manage Reports</h2>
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
        
        <?php if ($reports->num_rows === 0): ?>
        <div class="admin-card rounded-xl p-12 text-center">
            <i class="fas fa-flag text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-400 mb-2">No Reports</h3>
            <p class="text-gray-500">All clear! No content has been reported.</p>
        </div>
        <?php else: ?>
        
        <!-- Reports List -->
        <div class="space-y-4">
            <?php while ($report = $reports->fetch_assoc()): ?>
            <div class="admin-card rounded-xl p-6">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="px-2 py-1 bg-red-900 text-red-200 rounded text-xs font-semibold">
                                <i class="fas fa-flag mr-1"></i>REPORTED
                            </span>
                            <span class="text-xs text-gray-500"><?php echo timeAgo($report['created_at']); ?></span>
                        </div>
                        <p class="text-sm text-gray-400 mb-1">
                            Reported by <span class="font-semibold text-white"><?php echo htmlspecialchars($report['reporter']); ?></span>
                        </p>
                        <p class="text-sm text-gray-400">
                            Echo by <span class="font-semibold text-white"><?php echo htmlspecialchars($report['echo_creator']); ?></span>
                        </p>
                    </div>
                </div>
                
                <?php if ($report['reason']): ?>
                <div class="mb-4 p-3 bg-gray-800 rounded-lg">
                    <p class="text-sm text-gray-300">
                        <span class="font-semibold text-white">Reason:</span> <?php echo htmlspecialchars($report['reason']); ?>
                    </p>
                </div>
                <?php endif; ?>
                
                <div class="mb-4 p-4 bg-gray-800 rounded-lg border border-gray-700">
                    <p class="text-xs text-gray-500 mb-2">Reported Content:</p>
                    <p class="text-gray-200"><?php echo htmlspecialchars($report['content_text']); ?></p>
                </div>
                
                <div class="flex space-x-3">
                    <form method="POST" class="inline">
                        <input type="hidden" name="report_id" value="<?php echo $report['id']; ?>">
                        <button type="submit" 
                                name="delete_report"
                                class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                            <i class="fas fa-check mr-2"></i>Dismiss Report
                        </button>
                    </form>
                    
                    <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this echo?')">
                        <input type="hidden" name="echo_id" value="<?php echo $report['echo_id']; ?>">
                        <button type="submit" 
                                name="delete_echo_from_report"
                                class="bg-red-900 hover:bg-red-800 text-red-200 px-4 py-2 rounded-lg text-sm font-semibold transition">
                            <i class="fas fa-trash mr-2"></i>Delete Echo
                        </button>
                    </form>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
