<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'pixconnect_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
mysqli_set_charset($conn, "utf8mb4");

$success = '';
$error = '';

// Handle user actions
if (isset($_POST['suspend_user'])) {
    $user_id = (int)$_POST['user_id'];
    $query = "UPDATE users SET status = 'suspended' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    if (mysqli_stmt_execute($stmt)) {
        $success = 'User suspended successfully';
    }
}

if (isset($_POST['activate_user'])) {
    $user_id = (int)$_POST['user_id'];
    $query = "UPDATE users SET status = 'active' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    if (mysqli_stmt_execute($stmt)) {
        $success = 'User activated successfully';
    }
}

if (isset($_POST['delete_user'])) {
    $user_id = (int)$_POST['user_id'];
    $query = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    if (mysqli_stmt_execute($stmt)) {
        $success = 'User deleted successfully';
    }
}

// Get all users
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where = $search ? "WHERE username LIKE '%$search%' OR email LIKE '%$search%' OR full_name LIKE '%$search%'" : '';

$query = "SELECT u.*, 
          (SELECT COUNT(*) FROM posts WHERE user_id = u.id) as posts_count,
          (SELECT COUNT(*) FROM followers WHERE following_id = u.id) as followers_count
          FROM users u
          $where
          ORDER BY u.created_at DESC";
$users = mysqli_query($conn, $query);

$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : 'dark';
?>
<!DOCTYPE html>
<html lang="en" class="<?php echo $theme === 'dark' ? 'dark' : ''; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#8B5CF6',
                        secondary: '#EC4899',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <nav class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-3">
                    <a href="index.php" class="flex items-center space-x-3">
                        <i class="fas fa-shield-alt text-2xl text-primary"></i>
                        <span class="text-xl font-bold">Admin Panel</span>
                    </a>
                </div>
                <a href="logout.php" class="text-red-500 hover:text-red-600">
                    <i class="fas fa-sign-out-alt text-xl"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold">
                <i class="fas fa-users text-primary mr-2"></i>Manage Users
            </h1>
            <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
            </a>
        </div>

        <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
        </div>
        <?php endif; ?>

        <!-- Search -->
        <form method="GET" class="mb-6">
            <div class="flex gap-2">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" 
                       placeholder="Search users..." 
                       class="flex-1 px-4 py-2 rounded-lg bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary">
                <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-opacity-90">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>

        <!-- Users Table -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-center">Posts</th>
                        <th class="px-4 py-3 text-center">Followers</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = mysqli_fetch_assoc($users)): ?>
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-3">
                                <?php if ($user['profile_pic']): ?>
                                <img src="../uploads/profile_pics/<?php echo $user['profile_pic']; ?>" 
                                     class="w-10 h-10 rounded-full object-cover">
                                <?php else: ?>
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white font-bold">
                                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                </div>
                                <?php endif; ?>
                                <div>
                                    <p class="font-semibold"><?php echo htmlspecialchars($user['username']); ?></p>
                                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($user['full_name']); ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3"><?php echo htmlspecialchars($user['email']); ?></td>
                        <td class="px-4 py-3 text-center"><?php echo $user['posts_count']; ?></td>
                        <td class="px-4 py-3 text-center"><?php echo $user['followers_count']; ?></td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-3 py-1 rounded-full text-sm <?php echo $user['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center space-x-2">
                                <a href="../profile.php?id=<?php echo $user['id']; ?>" target="_blank" 
                                   class="text-blue-500 hover:text-blue-600" title="View Profile">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <?php if ($user['status'] === 'active'): ?>
                                <form method="POST" class="inline" onsubmit="return confirm('Suspend this user?');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="suspend_user" class="text-orange-500 hover:text-orange-600" title="Suspend">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                <form method="POST" class="inline">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="activate_user" class="text-green-500 hover:text-green-600" title="Activate">
                                        <i class="fas fa-check-circle"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" class="inline" onsubmit="return confirm('Delete this user permanently?');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user" class="text-red-500 hover:text-red-600" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
