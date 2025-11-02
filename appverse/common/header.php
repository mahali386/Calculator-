<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0f172a',
                            card: '#1e293b',
                            hover: '#334155',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #0f172a;
        }
    </style>
</head>
<body class="bg-dark-bg text-gray-100 min-h-screen">
    <!-- Top Navigation -->
    <nav class="bg-dark-card shadow-lg sticky top-0 z-50 border-b border-gray-700">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <a href="/appverse/index.php" class="flex items-center space-x-2">
                    <i class="fas fa-cube text-3xl text-blue-500"></i>
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-500 to-purple-600 bg-clip-text text-transparent">AppVerse</span>
                </a>
                
                <!-- Search Bar (Desktop) -->
                <div class="hidden md:flex flex-1 max-w-2xl mx-8">
                    <form action="/appverse/search.php" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" name="q" placeholder="Search apps..." 
                                   class="w-full bg-dark-bg text-gray-100 rounded-full py-2 px-4 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </form>
                </div>
                
                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="/appverse/profile.php" class="flex items-center space-x-2 hover:text-blue-400 transition">
                            <i class="fas fa-user-circle text-2xl"></i>
                            <span class="hidden md:inline"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </a>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'developer'): ?>
                            <a href="/appverse/dashboard.php" class="hidden md:inline-block bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-lg transition">
                                <i class="fas fa-dashboard mr-2"></i>Dashboard
                            </a>
                        <?php endif; ?>
                        <a href="/appverse/logout.php" class="text-red-400 hover:text-red-300 transition">
                            <i class="fas fa-sign-out-alt text-xl"></i>
                        </a>
                    <?php else: ?>
                        <a href="/appverse/login.php" class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-lg transition font-semibold">
                            Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Search Bar (Mobile) -->
            <div class="md:hidden pb-3">
                <form action="/appverse/search.php" method="GET" class="w-full">
                    <div class="relative">
                        <input type="text" name="q" placeholder="Search apps..." 
                               class="w-full bg-dark-bg text-gray-100 rounded-full py-2 px-4 pl-10 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </form>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main class="pb-20 md:pb-8">
