<?php
if (!isset($page_title)) {
    $page_title = 'FireBattle Rewards';
}

$current_page = basename($_SERVER['PHP_SELF']);
$user_balance = 0;

if (is_logged_in()) {
    $user_balance = get_wallet_balance($pdo, get_user_id());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#0a0a0a">
    <title><?php echo htmlspecialchars($page_title); ?> - FireBattle Rewards</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/style.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#ff6b35',
                        secondary: '#f7931e',
                        dark: '#0a0a0a',
                        'dark-light': '#1a1a1a',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark text-white">

<!-- Flash Messages -->
<?php
$flash = get_flash();
if ($flash):
?>
<div id="flashMessage" class="fixed top-4 left-4 right-4 z-50 p-4 rounded-lg shadow-lg fade-in <?php echo $flash['type'] === 'success' ? 'bg-green-600' : 'bg-red-600'; ?>">
    <div class="flex items-center justify-between">
        <span><?php echo htmlspecialchars($flash['message']); ?></span>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-4">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>
<?php endif; ?>

<!-- Top Header -->
<header class="bg-dark-light border-b border-gray-800 sticky top-0 z-40">
    <div class="container mx-auto px-4 py-3">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <a href="/index.php" class="flex items-center space-x-2">
                <div class="w-10 h-10 gradient-orange rounded-lg flex items-center justify-center">
                    <i class="fas fa-fire text-white text-xl"></i>
                </div>
                <span class="text-xl font-bold hidden sm:inline">FireBattle</span>
            </a>
            
            <?php if (is_logged_in()): ?>
            <!-- User Actions -->
            <div class="flex items-center space-x-4">
                <!-- Wallet Balance -->
                <a href="/wallet.php" class="flex items-center space-x-2 bg-gray-800 px-3 py-2 rounded-lg hover:bg-gray-700 transition">
                    <i class="fas fa-coins text-yellow-500"></i>
                    <span class="font-semibold"><?php echo number_format($user_balance); ?></span>
                </a>
                
                <!-- Notifications -->
                <a href="/notifications.php" class="relative">
                    <i class="fas fa-bell text-xl text-gray-400 hover:text-white transition"></i>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
                </a>
                
                <!-- Profile -->
                <a href="/profile.php">
                    <i class="fas fa-user-circle text-2xl text-gray-400 hover:text-white transition"></i>
                </a>
            </div>
            <?php else: ?>
            <!-- Login Button -->
            <a href="/login.php" class="btn-primary px-6 py-2 rounded-lg font-semibold">
                Login
            </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- Main Content -->
<main class="pb-20">
