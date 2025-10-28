<?php
require_once 'common/config.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();

$current_user_id = getCurrentUserId();
$profile_user_id = isset($_GET['user']) ? intval($_GET['user']) : $current_user_id;

$profile_user = getUserById($conn, $profile_user_id);

if (!$profile_user) {
    redirect('index.php');
}

$is_own_profile = ($current_user_id === $profile_user_id);

// Handle Follow/Unfollow
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_follow'])) {
    if (!$is_own_profile) {
        if (isFollowing($conn, $current_user_id, $profile_user_id)) {
            $stmt = $conn->prepare("DELETE FROM followers WHERE follower_id = ? AND following_id = ?");
            $stmt->bind_param("ii", $current_user_id, $profile_user_id);
            $stmt->execute();
        } else {
            $stmt = $conn->prepare("INSERT INTO followers (follower_id, following_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $current_user_id, $profile_user_id);
            $stmt->execute();
        }
    }
    header("Location: profile.php?user=" . $profile_user_id);
    exit();
}

$follower_count = getFollowerCount($conn, $profile_user_id);
$following_count = getFollowingCount($conn, $profile_user_id);
$echo_count = getEchoCount($conn, $profile_user_id);
$total_vibes = getTotalVibes($conn, $profile_user_id);
$is_following = isFollowing($conn, $current_user_id, $profile_user_id);

