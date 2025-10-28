<aside class="w-64 bg-gray-800 min-h-screen p-6">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-purple-500">
            <i class="fas fa-shield-alt mr-2"></i>Admin
        </h2>
    </div>
    
    <nav class="space-y-2">
        <a href="/admin/index.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'bg-gray-700' : ''; ?>">
            <i class="fas fa-home"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="/admin/manage_users.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'manage_users.php' ? 'bg-gray-700' : ''; ?>">
            <i class="fas fa-users"></i>
            <span>Manage Users</span>
        </a>
        
        <a href="/admin/manage_echoes.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'manage_echoes.php' ? 'bg-gray-700' : ''; ?>">
            <i class="fas fa-wave-square"></i>
            <span>Manage Echoes</span>
        </a>
        
        <a href="/admin/manage_reports.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'manage_reports.php' ? 'bg-gray-700' : ''; ?>">
            <i class="fas fa-flag"></i>
            <span>Manage Reports</span>
        </a>
        
        <a href="/admin/settings.php" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-gray-700 transition <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-gray-700' : ''; ?>">
            <i class="fas fa-cog"></i>
            <span>Settings</span>
        </a>
    </nav>
</aside>
