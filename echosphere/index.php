<?php
require_once 'common/config.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = getCurrentUserId();
$current_user = getUserById($conn, $user_id);

// Handle Amplify
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['amplify'])) {
    $echo_id = intval($_POST['echo_id']);
    
    $check = $conn->prepare("SELECT id FROM amplifies WHERE echo_id = ? AND user_id = ?");
    $check->bind_param("ii", $echo_id, $user_id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows > 0) {
        $stmt = $conn->prepare("DELETE FROM amplifies WHERE echo_id = ? AND user_id = ?");
        $stmt->bind_param("ii", $echo_id, $user_id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO amplifies (echo_id, user_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $echo_id, $user_id);
        $stmt->execute();
    }
    
    header("Location: index.php");
    exit();
}

// Handle Vibe
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_vibe'])) {
    $echo_id = intval($_POST['echo_id']);
    $vibe_type = sanitize($_POST['vibe_type']);
    
    $stmt = $conn->prepare("INSERT INTO vibes (echo_id, user_id, vibe_type) VALUES (?, ?, ?) 
                           ON DUPLICATE KEY UPDATE vibe_type = ?");
    $stmt->bind_param("iiss", $echo_id, $user_id, $vibe_type, $vibe_type);
    $stmt->execute();
    
    header("Location: index.php");
    exit();
}

// Get echoes from followed users and AI suggestions
$query = "SELECT e.*, u.username, u.profile_pic_url,
          (SELECT COUNT(*) FROM amplifies WHERE echo_id = e.id) as amplify_count,
          (SELECT COUNT(*) FROM vibes WHERE echo_id = e.id) as vibe_count,
          (SELECT COUNT(*) FROM comments WHERE echo_id = e.id) as comment_count,
          (SELECT COUNT(*) FROM amplifies WHERE echo_id = e.id AND user_id = ?) as user_amplified
          FROM echoes e
          INNER JOIN users u ON e.user_id = u.id
          LEFT JOIN followers f ON e.user_id = f.following_id AND f.follower_id = ?
          WHERE f.follower_id = ? OR e.user_id = ?
          ORDER BY e.created_at DESC
          LIMIT 50";

$stmt = $conn->prepare($query);
$stmt->bind_param("iiii", $user_id, $user_id, $user_id, $user_id);
$stmt->execute();
$echoes = $stmt->get_result();

$page_title = 'Home';
include 'common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <!-- Filter Toggle -->
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-white">Echo Feed</h2>
        <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-400">Silent Echo</span>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer" id="silent-filter">
                <div class="w-11 h-6 bg-gray-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
            </label>
        </div>
    </div>
    
    <?php if ($echoes->num_rows === 0): ?>
    <div class="text-center py-12">
        <i class="fas fa-broadcast-tower text-6xl text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-400 mb-2">No Echoes Yet</h3>
        <p class="text-gray-500 mb-6">Follow users to see their echoes in your feed</p>
        <a href="search.php" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-semibold px-6 py-3 rounded-lg transition">
            <i class="fas fa-search mr-2"></i>Find Users
        </a>
    </div>
    <?php else: ?>
    
    <!-- Echo Cards -->
    <div class="space-y-4">
        <?php while ($echo = $echoes->fetch_assoc()): ?>
        <div class="echo-card rounded-xl p-4">
            <!-- User Info -->
            <div class="flex items-center mb-3">
                <img src="assets/uploads/<?php echo htmlspecialchars($echo['profile_pic_url']); ?>" 
                     alt="<?php echo htmlspecialchars($echo['username']); ?>"
                     class="w-10 h-10 rounded-full object-cover mr-3"
                     onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($echo['username']); ?>&background=667eea&color=fff'">
                <div class="flex-1">
                    <a href="profile.php?user=<?php echo $echo['user_id']; ?>" class="font-semibold text-white hover:text-purple-400">
                        <?php echo htmlspecialchars($echo['username']); ?>
                    </a>
                    <p class="text-xs text-gray-400"><?php echo timeAgo($echo['created_at']); ?></p>
                </div>
                <?php if ($echo['is_silent']): ?>
                <span class="text-xs bg-gray-700 text-gray-300 px-2 py-1 rounded-full">
                    <i class="fas fa-eye-slash mr-1"></i>Silent
                </span>
                <?php endif; ?>
            </div>
            
            <!-- Content -->
            <?php if ($echo['content_text']): ?>
            <p class="text-gray-200 mb-3 whitespace-pre-wrap"><?php echo htmlspecialchars($echo['content_text']); ?></p>
            <?php endif; ?>
            
            <?php if ($echo['content_url'] && $echo['content_type'] === 'image'): ?>
            <img src="assets/uploads/<?php echo htmlspecialchars($echo['content_url']); ?>" 
                 alt="Echo content" 
                 class="w-full rounded-lg mb-3 max-h-96 object-cover">
            <?php endif; ?>
            
            <?php if ($echo['content_url'] && $echo['content_type'] === 'video'): ?>
            <video controls class="w-full rounded-lg mb-3 max-h-96">
                <source src="assets/uploads/<?php echo htmlspecialchars($echo['content_url']); ?>" type="video/mp4">
            </video>
            <?php endif; ?>
            
            <!-- Actions -->
            <div class="flex items-center justify-between pt-3 border-t border-gray-700">
                <form method="POST" class="inline">
                    <input type="hidden" name="echo_id" value="<?php echo $echo['id']; ?>">
                    <button type="submit" name="amplify" class="flex items-center space-x-1 text-gray-400 hover:text-purple-400 transition">
                        <i class="fas fa-bolt <?php echo $echo['user_amplified'] ? 'text-purple-400' : ''; ?>"></i>
                        <span class="text-sm"><?php echo $echo['amplify_count']; ?></span>
                    </button>
                </form>
                
                <form method="POST" action="create_echo.php">
                    <input type="hidden" name="remix_id" value="<?php echo $echo['id']; ?>">
                    <button type="submit" class="flex items-center space-x-1 text-gray-400 hover:text-green-400 transition">
                        <i class="fas fa-retweet"></i>
                        <span class="text-sm">Remix</span>
                    </button>
                </form>
                
                <div class="relative">
                    <button onclick="toggleVibeDropdown(<?php echo $echo['id']; ?>)" 
                            class="vibe-button flex items-center space-x-1 text-gray-400 hover:text-yellow-400 transition">
                        <i class="fas fa-smile"></i>
                        <span class="text-sm"><?php echo $echo['vibe_count']; ?></span>
                    </button>
                    
                    <div id="vibe-dropdown-<?php echo $echo['id']; ?>" 
                         class="hidden absolute bottom-full mb-2 bg-gray-800 rounded-lg shadow-lg p-2 z-10">
                        <form method="POST" class="flex flex-col space-y-1">
                            <input type="hidden" name="echo_id" value="<?php echo $echo['id']; ?>">
                            <button type="submit" name="add_vibe" value="Chill" 
                                    class="text-left px-3 py-1 hover:bg-gray-700 rounded text-sm text-gray-300">
                                😎 Chill
                            </button>
                            <button type="submit" name="add_vibe" value="Funny" 
                                    class="text-left px-3 py-1 hover:bg-gray-700 rounded text-sm text-gray-300">
                                😂 Funny
                            </button>
                            <button type="submit" name="add_vibe" value="Deep" 
                                    class="text-left px-3 py-1 hover:bg-gray-700 rounded text-sm text-gray-300">
                                🤔 Deep
                            </button>
                            <button type="submit" name="add_vibe" value="Inspiring" 
                                    class="text-left px-3 py-1 hover:bg-gray-700 rounded text-sm text-gray-300">
                                ✨ Inspiring
                            </button>
                            <button type="submit" name="add_vibe" value="Wild" 
                                    class="text-left px-3 py-1 hover:bg-gray-700 rounded text-sm text-gray-300">
                                🔥 Wild
                            </button>
                            <input type="hidden" name="vibe_type" id="vibe-type-<?php echo $echo['id']; ?>">
                        </form>
                    </div>
                </div>
                
                <a href="echo_details.php?id=<?php echo $echo['id']; ?>" 
                   class="flex items-center space-x-1 text-gray-400 hover:text-blue-400 transition">
                    <i class="fas fa-comment"></i>
                    <span class="text-sm"><?php echo $echo['comment_count']; ?></span>
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'common/bottom_nav.php'; ?>
