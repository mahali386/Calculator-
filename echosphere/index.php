<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$currentUserId = getCurrentUserId();
$echoes = getFeedEchoes($currentUserId);

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-2xl font-bold">Echo Feed</h2>
            <label class="flex items-center space-x-2 cursor-pointer">
                <span class="text-sm text-gray-400">Silent Echo</span>
                <div class="relative">
                    <input type="checkbox" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                </div>
            </label>
        </div>
    </div>
    
    <?php if (empty($echoes)): ?>
        <div class="bg-gray-800 rounded-lg p-8 text-center">
            <i class="fas fa-wave-square text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">No Echoes Yet</h3>
            <p class="text-gray-400 mb-4">Start following users or create your first echo!</p>
            <a href="/create_echo.php" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                <i class="fas fa-plus mr-2"></i>Create Echo
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($echoes as $echo): ?>
                <div class="bg-gray-800 rounded-lg p-4">
                    <div class="flex items-start space-x-3 mb-3">
                        <img src="<?php echo htmlspecialchars($echo['profile_pic_url']); ?>" alt="Profile" class="w-12 h-12 rounded-full bg-gray-700">
                        <div class="flex-1">
                            <div class="flex items-center justify-between">
                                <div>
                                    <a href="/profile.php?id=<?php echo $echo['user_id']; ?>" class="font-semibold hover:text-purple-500 transition">
                                        <?php echo htmlspecialchars($echo['username']); ?>
                                    </a>
                                    <?php if ($echo['is_silent']): ?>
                                        <span class="ml-2 text-xs bg-gray-700 text-gray-400 px-2 py-1 rounded">Silent</span>
                                    <?php endif; ?>
                                </div>
                                <span class="text-sm text-gray-400"><?php echo timeAgo($echo['created_at']); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($echo['content_text']): ?>
                        <p class="text-gray-300 mb-3"><?php echo nl2br(htmlspecialchars($echo['content_text'])); ?></p>
                    <?php endif; ?>
                    
                    <?php if ($echo['content_url']): ?>
                        <?php if ($echo['content_type'] === 'image'): ?>
                            <img src="<?php echo htmlspecialchars($echo['content_url']); ?>" alt="Echo content" class="w-full rounded-lg mb-3">
                        <?php elseif ($echo['content_type'] === 'video'): ?>
                            <video controls class="w-full rounded-lg mb-3">
                                <source src="<?php echo htmlspecialchars($echo['content_url']); ?>">
                            </video>
                        <?php elseif ($echo['content_type'] === 'voice'): ?>
                            <audio controls class="w-full mb-3">
                                <source src="<?php echo htmlspecialchars($echo['content_url']); ?>">
                            </audio>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <div class="flex items-center justify-between pt-3 border-t border-gray-700">
                        <button class="flex items-center space-x-2 text-gray-400 hover:text-purple-500 transition">
                            <i class="fas fa-bolt"></i>
                            <span class="text-sm">Amplify</span>
                        </button>
                        
                        <button class="flex items-center space-x-2 text-gray-400 hover:text-blue-500 transition">
                            <i class="fas fa-retweet"></i>
                            <span class="text-sm"><?php echo $echo['remix_count']; ?> Remix</span>
                        </button>
                        
                        <div class="relative group">
                            <button class="flex items-center space-x-2 text-gray-400 hover:text-pink-500 transition">
                                <i class="fas fa-heart"></i>
                                <span class="text-sm"><?php echo $echo['vibe_count']; ?> Vibes</span>
                            </button>
                            <div class="hidden group-hover:block absolute bottom-full left-0 mb-2 bg-gray-700 rounded-lg p-2 shadow-lg">
                                <div class="flex space-x-2">
                                    <button class="text-2xl hover:scale-125 transition">😎</button>
                                    <button class="text-2xl hover:scale-125 transition">😂</button>
                                    <button class="text-2xl hover:scale-125 transition">🤔</button>
                                    <button class="text-2xl hover:scale-125 transition">✨</button>
                                    <button class="text-2xl hover:scale-125 transition">🔥</button>
                                </div>
                            </div>
                        </div>
                        
                        <button class="flex items-center space-x-2 text-gray-400 hover:text-green-500 transition">
                            <i class="fas fa-comment"></i>
                            <span class="text-sm">Comment</span>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/common/bottom_nav.php'; ?>
