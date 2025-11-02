<?php
require_once __DIR__ . '/common/db.php';
require_once __DIR__ . '/include/functions.php';

if (!is_logged_in() || !is_developer()) {
    redirect('index.php');
}

$page_title = 'Developer Dashboard';
$developer_id = $_SESSION['user_id'];

// Get developer's apps
$stmt = $conn->prepare("SELECT * FROM apps WHERE developer_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $developer_id);
$stmt->execute();
$result = $stmt->get_result();
$apps = [];
while ($row = $result->fetch_assoc()) {
    $apps[] = $row;
}
$stmt->close();

// Calculate total stats
$total_downloads = 0;
$total_views = 0;
$total_rating = 0;
$rating_count = 0;

foreach ($apps as $app) {
    $total_downloads += get_download_count($app['id'], $conn);
    
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM app_views WHERE app_id = ?");
    $stmt->bind_param("i", $app['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $views = $result->fetch_assoc();
    $total_views += $views['count'];
    $stmt->close();
    
    $rating_data = get_app_rating($app['id'], $conn);
    if ($rating_data['total_reviews'] > 0) {
        $total_rating += $rating_data['rating'] * $rating_data['total_reviews'];
        $rating_count += $rating_data['total_reviews'];
    }
}

$average_rating = $rating_count > 0 ? round($total_rating / $rating_count, 1) : 0;

// Handle app deletion
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $app_id = intval($_GET['id']);
    
    // Verify ownership
    $stmt = $conn->prepare("SELECT id FROM apps WHERE id = ? AND developer_id = ?");
    $stmt->bind_param("ii", $app_id, $developer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("DELETE FROM apps WHERE id = ?");
        $stmt->bind_param("i", $app_id);
        $stmt->execute();
        $stmt->close();
        redirect('dashboard.php?deleted=1');
    }
    $stmt->close();
}

include __DIR__ . '/common/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-3xl font-bold">
            <i class="fas fa-dashboard text-blue-500 mr-3"></i>Developer Dashboard
        </h1>
        <a href="upload-app.php" class="bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold transition">
            <i class="fas fa-plus mr-2"></i>Upload New App
        </a>
    </div>
    
    <?php if (isset($_GET['deleted'])): ?>
        <div class="bg-green-500/10 border border-green-500 text-green-500 rounded-lg p-4 mb-6">
            <i class="fas fa-check-circle mr-2"></i>App deleted successfully!
        </div>
    <?php endif; ?>
    
    <!-- Analytics Overview -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-mobile-alt text-3xl text-blue-500"></i>
                <span class="text-3xl font-bold"><?php echo count($apps); ?></span>
            </div>
            <p class="text-gray-400">Total Apps</p>
        </div>
        
        <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-download text-3xl text-green-500"></i>
                <span class="text-3xl font-bold"><?php echo format_number($total_downloads); ?></span>
            </div>
            <p class="text-gray-400">Total Downloads</p>
        </div>
        
        <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-eye text-3xl text-purple-500"></i>
                <span class="text-3xl font-bold"><?php echo format_number($total_views); ?></span>
            </div>
            <p class="text-gray-400">Total Views</p>
        </div>
        
        <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
            <div class="flex items-center justify-between mb-2">
                <i class="fas fa-star text-3xl text-yellow-500"></i>
                <span class="text-3xl font-bold"><?php echo $average_rating; ?></span>
            </div>
            <p class="text-gray-400">Average Rating</p>
        </div>
    </div>
    
    <!-- My Apps List -->
    <div class="bg-dark-card rounded-lg p-6 border border-gray-700">
        <h2 class="text-xl font-bold mb-6">
            <i class="fas fa-list mr-2"></i>My Apps
        </h2>
        
        <?php if (!empty($apps)): ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-700">
                            <th class="text-left py-3 px-4">App</th>
                            <th class="text-left py-3 px-4 hidden md:table-cell">Status</th>
                            <th class="text-left py-3 px-4 hidden lg:table-cell">Downloads</th>
                            <th class="text-left py-3 px-4 hidden lg:table-cell">Rating</th>
                            <th class="text-right py-3 px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($apps as $app): ?>
                            <?php 
                            $rating_data = get_app_rating($app['id'], $conn);
                            $download_count = get_download_count($app['id'], $conn);
                            ?>
                            <tr class="border-b border-gray-700 hover:bg-dark-hover">
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <?php if ($app['icon_url']): ?>
                                            <img src="/appverse/assets/uploads/app_icons/<?php echo htmlspecialchars($app['icon_url']); ?>" 
                                                 alt="<?php echo htmlspecialchars($app['name']); ?>" 
                                                 class="w-12 h-12 rounded-lg object-cover">
                                        <?php else: ?>
                                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                                                <i class="fas fa-mobile-alt text-xl text-white"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <p class="font-semibold"><?php echo htmlspecialchars($app['name']); ?></p>
                                            <p class="text-sm text-gray-400"><?php echo htmlspecialchars($app['version']); ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4 hidden md:table-cell">
                                    <?php if ($app['status'] === 'published'): ?>
                                        <span class="px-3 py-1 bg-green-500/20 text-green-500 rounded-full text-sm">Published</span>
                                    <?php elseif ($app['status'] === 'pending'): ?>
                                        <span class="px-3 py-1 bg-yellow-500/20 text-yellow-500 rounded-full text-sm">Pending</span>
                                    <?php else: ?>
                                        <span class="px-3 py-1 bg-red-500/20 text-red-500 rounded-full text-sm">Rejected</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-4 hidden lg:table-cell">
                                    <i class="fas fa-download text-gray-400 mr-2"></i><?php echo format_number($download_count); ?>
                                </td>
                                <td class="py-4 px-4 hidden lg:table-cell">
                                    <i class="fas fa-star text-yellow-500 mr-2"></i><?php echo $rating_data['rating']; ?> (<?php echo $rating_data['total_reviews']; ?>)
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="app.php?id=<?php echo $app['id']; ?>" class="text-blue-400 hover:text-blue-300" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="edit-app.php?id=<?php echo $app['id']; ?>" class="text-green-400 hover:text-green-300" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="dashboard.php?delete=1&id=<?php echo $app['id']; ?>" 
                                           onclick="return confirm('Are you sure you want to delete this app?')" 
                                           class="text-red-400 hover:text-red-300" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <i class="fas fa-inbox text-6xl text-gray-600 mb-4"></i>
                <p class="text-gray-400 text-lg mb-4">You haven't uploaded any apps yet.</p>
                <a href="upload-app.php" class="inline-block bg-blue-600 hover:bg-blue-700 px-6 py-3 rounded-lg font-semibold transition">
                    <i class="fas fa-plus mr-2"></i>Upload Your First App
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/common/footer.php'; ?>
