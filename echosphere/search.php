<?php
$pageTitle = 'Search';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$searchQuery = isset($_GET['q']) ? sanitizeInput($_GET['q']) : '';
$users = [];
$echoes = [];

if (!empty($searchQuery)) {
    $users = searchUsers($searchQuery);
    $echoes = searchEchoes($searchQuery);
}

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="mb-6">
        <form method="GET" class="relative">
            <input type="text" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Search users and echoes..." class="w-full bg-gray-800 border border-gray-700 rounded-lg pl-12 pr-4 py-3 focus:outline-none focus:border-purple-500 transition">
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
        </form>
    </div>
    
    <?php if (empty($searchQuery)): ?>
        <div class="bg-gray-800 rounded-lg p-8 text-center">
            <i class="fas fa-search text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">Search EchoSphere</h3>
            <p class="text-gray-400">Find users, echoes, and more</p>
        </div>
    <?php else: ?>
        <?php if (!empty($users)): ?>
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-3">Users</h3>
                <div class="space-y-3">
                    <?php foreach ($users as $user): ?>
                        <a href="/profile.php?id=<?php echo $user['id']; ?>" class="block bg-gray-800 rounded-lg p-4 hover:bg-gray-750 transition">
                            <div class="flex items-center space-x-3">
                                <img src="<?php echo htmlspecialchars($user['profile_pic_url']); ?>" alt="Profile" class="w-12 h-12 rounded-full bg-gray-700">
                                <div>
                                    <div class="font-semibold"><?php echo htmlspecialchars($user['username']); ?></div>
                                    <div class="text-sm text-gray-400"><?php echo htmlspecialchars($user['bio'] ?: 'No bio'); ?></div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($echoes)): ?>
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-3">Echoes</h3>
                <div class="space-y-4">
                    <?php foreach ($echoes as $echo): ?>
                        <div class="bg-gray-800 rounded-lg p-4">
                            <div class="flex items-start space-x-3 mb-3">
                                <img src="<?php echo htmlspecialchars($echo['profile_pic_url']); ?>" alt="Profile" class="w-10 h-10 rounded-full bg-gray-700">
                                <div class="flex-1">
                                    <a href="/profile.php?id=<?php echo $echo['user_id']; ?>" class="font-semibold hover:text-purple-500 transition">
                                        <?php echo htmlspecialchars($echo['username']); ?>
                                    </a>
                                    <span class="text-sm text-gray-400 ml-2"><?php echo timeAgo($echo['created_at']); ?></span>
                                </div>
                            </div>
                            
                            <?php if ($echo['content_text']): ?>
                                <p class="text-gray-300"><?php echo nl2br(htmlspecialchars($echo['content_text'])); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (empty($users) && empty($echoes)): ?>
            <div class="bg-gray-800 rounded-lg p-8 text-center">
                <i class="fas fa-search text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">No Results Found</h3>
                <p class="text-gray-400">Try searching for something else</p>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/common/bottom_nav.php'; ?>
