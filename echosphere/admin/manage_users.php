<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$searchQuery = isset($_GET['search']) ? sanitizeInput($_GET['search']) : '';

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $userId = intval($_POST['user_id']);
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->close();
    header('Location: /admin/manage_users.php');
    exit();
}

if (!empty($searchQuery)) {
    $searchTerm = '%' . $searchQuery . '%';
    $stmt = $conn->prepare("SELECT * FROM users WHERE username LIKE ? OR email LIKE ? ORDER BY created_at DESC");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $users = $conn->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white">
    <div class="flex">
        <?php include 'sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl font-bold mb-8">Manage Users</h1>
                
                <div class="bg-gray-800 rounded-lg p-6">
                    <div class="mb-6">
                        <form method="GET" class="relative">
                            <input type="text" name="search" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Search users by username or email..." class="w-full bg-gray-700 border border-gray-600 rounded-lg pl-12 pr-4 py-3 focus:outline-none focus:border-purple-500 transition">
                            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </form>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-700">
                                    <th class="text-left py-3 px-4">ID</th>
                                    <th class="text-left py-3 px-4">Username</th>
                                    <th class="text-left py-3 px-4">Email</th>
                                    <th class="text-left py-3 px-4">Registered</th>
                                    <th class="text-right py-3 px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr class="border-b border-gray-700 hover:bg-gray-750">
                                        <td class="py-3 px-4"><?php echo $user['id']; ?></td>
                                        <td class="py-3 px-4 font-semibold"><?php echo htmlspecialchars($user['username']); ?></td>
                                        <td class="py-3 px-4 text-gray-400"><?php echo htmlspecialchars($user['email']); ?></td>
                                        <td class="py-3 px-4 text-gray-400"><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                                        <td class="py-3 px-4 text-right">
                                            <a href="/profile.php?id=<?php echo $user['id']; ?>" target="_blank" class="text-blue-500 hover:text-blue-400 mr-3">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                <button type="submit" name="delete_user" class="text-red-500 hover:text-red-400">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="/assets/js/custom.js"></script>
</body>
</html>
