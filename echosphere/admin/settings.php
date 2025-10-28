<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    if (!empty($newPassword) && $newPassword === $confirmPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
        $adminId = getCurrentAdminId();
        
        $conn = getDBConnection();
        $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashedPassword, $adminId);
        $stmt->execute();
        $stmt->close();
        $conn->close();
        
        $success = 'Password updated successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white">
    <div class="flex">
        <?php include 'sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-3xl mx-auto">
                <h1 class="text-3xl font-bold mb-8">Settings</h1>
                
                <div class="bg-gray-800 rounded-lg p-6">
                    <h2 class="text-xl font-bold mb-6">Change Password</h2>
                    
                    <?php if ($success): ?>
                        <div class="bg-green-500 bg-opacity-20 border border-green-500 text-green-500 rounded-lg p-3 mb-4 text-sm">
                            <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-2">New Password</label>
                                <input type="password" name="new_password" required minlength="6" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-2">Confirm Password</label>
                                <input type="password" name="confirm_password" required minlength="6" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                            </div>
                            
                            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                                <i class="fas fa-save mr-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="/assets/js/custom.js"></script>
</body>
</html>