// Get user's echoes
$stmt = $conn->prepare("SELECT e.*, 
                       (SELECT COUNT(*) FROM amplifies WHERE echo_id = e.id) as amplify_count,
                       (SELECT COUNT(*) FROM vibes WHERE echo_id = e.id) as vibe_count,
                       (SELECT COUNT(*) FROM comments WHERE echo_id = e.id) as comment_count
                       FROM echoes e
                       WHERE e.user_id = ?
                       ORDER BY e.created_at DESC
                       LIMIT 20");
$stmt->bind_param("i", $profile_user_id);
$stmt->execute();
$user_echoes = $stmt->get_result();

// Get AI Avatar posts (mock data)
$ai_posts = [];

$page_title = $profile_user['username'] . "'s Profile";
include 'common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <!-- Profile Header -->
    <div class="echo-card rounded-xl p-6 mb-6">
        <div class="flex items-start space-x-4 mb-4">
            <img src="assets/uploads/<?php echo htmlspecialchars($profile_user['profile_pic_url']); ?>" 
                 alt="<?php echo htmlspecialchars($profile_user['username']); ?>"
                 class="w-24 h-24 rounded-full object-cover border-4 border-purple-500"
                 onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($profile_user['username']); ?>&background=667eea&color=fff&size=200'">
            
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-white mb-1">
                    <?php echo htmlspecialchars($profile_user['username']); ?>
                </h1>
                <p class="text-gray-400 text-sm mb-3">
                    Member since <?php echo date('M Y', strtotime($profile_user['created_at'])); ?>
                </p>
                
                <?php if ($is_own_profile): ?>
                <a href="edit_profile.php" 
                   class="inline-block bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-edit mr-2"></i>Edit Profile
                </a>
                <?php else: ?>
                <form method="POST" class="inline">
                    <button type="submit" 
                            name="toggle_follow"
                            class="<?php echo $is_following ? 'bg-gray-700 hover:bg-gray-600' : 'btn-primary'; ?> text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        <i class="fas fa-<?php echo $is_following ? 'user-minus' : 'user-plus'; ?> mr-2"></i>
                        <?php echo $is_following ? 'Unfollow' : 'Follow'; ?>
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        
        <?php if ($profile_user['bio']): ?>
        <p class="text-gray-300 mb-4"><?php echo htmlspecialchars($profile_user['bio']); ?></p>
        <?php endif; ?>
        
        <!-- Stats -->
        <div class="grid grid-cols-4 gap-4 pt-4 border-t border-gray-700">
            <div class="text-center">
                <p class="text-2xl font-bold text-purple-400"><?php echo $echo_count; ?></p>
                <p class="text-xs text-gray-400">Echoes</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-purple-400"><?php echo $follower_count; ?></p>
                <p class="text-xs text-gray-400">Followers</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-purple-400"><?php echo $following_count; ?></p>
                <p class="text-xs text-gray-400">Following</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold text-purple-400"><?php echo $total_vibes; ?></p>
                <p class="text-xs text-gray-400">Vibes</p>
            </div>
        </div>
        
        <!-- Vibe Meter -->
        <div class="mt-4 pt-4 border-t border-gray-700">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm text-gray-400">
                    <i class="fas fa-fire text-orange-500 mr-2"></i>Vibe Meter
                </span>
                <span class="text-sm font-semibold text-purple-400"><?php echo min(100, $total_vibes); ?>%</span>
            </div>
            <div class="w-full bg-gray-700 rounded-full h-2">
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" 
                     style="width: <?php echo min(100, $total_vibes); ?>%"></div>
            </div>
        </div>
    </div>
    
    <!-- Tabs -->
    <div class="mb-6">
        <div class="flex space-x-2 border-b border-gray-700">
            <button onclick="showTab('echoes')" 
                    id="tab-echoes"
                    class="tab-button px-4 py-2 font-semibold text-purple-400 border-b-2 border-purple-400">
                <i class="fas fa-broadcast-tower mr-2"></i>Echoes
            </button>
            <button onclick="showTab('ai-avatar')" 
                    id="tab-ai-avatar"
                    class="tab-button px-4 py-2 font-semibold text-gray-400 hover:text-purple-400 transition">
                <i class="fas fa-robot mr-2"></i>AI Avatar
            </button>
        </div>
    </div>
    
    <!-- Echoes Tab -->
    <div id="content-echoes" class="tab-content">
        <?php if ($user_echoes->num_rows === 0): ?>
        <div class="text-center py-12">
            <i class="fas fa-broadcast-tower text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-400 mb-2">No Echoes Yet</h3>
            <p class="text-gray-500">
                <?php echo $is_own_profile ? "Start sharing your thoughts!" : "This user hasn't posted anything yet."; ?>
            </p>
        </div>
        <?php else: ?>
        <div class="space-y-4">
            <?php while ($echo = $user_echoes->fetch_assoc()): ?>
            <div class="echo-card rounded-xl p-4">
                <div class="flex items-center mb-3">
                    <div class="flex-1">
                        <p class="text-xs text-gray-400"><?php echo timeAgo($echo['created_at']); ?></p>
                    </div>
                    <?php if ($echo['is_silent']): ?>
                    <span class="text-xs bg-gray-700 text-gray-300 px-2 py-1 rounded-full">
                        <i class="fas fa-eye-slash mr-1"></i>Silent
                    </span>
                    <?php endif; ?>
                </div>
                
                <?php if ($echo['content_text']): ?>
                <p class="text-gray-200 mb-3 whitespace-pre-wrap"><?php echo htmlspecialchars($echo['content_text']); ?></p>
                <?php endif; ?>
                
                <?php if ($echo['content_url'] && $echo['content_type'] === 'image'): ?>
                <img src="assets/uploads/<?php echo htmlspecialchars($echo['content_url']); ?>" 
                     alt="Echo content" 
                     class="w-full rounded-lg mb-3 max-h-96 object-cover">
                <?php endif; ?>
                
                <div class="flex items-center space-x-6 pt-3 border-t border-gray-700 text-sm text-gray-400">
                    <span><i class="fas fa-bolt mr-1"></i><?php echo $echo['amplify_count']; ?></span>
                    <span><i class="fas fa-smile mr-1"></i><?php echo $echo['vibe_count']; ?></span>
                    <span><i class="fas fa-comment mr-1"></i><?php echo $echo['comment_count']; ?></span>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- AI Avatar Tab -->
    <div id="content-ai-avatar" class="tab-content hidden">
        <div class="echo-card rounded-xl p-6 mb-4">
            <div class="text-center">
                <i class="fas fa-robot text-6xl text-purple-500 mb-4"></i>
                <h3 class="text-xl font-semibold text-white mb-2">AI Avatar</h3>
                <p class="text-gray-400 mb-4">Your digital twin that learns from your posts and creates content in your style</p>
                <button class="btn-primary text-white px-6 py-2 rounded-lg font-semibold">
                    <i class="fas fa-magic mr-2"></i>Generate AI Post
                </button>
            </div>
        </div>
        
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-sparkles text-4xl mb-3"></i>
            <p>AI-generated posts will appear here</p>
        </div>
    </div>
</div>

<script>
function showTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(content => {
        content.classList.add('hidden');
    });
    
    // Remove active state from all tabs
    document.querySelectorAll('.tab-button').forEach(button => {
        button.classList.remove('text-purple-400', 'border-b-2', 'border-purple-400');
        button.classList.add('text-gray-400');
    });
    
    // Show selected tab content
    document.getElementById('content-' + tabName).classList.remove('hidden');
    
    // Add active state to selected tab
    const activeTab = document.getElementById('tab-' + tabName);
    activeTab.classList.remove('text-gray-400');
    activeTab.classList.add('text-purple-400', 'border-b-2', 'border-purple-400');
}
</script>

<?php include 'common/bottom_nav.php'; ?>
