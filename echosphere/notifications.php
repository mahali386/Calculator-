<?php
require_once 'common/config.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = getCurrentUserId();

// Mock notifications data
$notifications = [
    [
        'type' => 'follow',
        'username' => 'john_doe',
        'message' => 'started following you',
        'time' => '2 hours ago',
        'icon' => 'user-plus',
        'color' => 'blue'
    ],
    [
        'type' => 'vibe',
        'username' => 'jane_smith',
        'message' => 'gave your echo a "Funny" vibe',
        'time' => '5 hours ago',
        'icon' => 'smile',
        'color' => 'yellow'
    ],
    [
        'type' => 'amplify',
        'username' => 'mike_wilson',
        'message' => 'amplified your echo',
        'time' => '1 day ago',
        'icon' => 'bolt',
        'color' => 'purple'
    ],
    [
        'type' => 'comment',
        'username' => 'sarah_jones',
        'message' => 'commented on your echo',
        'time' => '2 days ago',
        'icon' => 'comment',
        'color' => 'green'
    ],
    [
        'type' => 'remix',
        'username' => 'alex_brown',
        'message' => 'remixed your echo',
        'time' => '3 days ago',
        'icon' => 'retweet',
        'color' => 'green'
    ]
];

$page_title = 'Notifications';
include 'common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-white">Notifications</h2>
        <button class="text-sm text-purple-400 hover:text-purple-300 font-semibold">
            <i class="fas fa-check-double mr-1"></i>Mark all as read
        </button>
    </div>
    
    <?php if (empty($notifications)): ?>
    <div class="text-center py-12">
        <i class="fas fa-bell text-6xl text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-400 mb-2">No Notifications</h3>
        <p class="text-gray-500">You're all caught up!</p>
    </div>
    <?php else: ?>
    <div class="space-y-3">
        <?php foreach ($notifications as $notification): ?>
        <div class="echo-card rounded-xl p-4 hover:bg-gray-800 transition cursor-pointer">
            <div class="flex items-start space-x-3">
                <div class="w-10 h-10 rounded-full bg-<?php echo $notification['color']; ?>-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-<?php echo $notification['icon']; ?> text-white"></i>
                </div>
                
                <div class="flex-1">
                    <p class="text-gray-200">
                        <a href="profile.php?user=1" class="font-semibold text-white hover:text-purple-400">
                            <?php echo htmlspecialchars($notification['username']); ?>
                        </a>
                        <span class="text-gray-400"> <?php echo $notification['message']; ?></span>
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-clock mr-1"></i><?php echo $notification['time']; ?>
                    </p>
                </div>
                
                <div class="w-2 h-2 bg-purple-500 rounded-full flex-shrink-0"></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Load More -->
    <div class="text-center mt-6">
        <button class="text-purple-400 hover:text-purple-300 font-semibold">
            <i class="fas fa-chevron-down mr-2"></i>Load More
        </button>
    </div>
    <?php endif; ?>
    
    <!-- Notification Settings -->
    <div class="mt-6 p-4 bg-gray-800 rounded-lg border border-gray-700">
        <h3 class="text-white font-semibold mb-3">
            <i class="fas fa-cog mr-2"></i>Notification Settings
        </h3>
        <div class="space-y-3">
            <label class="flex items-center justify-between cursor-pointer">
                <span class="text-gray-300 text-sm">New Followers</span>
                <input type="checkbox" checked class="w-5 h-5 text-purple-600 bg-gray-700 border-gray-600 rounded focus:ring-purple-500">
            </label>
            <label class="flex items-center justify-between cursor-pointer">
                <span class="text-gray-300 text-sm">Vibes on Echoes</span>
                <input type="checkbox" checked class="w-5 h-5 text-purple-600 bg-gray-700 border-gray-600 rounded focus:ring-purple-500">
            </label>
            <label class="flex items-center justify-between cursor-pointer">
                <span class="text-gray-300 text-sm">Comments</span>
                <input type="checkbox" checked class="w-5 h-5 text-purple-600 bg-gray-700 border-gray-600 rounded focus:ring-purple-500">
            </label>
            <label class="flex items-center justify-between cursor-pointer">
                <span class="text-gray-300 text-sm">Remixes</span>
                <input type="checkbox" checked class="w-5 h-5 text-purple-600 bg-gray-700 border-gray-600 rounded focus:ring-purple-500">
            </label>
        </div>
    </div>
</div>

<?php include 'common/bottom_nav.php'; ?>
