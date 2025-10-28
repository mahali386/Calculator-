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
    header('Location: /admin/manage_reports.php');
    exit();
}

$reports = $conn->query("
    SELECT r.*, e.content_text, u1.username as reporter, u2.username as echo_creator
    FROM reports r
    JOIN echoes e ON r.echo_id = e.id
    JOIN users u1 ON r.reported_by_user_id = u1.id
    JOIN users u2 ON e.user_id = u2.id
    ORDER BY r.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Reports - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white">
    <div class="flex">
        <?php include 'sidebar.php'; ?>
        
        <div class="flex-1 p-8">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl font-bold mb-8">Manage Reports</h1>
                
                <div class="bg-gray-800 rounded-lg p-6">
                    <?php if (empty($reports)): ?>
                        <div class="text-center py-12">
                            <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                            <h3 class="text-xl font-semibold mb-2">No Reports</h3>
                            <p class="text-gray-400">All clear! No reported content at the moment.</p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($reports as $report): ?>
                                <div class="bg-gray-700 rounded-lg p-4">
                                    <div class="flex items-start justify-between mb-3">
                                        <div>
                                            <span class="text-sm text-gray-400">Reported by</span>
                                            <span class="font-semibold ml-2">@<?php echo htmlspecialchars($report['reporter']); ?></span>
                                        </div>
                                        <span class="text-xs text-gray-400"><?php echo date('M j, Y', strtotime($report['created_at'])); ?></span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="text-sm text-gray-400">Echo by</span>
                                        <span class="font-semibold ml-2">@<?php echo htmlspecialchars($report['echo_creator']); ?></span>
                                    </div>
                                    
                                    <div class="bg-gray-800 rounded p-3 mb-3">
                                        <p class="text-sm"><?php echo htmlspecialchars($report['content_text']); ?></p>
                                    </div>
                                    
                                    <?php if ($report['reason']): ?>
                                        <div class="mb-3">
                                            <span class="text-sm text-gray-400">Reason:</span>
                                            <p class="text-sm mt-1"><?php echo htmlspecialchars($report['reason']); ?></p>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="flex space-x-3">
                                        <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this echo?');">
                                            <input type="hidden" name="echo_id" value="<?php echo $report['echo_id']; ?>">
                                            <button type="submit" name="delete_echo" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-2 px-4 rounded-lg transition text-sm">
                                                <i class="fas fa-trash mr-2"></i>Delete Echo
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <script src="/assets/js/custom.js"></script>
</body>
</html>
