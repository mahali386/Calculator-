<?php
require_once 'common/config.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = getCurrentUserId();
$error = '';
$success = '';

// Handle Create Room
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_room'])) {
    $room_name = sanitize($_POST['room_name']);
    
    if (empty($room_name)) {
        $error = 'Please enter a room name';
    } else {
        $stmt = $conn->prepare("INSERT INTO rooms (created_by_user_id, room_name, is_active) VALUES (?, ?, 1)");
        $stmt->bind_param("is", $user_id, $room_name);
        
        if ($stmt->execute()) {
            $success = 'Room created successfully!';
        } else {
            $error = 'Failed to create room';
        }
    }
}

// Get active rooms
$query = "SELECT r.*, u.username, 
          (SELECT COUNT(*) FROM rooms) as participant_count
          FROM rooms r
          INNER JOIN users u ON r.created_by_user_id = u.id
          WHERE r.is_active = 1
          ORDER BY r.created_at DESC
          LIMIT 20";
$rooms = $conn->query($query);

$page_title = 'Rooms';
include 'common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-white mb-1">Voice Rooms</h2>
            <p class="text-gray-400 text-sm">Join live conversations</p>
        </div>
        <button onclick="document.getElementById('create-room-modal').classList.remove('hidden')" 
                class="btn-primary text-white px-4 py-2 rounded-lg font-semibold">
            <i class="fas fa-plus mr-2"></i>Create Room
        </button>
    </div>
    
    <?php if ($error): ?>
    <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded-lg mb-4">
        <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded-lg mb-4">
        <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
    </div>
    <?php endif; ?>
    
    <!-- Active Rooms -->
    <?php if ($rooms->num_rows === 0): ?>
    <div class="text-center py-12">
        <i class="fas fa-users text-6xl text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-400 mb-2">No Active Rooms</h3>
        <p class="text-gray-500 mb-6">Be the first to create a room!</p>
    </div>
    <?php else: ?>
    <div class="space-y-4">
        <?php while ($room = $rooms->fetch_assoc()): ?>
        <div class="echo-card rounded-xl p-4 hover:border-purple-500 cursor-pointer transition">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-2 mb-2">
                        <span class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></span>
                        <span class="text-xs text-green-400 font-semibold">LIVE</span>
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-1">
                        <?php echo htmlspecialchars($room['room_name']); ?>
                    </h3>
                    <p class="text-sm text-gray-400">
                        <i class="fas fa-user mr-1"></i>
                        Hosted by <?php echo htmlspecialchars($room['username']); ?>
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-users mr-1"></i>
                        <?php echo rand(1, 50); ?> participants
                    </p>
                </div>
                <button class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    <i class="fas fa-sign-in-alt mr-2"></i>Join
                </button>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
    
    <!-- Info Section -->
    <div class="mt-6 p-4 bg-gradient-to-r from-purple-900 to-pink-900 rounded-lg">
        <h3 class="text-white font-semibold mb-2">
            <i class="fas fa-info-circle mr-2"></i>About Voice Rooms
        </h3>
        <ul class="text-sm text-gray-200 space-y-1">
            <li><i class="fas fa-check mr-2"></i>Connect with people in real-time</li>
            <li><i class="fas fa-check mr-2"></i>Share ideas through voice</li>
            <li><i class="fas fa-check mr-2"></i>Create your own discussion topics</li>
            <li><i class="fas fa-check mr-2"></i>Meet like-minded individuals</li>
        </ul>
    </div>
</div>

<!-- Create Room Modal -->
<div id="create-room-modal" class="hidden fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4">
    <div class="bg-gray-800 rounded-xl p-6 max-w-md w-full">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xl font-bold text-white">Create New Room</h3>
            <button onclick="document.getElementById('create-room-modal').classList.add('hidden')" 
                    class="text-gray-400 hover:text-white">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    Room Name
                </label>
                <input type="text" 
                       name="room_name" 
                       required
                       class="w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600 focus:border-purple-500 focus:outline-none text-gray-200"
                       placeholder="e.g., Tech Talk, Music Lovers, Gaming Night">
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" 
                        name="create_room"
                        class="flex-1 btn-primary text-white font-semibold py-3 rounded-lg">
                    <i class="fas fa-plus mr-2"></i>Create Room
                </button>
                <button type="button" 
                        onclick="document.getElementById('create-room-modal').classList.add('hidden')"
                        class="px-6 py-3 bg-gray-700 text-gray-300 font-semibold rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'common/bottom_nav.php'; ?>
