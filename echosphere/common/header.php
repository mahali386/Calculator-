<?php
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = null;
if (isLoggedIn()) {
    $currentUser = getUserById(getCurrentUserId());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>EchoSphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            padding-bottom: 80px;
        }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <header class="bg-gray-800 border-b border-gray-700 fixed top-0 left-0 right-0 z-50">
        <div class="max-w-2xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="/index.php" class="text-2xl font-bold text-purple-500">
                <i class="fas fa-wave-square mr-2"></i>EchoSphere
            </a>
            
            <div class="flex items-center space-x-4">
                <a href="/search.php" class="text-gray-400 hover:text-white transition">
                    <i class="fas fa-search text-xl"></i>
                </a>
                <a href="/notifications.php" class="text-gray-400 hover:text-white transition relative">
                    <i class="fas fa-bell text-xl"></i>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">3</span>
                </a>
            </div>
        </div>
    </header>
    
    <div class="pt-16">
