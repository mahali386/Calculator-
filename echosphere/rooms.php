<?php
$pageTitle = 'Rooms';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$rooms = getActiveRooms();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_room'])) {
    $roomName = sanitizeInput($_POST['room_name']);
    
    if (!empty($roomName)) {
        $conn = getDBConnection();
        $userId = getCurrentUserId();
        $stmt = $conn->prepare("INSERT INTO rooms (created_by_user_id, room_name, is_active, created_at) VALUES (?, ?, 1, NOW())");
        $stmt->bind_param("is", $userId, $roomName);
        $stmt->execute();
        $stmt->close();
        $conn->close();
        
        header('Location: /rooms.php');
        exit();
    }
}

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold">Voice Rooms</h2>
        <button onclick="showCreateRoom()" class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition">
            <i class="fas fa-plus mr-2"></i>Create Room
        </button>
    </div>
    
    <div id="createRoomModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-gray-800 rounded-lg p-6 max-w-md w-full">
            <h3 class="text-xl font-bold mb-4">Create New Room</h3>
            <form method="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Room Name</label>
                    <input type="text" name="room_name" required placeholder="Enter room topic..." class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                </div>
                <div class="flex space-x-3">
                    <button type="submit" name="create_room" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 rounded-lg transition">
                        Create
                    </button>
                    <button type="button" onclick="hideCreateRoom()" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 rounded-lg transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <?php if (empty($rooms)): ?>
        <div class="bg-gray-800 rounded-lg p-8 text-center">
            <i class="fas fa-users text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold mb-2">No Active Rooms</h3>
            <p class="text-gray-400 mb-4">Be the first to create a voice room!</p>
            <button onclick="showCreateRoom()" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-6 rounded-lg transition">
                <i class="fas fa-plus mr-2"></i>Create Room
            </button>
        </div>
    <?php else: ?>
        <div class="space-y-4">
            <?php foreach ($rooms as $room): ?>
                <div class="bg-gray-800 rounded-lg p-4 hover:bg-gray-750 transition cursor-pointer">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-600 rounded-full w-12 h-12 flex items-center justify-center">
                                <i class="fas fa-microphone text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg"><?php echo htmlspecialchars($room['room_name']); ?></h3>
                                <p class="text-sm text-gray-400">by @<?php echo htmlspecialchars($room['creator_username']); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="bg-green-500 w-2 h-2 rounded-full animate-pulse"></span>
                            <span class="text-sm text-gray-400">Live</span>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2 text-sm text-gray-400">
                            <i class="fas fa-users"></i>
                            <span><?php echo $room['participant_count']; ?> participants</span>
                        </div>
                        <button class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 px-4 rounded-lg transition text-sm">
                            <i class="fas fa-sign-in-alt mr-2"></i>Join Room
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    function showCreateRoom() {
        document.getElementById('createRoomModal').classList.remove('hidden');
    }
    
    function hideCreateRoom() {
        document.getElementById('createRoomModal').classList.add('hidden');
    }
</script>

<?php require_once __DIR__ . '/common/bottom_nav.php'; ?>
