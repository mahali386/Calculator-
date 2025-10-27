<?php
require_once __DIR__ . '/common/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Mark all as read
if (isset($_POST['mark_all_read'])) {
    $query = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Mark single as read
if (isset($_POST['mark_read'])) {
    $notif_id = (int)$_POST['notif_id'];
    $query = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "ii", $notif_id, $user_id);
    mysqli_stmt_execute($stmt);
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get notifications
$query = "SELECT n.*, u.username, u.profile_pic FROM notifications n
          JOIN users u ON n.from_user_id = u.id
          WHERE n.user_id = ?
          ORDER BY n.created_at DESC
          LIMIT 50";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$notifications = mysqli_stmt_get_result($stmt);

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">
            <i class="fas fa-bell text-primary mr-2"></i>Notifications
        </h1>
        
        <?php if (mysqli_num_rows($notifications) > 0): ?>
        <form method="POST">
            <button type="submit" name="mark_all_read" 
                    class="text-primary hover:underline">
                <i class="fas fa-check-double mr-1"></i>Mark all as read
            </button>
        </form>
        <?php endif; ?>
    </div>

    <?php if (mysqli_num_rows($notifications) === 0): ?>
    <!-- Empty State -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-bell-slash text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold mb-2">No Notifications</h3>
        <p class="text-gray-600 dark:text-gray-400">You're all caught up! Check back later for updates</p>
    </div>
    <?php else: ?>
    
    <!-- Notifications List -->
    <div class="space-y-2">
        <?php while ($notif = mysqli_fetch_assoc($notifications)): ?>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 flex items-center space-x-4 <?php echo $notif['is_read'] == 0 ? 'border-l-4 border-primary' : ''; ?>">
            <a href="<?php echo BASE_URL; ?>/profile.php?id=<?php echo $notif['from_user_id']; ?>">
                <?php if ($notif['profile_pic']): ?>
                <img src="<?php echo BASE_URL . '/uploads/profile_pics/' . $notif['profile_pic']; ?>" 
                     alt="<?php echo htmlspecialchars($notif['username']); ?>" 
                     class="w-12 h-12 rounded-full object-cover">
                <?php else: ?>
                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-primary to-secondary flex items-center justify-center text-white font-bold">
                    <?php echo strtoupper(substr($notif['username'], 0, 1)); ?>
                </div>
                <?php endif; ?>
            </a>
            
            <div class="flex-1">
                <p>
                    <a href="<?php echo BASE_URL; ?>/profile.php?id=<?php echo $notif['from_user_id']; ?>" 
                       class="font-semibold hover:underline">
                        <?php echo htmlspecialchars($notif['username']); ?>
                    </a>
                    <span class="text-gray-600 dark:text-gray-400"> <?php echo htmlspecialchars($notif['message']); ?></span>
                </p>
                <p class="text-sm text-gray-500 mt-1"><?php echo timeAgo($notif['created_at']); ?></p>
            </div>
            
            <!-- Notification Icon -->
            <div class="text-2xl">
                <?php if ($notif['type'] === 'like'): ?>
                <i class="fas fa-heart text-red-500"></i>
                <?php elseif ($notif['type'] === 'comment'): ?>
                <i class="fas fa-comment text-blue-500"></i>
                <?php elseif ($notif['type'] === 'follow'): ?>
                <i class="fas fa-user-plus text-green-500"></i>
                <?php endif; ?>
            </div>
            
            <?php if ($notif['is_read'] == 0): ?>
            <form method="POST">
                <input type="hidden" name="notif_id" value="<?php echo $notif['id']; ?>">
                <button type="submit" name="mark_read" 
                        class="text-gray-400 hover:text-primary transition">
                    <i class="fas fa-check"></i>
                </button>
            </form>
            <?php endif; ?>
        </div>
        <?php endwhile; ?>
    </div>
    
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>
