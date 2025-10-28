<?php
$pageTitle = 'Notifications';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-6">Notifications</h2>
    
    <div class="space-y-3">
        <div class="bg-gray-800 rounded-lg p-4 hover:bg-gray-750 transition cursor-pointer">
            <div class="flex items-start space-x-3">
                <div class="bg-purple-600 rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm"><span class="font-semibold">user123</span> gave your echo a <span class="text-pink-500">Chill</span> vibe</p>
                    <p class="text-xs text-gray-400 mt-1">2 hours ago</p>
                </div>
            </div>
        </div>
        
        <div class="bg-gray-800 rounded-lg p-4 hover:bg-gray-750 transition cursor-pointer">
            <div class="flex items-start space-x-3">
                <div class="bg-blue-600 rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm"><span class="font-semibold">jane_doe</span> started following you</p>
                    <p class="text-xs text-gray-400 mt-1">5 hours ago</p>
                </div>
            </div>
        </div>
        
        <div class="bg-gray-800 rounded-lg p-4 hover:bg-gray-750 transition cursor-pointer">
            <div class="flex items-start space-x-3">
                <div class="bg-green-600 rounded-full w-10 h-10 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-retweet"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm"><span class="font-semibold">cool_user</span> remixed your echo</p>
                    <p class="text-xs text-gray-400 mt-1">1 day ago</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom_nav.php'; ?>
