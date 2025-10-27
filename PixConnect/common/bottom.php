    </div>

    <?php if (isLoggedIn()): ?>
    <!-- Bottom Navigation Bar (Mobile) -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 z-50">
        <div class="flex items-center justify-around h-16">
            <a href="<?php echo BASE_URL; ?>/index.php" class="flex flex-col items-center <?php echo $current_page === 'index.php' ? 'text-primary' : 'text-gray-600 dark:text-gray-400'; ?>">
                <i class="fas fa-home text-2xl"></i>
                <span class="text-xs mt-1">Home</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/explore.php" class="flex flex-col items-center <?php echo $current_page === 'explore.php' ? 'text-primary' : 'text-gray-600 dark:text-gray-400'; ?>">
                <i class="fas fa-compass text-2xl"></i>
                <span class="text-xs mt-1">Explore</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/create_post.php" class="flex flex-col items-center text-primary">
                <div class="bg-gradient-to-r from-primary to-secondary rounded-full w-12 h-12 flex items-center justify-center -mt-6 shadow-lg">
                    <i class="fas fa-plus text-white text-xl"></i>
                </div>
            </a>
            <a href="<?php echo BASE_URL; ?>/search_results.php" class="flex flex-col items-center <?php echo $current_page === 'search_results.php' ? 'text-primary' : 'text-gray-600 dark:text-gray-400'; ?>">
                <i class="fas fa-search text-2xl"></i>
                <span class="text-xs mt-1">Search</span>
            </a>
            <a href="<?php echo BASE_URL; ?>/profile.php?id=<?php echo $_SESSION['user_id']; ?>" class="flex flex-col items-center <?php echo $current_page === 'profile.php' ? 'text-primary' : 'text-gray-600 dark:text-gray-400'; ?>">
                <i class="fas fa-user text-2xl"></i>
                <span class="text-xs mt-1">Profile</span>
            </a>
        </div>
    </nav>
    <?php endif; ?>
</body>
</html>
