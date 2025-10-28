<?php
require_once '../common/config.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

requireAdminLogin();

$error = '';
$success = '';

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $admin_id = getCurrentAdminId();
    $stmt = $conn->prepare("SELECT password FROM admin WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif (!verifyPassword($current_password, $admin['password'])) {
        $error = 'Current password is incorrect';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } elseif (strlen($new_password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } else {
        $hashed_password = hashPassword($new_password);
        $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $admin_id);
        
        if ($stmt->execute()) {
            $success = 'Password changed successfully!';
        } else {
            $error = 'Failed to change password';
        }
    }
}

$page_title = 'Settings';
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
                <a href="manage_reports.php" class="text-gray-400 hover:text-purple-400">
                    <i class="fas fa-flag mr-2"></i>Reports
                </a>
                <a href="settings.php" class="text-purple-400 font-semibold">
                    <i class="fas fa-cog mr-2"></i>Settings
                </a>
            </div>
        </div>
    </nav>
    
    <div class="max-w-4xl mx-auto px-4 py-6">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-white">Admin Settings</h2>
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
        
        <!-- Change Password -->
        <div class="admin-card rounded-xl p-6 mb-6">
            <h3 class="text-lg font-semibold text-white mb-4">
                <i class="fas fa-lock mr-2"></i>Change Password
            </h3>
            
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-300 text-sm font-semibold mb-2">
                        Current Password
                    </label>
                    <input type="password" 
                           name="current_password" 
                           class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-300 text-sm font-semibold mb-2">
                        New Password
                    </label>
                    <input type="password" 
                           name="new_password" 
                           class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-300 text-sm font-semibold mb-2">
                        Confirm New Password
                    </label>
                    <input type="password" 
                           name="confirm_password" 
                           class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200">
                </div>
                
                <button type="submit" 
                        name="change_password"
                        class="bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold py-3 px-6 rounded-lg hover:opacity-90 transition">
                    <i class="fas fa-key mr-2"></i>Change Password
                </button>
            </form>
        </div>
        
        <!-- System Information -->
        <div class="admin-card rounded-xl p-6 mb-6">
            <h3 class="text-lg font-semibold text-white mb-4">
                <i class="fas fa-info-circle mr-2"></i>System Information
            </h3>
            
            <div class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-700">
                    <span class="text-gray-400">Application Name</span>
                    <span class="text-white font-semibold">EchoSphere</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-700">
                    <span class="text-gray-400">Version</span>
                    <span class="text-white font-semibold">1.0.0</span>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-700">
                    <span class="text-gray-400">PHP Version</span>
                    <span class="text-white font-semibold"><?php echo phpversion(); ?></span>
                </div>
                <div class="flex justify-between py-2">
                    <span class="text-gray-400">Database</span>
                    <span class="text-white font-semibold">MySQL</span>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="admin-card rounded-xl p-6">
            <h3 class="text-lg font-semibold text-white mb-4">
                <i class="fas fa-bolt mr-2"></i>Quick Actions
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="../index.php" 
                   target="_blank"
                   class="block p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition text-center">
                    <i class="fas fa-external-link-alt text-2xl text-purple-400 mb-2"></i>
                    <p class="text-white font-semibold">View User Site</p>
                </a>
                
                <a href="logout.php" 
                   class="block p-4 bg-gray-800 hover:bg-gray-700 rounded-lg transition text-center">
                    <i class="fas fa-sign-out-alt text-2xl text-red-400 mb-2"></i>
                    <p class="text-white font-semibold">Logout</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
