<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdminLogin();

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_echo'])) {
    $echoId = intval($_POST['echo_id']);
    $stmt = $conn->prepare("DELETE FROM echoes WHERE id = ?");
    $stmt->bind_param("i", $echoId);
    $stmt->execute();
    $stmt->close();
    header('Location: /admin/manage_echoes.php');
    exit();
}

$echoes = $conn->query("
    SELECT e.*, u.username 
    FROM echoes e 
    JOIN users u ON e.user_id = u.id 
    ORDER BY e.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Echoes - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white">
    <div class="flex">
        <?php include 'sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl font-bold mb-8">Manage Echoes</h1>
                
                <div class="bg-gray-800 rounded-lg p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-gray-700">
                                    <th class="text-left py-3 px-4">ID</th>
                                    <th class="text-left py-3 px-4">User</th>
                                    <th class="text-left py-3 px-4">Content</th>
                                    <th class="text-left py-3 px-4">Type</th>
                                    <th class="text-left py-3 px-4">Posted</th>
                                    <th class="text-right py-3 px-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($echoes as $echo): ?>
                                    <tr class="border-b border-gray-700 hover:bg-gray-750">
                                        <td class="py-3 px-4"><?php echo $echo['id']; ?></td>
                                        <td class="py-3 px-4 font-semibold">@<?php echo htmlspecialchars($echo['username']); ?></td>
                                        <td class="py-3 px-4 text-gray-400 max-w-xs truncate">
                                            <?php echo htmlspecialchars(substr($echo['content_text'], 0, 50)); ?>
                                            <?php echo strlen($echo['content_text']) > 50 ? '...' : ''; ?>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="bg-gray-700 px-2 py-1 rounded text-xs">
                                                <?php echo $echo['content_type']; ?>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-gray-400"><?php echo date('M j, Y', strtotime($echo['created_at'])); ?></td>
                                        <td class="py-3 px-4 text-right">
                                            <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this echo?');">
                                                <input type="hidden" name="echo_id" value="<?php echo $echo['id']; ?>">
                                                <button type="submit" name="delete_echo" class="text-red-500 hover:text-red-400">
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
