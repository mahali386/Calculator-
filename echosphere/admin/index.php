<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$conn = getDBConnection();

$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$totalEchoes = $conn->query("SELECT COUNT(*) as count FROM echoes")->fetch_assoc()['count'];
$activeRooms = $conn->query("SELECT COUNT(*) as count FROM rooms WHERE is_active = 1")->fetch_assoc()['count'];
$reportedContent = $conn->query("SELECT COUNT(*) as count FROM reports")->fetch_assoc()['count'];

$recentUsers = $conn->query("SELECT id, username, email, created_at FROM users ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recentEchoes = $conn->query("SELECT e.id, e.content_text, e.created_at, u.username FROM echoes e JOIN users u ON e.user_id = u.id ORDER BY e.created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EchoSphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white">
    <div class="flex">
        <?php include 'sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <div class="flex items-center justify-between mb-8">
                    <h1 class="text-3xl font-bold">Dashboard</h1>
                    <a href="/admin/logout.php" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-gray-800 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-gray-400">Total Users</span>
                            <i class="fas fa-users text-purple-500 text-2xl"></i>
                        </div>
                        <div class="text-3xl font-bold"><?php echo $totalUsers; ?></div>
                    </div>
                    
                    <div class="bg-gray-800 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-gray-400">Total Echoes</span>
                            <i class="fas fa-wave-square text-blue-500 text-2xl"></i>
                        </div>
                        <div class="text-3xl font-bold"><?php echo $totalEchoes; ?></div>
                    </div>
                    
                    <div class="bg-gray-800 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-gray-400">Active Rooms</span>
                            <i class="fas fa-microphone text-green-500 text-2xl"></i>
                        </div>
                        <div class="text-3xl font-bold"><?php echo $activeRooms; ?></div>
                    </div>
                    
                    <div class="bg-gray-800 rounded-lg p-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-gray-400">Reported Content</span>
                            <i class="fas fa-flag text-red-500 text-2xl"></i>
                        </div>
                        <div class="text-3xl font-bold"><?php echo $reportedContent; ?></div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-gray-800 rounded-lg p-6">
                        <h2 class="text-xl font-bold mb-4">Recent Users</h2>
                        <div class="space-y-3">
                            <?php foreach ($recentUsers as $user): ?>
                                <div class="flex items-center justify-between py-2 border-b border-gray-700">
                                    <div>
                                        <div class="font-semibold"><?php echo htmlspecialchars($user['username']); ?></div>
                                        <div class="text-sm text-gray-400"><?php echo htmlspecialchars($user['email']); ?></div>
                                    </div>
                                    <div class="text-sm text-gray-400">
                                        <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    
                    <div class="bg-gray-800 rounded-lg p-6">
                        <h2 class="text-xl font-bold mb-4">Recent Echoes</h2>
                        <div class="space-y-3">
                            <?php foreach ($recentEchoes as $echo): ?>
                                <div class="py-2 border-b border-gray-700">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="font-semibold text-sm">@<?php echo htmlspecialchars($echo['username']); ?></span>
                                        <span class="text-xs text-gray-400"><?php echo date('M j', strtotime($echo['created_at'])); ?></span>
                                    </div>
                                    <p class="text-sm text-gray-400"><?php echo htmlspecialchars(substr($echo['content_text'], 0, 100)); ?><?php echo strlen($echo['content_text']) > 100 ? '...' : ''; ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="/assets/js/custom.js"></script>
</body>
</html>
