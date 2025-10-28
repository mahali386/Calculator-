<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF'], '.php');
$is_logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>EchoSphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="assets/js/custom.js" defer></script>
    <style>
        body {
            background: #0f172a;
            color: #e2e8f0;
            padding-bottom: 80px;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass-effect {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(148, 163, 184, 0.1);
        }
        .echo-card {
            background: #1e293b;
            border: 1px solid #334155;
            transition: all 0.3s ease;
        }
        .echo-card:hover {
            border-color: #667eea;
            transform: translateY(-2px);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body class="font-sans">
    <?php if ($is_logged_in): ?>
    <header class="fixed top-0 left-0 right-0 z-50 glass-effect">
        <div class="max-w-7xl mx-auto px-4 py-3">
            <div class="flex items-center justify-between">
                <a href="index.php" class="flex items-center space-x-2">
                    <i class="fas fa-broadcast-tower text-2xl text-purple-500"></i>
                    <span class="text-xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">EchoSphere</span>
                </a>
                
                <div class="flex items-center space-x-4">
                    <a href="search.php" class="text-gray-400 hover:text-purple-400 transition">
                        <i class="fas fa-search text-xl"></i>
                    </a>
                    <a href="notifications.php" class="text-gray-400 hover:text-purple-400 transition relative">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
                    </a>
                </div>
            </div>
        </div>
    </header>
    <div class="h-16"></div>
    <?php endif; ?>
