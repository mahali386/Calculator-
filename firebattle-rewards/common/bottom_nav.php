<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
</main>

<!-- Bottom Navigation -->
<?php if (is_logged_in()): ?>
<nav class="fixed bottom-0 left-0 right-0 bg-dark-light border-t border-gray-800 bottom-nav z-40">
    <div class="container mx-auto">
        <div class="flex items-center justify-around py-3">
            <!-- Home -->
            <a href="/index.php" class="flex flex-col items-center space-y-1 <?php echo $current_page === 'index.php' ? 'text-primary' : 'text-gray-400'; ?> hover:text-primary transition">
                <i class="fas fa-home text-xl"></i>
                <span class="text-xs">Home</span>
            </a>
            
            <!-- Quizzes -->
            <a href="/quiz.php" class="flex flex-col items-center space-y-1 <?php echo $current_page === 'quiz.php' ? 'text-primary' : 'text-gray-400'; ?> hover:text-primary transition">
                <i class="fas fa-question-circle text-xl"></i>
                <span class="text-xs">Quiz</span>
            </a>
            
            <!-- Create/Tasks (Center) -->
            <a href="/task.php" class="flex flex-col items-center -mt-6">
                <div class="w-14 h-14 gradient-orange rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-plus text-white text-2xl"></i>
                </div>
                <span class="text-xs mt-1 text-gray-400">Tasks</span>
            </a>
            
            <!-- Mini Games -->
            <a href="/mini_games.php" class="flex flex-col items-center space-y-1 <?php echo $current_page === 'mini_games.php' ? 'text-primary' : 'text-gray-400'; ?> hover:text-primary transition">
                <i class="fas fa-gamepad text-xl"></i>
                <span class="text-xs">Games</span>
            </a>
            
            <!-- Profile -->
            <a href="/profile.php" class="flex flex-col items-center space-y-1 <?php echo $current_page === 'profile.php' ? 'text-primary' : 'text-gray-400'; ?> hover:text-primary transition">
                <i class="fas fa-user text-xl"></i>
                <span class="text-xs">Profile</span>
            </a>
        </div>
    </div>
</nav>
<?php endif; ?>

<!-- Custom JavaScript -->
<script src="/assets/js/custom.js"></script>

</body>
</html>
