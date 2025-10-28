<?php
$pageTitle = 'Profile';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$currentUserId = getCurrentUserId();
$profileUserId = isset($_GET['id']) ? intval($_GET['id']) : $currentUserId;
$user = getUserById($profileUserId);

if (!$user) {
    header('Location: /index.php');
    exit();
}

$isOwnProfile = ($profileUserId === $currentUserId);
$echoes = getUserEchoes($profileUserId);
$followCounts = getFollowCounts($profileUserId);
$totalVibes = getTotalVibes($profileUserId);
$isFollowing = !$isOwnProfile && isFollowing($currentUserId, $profileUserId);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['follow_action'])) {
    $conn = getDBConnection();
    
    if ($isFollowing) {
        $stmt = $conn->prepare("DELETE FROM followers WHERE follower_id = ? AND following_id = ?");
        $stmt->bind_param("ii", $currentUserId, $profileUserId);
        $stmt->execute();
        $stmt->close();
        $isFollowing = false;
    } else {
        $stmt = $conn->prepare("INSERT INTO followers (follower_id, following_id, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $currentUserId, $profileUserId);
        $stmt->execute();
        $stmt->close();
        $isFollowing = true;
    }
    
    $conn->close();
    header("Location: /profile.php?id=$profileUserId");
    exit();
}

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="bg-gray-800 rounded-lg p-6 mb-6">
        <div class="flex items-start space-x-4 mb-4">
            <img src="<?php echo htmlspecialchars($user['profile_pic_url']); ?>" alt="Profile" class="w-24 h-24 rounded-full bg-gray-700">
            <div class="flex-1">
                <h2 class="text-2xl font-bold mb-1"><?php echo htmlspecialchars($user['username']); ?></h2>
                <p class="text-gray-400 text-sm mb-3"><?php echo htmlspecialchars($user['bio'] ?: 'No bio yet'); ?></p>
                
                <?php if ($isOwnProfile): ?>
                    <a href="/edit_profile.php" class="inline-block bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-6 rounded-lg transition">
                        <i class="fas fa-edit mr-2"></i>Edit Profile
                    </a>
                <?php else: ?>
                    <form method="POST" class="inline">
                        <button type="submit" name="follow_action" class="<?php echo $isFollowing ? 'bg-gray-700 hover:bg-gray-600' : 'bg-purple-600 hover:bg-purple-700'; ?> text-white font-semibold py-2 px-6 rounded-lg transition">
                            <i class="fas fa-<?php echo $isFollowing ? 'user-minus' : 'user-plus'; ?> mr-2"></i>
                            <?php echo $isFollowing ? 'Unfollow' : 'Follow'; ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-700">
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-500"><?php echo count($echoes); ?></div>
                <div class="text-sm text-gray-400">Echoes</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-500"><?php echo $followCounts['followers']; ?></div>
                <div class="text-sm text-gray-400">Followers</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-500"><?php echo $followCounts['following']; ?></div>
                <div class="text-sm text-gray-400">Following</div>
            </div>
        </div>
        
        <div class="mt-4 pt-4 border-t border-gray-700">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-400">
                    <i class="fas fa-heart mr-2"></i>Vibe Meter
                </span>
                <span class="text-lg font-bold text-pink-500"><?php echo $totalVibes; ?> Vibes</span>
            </div>
            <div class="mt-2 bg-gray-700 rounded-full h-2 overflow-hidden">
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-full" style="width: <?php echo min(100, $totalVibes); ?>%"></div>
            </div>
        </div>
    </div>
    
    <div class="mb-6">
        <div class="flex border-b border-gray-700">
            <button onclick="showTab('echoes')" id="echoesTab" class="flex-1 py-3 font-semibold border-b-2 border-purple-500 text-purple-500">
                Echoes
            </button>
            <button onclick="showTab('ai')" id="aiTab" class="flex-1 py-3 font-semibold text-gray-400 hover:text-white transition">
                AI Avatar Feed
            </button>
        </div>
    </div>
    
    <div id="echoesContent">
        <?php if (empty($echoes)): ?>
            <div class="bg-gray-800 rounded-lg p-8 text-center">
                <i class="fas fa-wave-square text-6xl text-gray-600 mb-4"></i>
                <h3 class="text-xl font-semibold mb-2">No Echoes Yet</h3>
                <p class="text-gray-400">
                    <?php echo $isOwnProfile ? 'Start creating your first echo!' : 'This user hasn\'t posted anything yet.'; ?>
                </p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($echoes as $echo): ?>
                    <div class="bg-gray-800 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm text-gray-400"><?php echo timeAgo($echo['created_at']); ?></span>
                            <?php if ($echo['is_silent']): ?>
                                <span class="text-xs bg-gray-700 text-gray-400 px-2 py-1 rounded">Silent</span>
                            <?php endif; ?>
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
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <div class="flex items-center justify-between pt-3 border-t border-gray-700 text-sm text-gray-400">
                            <span><i class="fas fa-heart mr-1"></i><?php echo $echo['vibe_count']; ?> Vibes</span>
                            <span><i class="fas fa-retweet mr-1"></i><?php echo $echo['remix_count']; ?> Remixes</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div id="aiContent" class="hidden">
        <div class="bg-gray-800 rounded-lg p-8 text-center">
            <i class="fas fa-robot text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">AI Avatar Coming Soon</h3>
            <p class="text-gray-400">Your AI-powered digital twin will post content based on your personality!</p>
        </div>
    </div>
</div>

<script>
    function showTab(tab) {
        if (tab === 'echoes') {
            document.getElementById('echoesContent').classList.remove('hidden');
            document.getElementById('aiContent').classList.add('hidden');
            document.getElementById('echoesTab').classList.add('border-purple-500', 'text-purple-500');
            document.getElementById('echoesTab').classList.remove('text-gray-400');
            document.getElementById('aiTab').classList.remove('border-purple-500', 'text-purple-500');
            document.getElementById('aiTab').classList.add('text-gray-400');
        } else {
            document.getElementById('aiContent').classList.remove('hidden');
            document.getElementById('echoesContent').classList.add('hidden');
            document.getElementById('aiTab').classList.add('border-purple-500', 'text-purple-500');
            document.getElementById('aiTab').classList.remove('text-gray-400');
            document.getElementById('echoesTab').classList.remove('border-purple-500', 'text-purple-500');
            document.getElementById('echoesTab').classList.add('text-gray-400');
        }
    }
</script>

<?php require_once __DIR__ . '/common/bottom_nav.php'; ?>
