    </main>
    
    <!-- Desktop Footer -->
    <footer class="hidden md:block bg-dark-card border-t border-gray-700 mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-cube text-2xl text-blue-500"></i>
                        <span class="text-xl font-bold">AppVerse</span>
                    </div>
                    <p class="text-gray-400 text-sm">Your ultimate destination for discovering and downloading amazing apps.</p>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="/appverse/index.php" class="hover:text-blue-400 transition">Home</a></li>
                        <li><a href="/appverse/category.php" class="hover:text-blue-400 transition">Categories</a></li>
                        <li><a href="/appverse/index.php#trending" class="hover:text-blue-400 transition">Trending</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Support</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-blue-400 transition">About Us</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Contact</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Privacy Policy</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Developers</h3>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="/appverse/dashboard.php" class="hover:text-blue-400 transition">Developer Dashboard</a></li>
                        <li><a href="/appverse/upload-app.php" class="hover:text-blue-400 transition">Upload App</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400 text-sm">
                <p>&copy; <?php echo date('Y'); ?> AppVerse. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Mobile Bottom Navigation -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 bg-dark-card border-t border-gray-700 z-50">
        <div class="flex justify-around items-center h-16">
            <a href="/appverse/index.php" class="flex flex-col items-center justify-center flex-1 hover:text-blue-400 transition">
                <i class="fas fa-home text-xl mb-1"></i>
                <span class="text-xs">Home</span>
            </a>
            <a href="/appverse/category.php" class="flex flex-col items-center justify-center flex-1 hover:text-blue-400 transition">
                <i class="fas fa-th-large text-xl mb-1"></i>
                <span class="text-xs">Categories</span>
            </a>
            <a href="/appverse/index.php#trending" class="flex flex-col items-center justify-center flex-1 hover:text-blue-400 transition">
                <i class="fas fa-fire text-xl mb-1"></i>
                <span class="text-xs">Trending</span>
            </a>
            <a href="<?php echo isset($_SESSION['user_id']) ? '/appverse/profile.php' : '/appverse/login.php'; ?>" class="flex flex-col items-center justify-center flex-1 hover:text-blue-400 transition">
                <i class="fas fa-user text-xl mb-1"></i>
                <span class="text-xs">Profile</span>
            </a>
        </div>
    </nav>
    
    <!-- JavaScript -->
    <script src="/appverse/assets/js/main.js"></script>
</body>
</html>
