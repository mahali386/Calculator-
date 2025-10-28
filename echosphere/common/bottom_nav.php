<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<nav class="fixed bottom-0 left-0 right-0 glass-effect border-t border-gray-700 z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-around py-3">
            <a href="index.php" class="flex flex-col items-center space-y-1 <?php echo $current_page == 'index' ? 'text-purple-400' : 'text-gray-400 hover:text-purple-400'; ?> transition">
                <i class="fas fa-home text-xl"></i>
                <span class="text-xs">Home</span>
            </a>
            
            <a href="search.php" class="flex flex-col items-center space-y-1 <?php echo $current_page == 'search' ? 'text-purple-400' : 'text-gray-400 hover:text-purple-400'; ?> transition">
                <i class="fas fa-search text-xl"></i>
                <span class="text-xs">Search</span>
            </a>
            
            <a href="create_echo.php" class="flex flex-col items-center -mt-6">
                <div class="w-14 h-14 rounded-full gradient-bg flex items-center justify-center shadow-lg">
                    <i class="fas fa-plus text-white text-xl"></i>
                </div>
            </a>
            
            <a href="rooms.php" class="flex flex-col items-center space-y-1 <?php echo $current_page == 'rooms' ? 'text-purple-400' : 'text-gray-400 hover:text-purple-400'; ?> transition">
                <i class="fas fa-users text-xl"></i>
                <span class="text-xs">Rooms</span>
            </a>
            
            <a href="profile.php" class="flex flex-col items-center space-y-1 <?php echo $current_page == 'profile' ? 'text-purple-400' : 'text-gray-400 hover:text-purple-400'; ?> transition">
                <i class="fas fa-user text-xl"></i>
                <span class="text-xs">Profile</span>
            </a>
        </div>
    </div>
</nav>
</body>
</html>
