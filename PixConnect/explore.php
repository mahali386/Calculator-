<?php
require_once __DIR__ . '/common/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$per_page = 21;
$offset = ($page - 1) * $per_page;

// Build query based on filter
$where_clause = "WHERE p.status = 'active'";
if ($filter === 'photos') {
    $where_clause .= " AND p.media_type = 'image'";
} elseif ($filter === 'videos') {
    $where_clause .= " AND p.media_type = 'video'";
}

$order_by = $filter === 'trending' ? "ORDER BY p.likes_count DESC, p.created_at DESC" : "ORDER BY p.created_at DESC";

// Get posts
$query = "SELECT p.*, u.username, u.profile_pic FROM posts p
          JOIN users u ON p.user_id = u.id
          $where_clause
          $order_by
          LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $per_page, $offset);
mysqli_stmt_execute($stmt);
$posts = mysqli_stmt_get_result($stmt);

// Get total count
$query = "SELECT COUNT(*) as total FROM posts p $where_clause";
$result = mysqli_query($conn, $query);
$total_row = mysqli_fetch_assoc($result);
$total_posts = $total_row['total'];
$total_pages = ceil($total_posts / $per_page);

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-6">
    <!-- Page Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold mb-4">
            <i class="fas fa-compass text-primary mr-2"></i>Explore
        </h1>
        
        <!-- Filter Buttons -->
        <div class="flex flex-wrap gap-2">
            <a href="?filter=all" 
               class="px-4 py-2 rounded-lg <?php echo $filter === 'all' ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700'; ?> transition">
                <i class="fas fa-th mr-2"></i>All
            </a>
            <a href="?filter=trending" 
               class="px-4 py-2 rounded-lg <?php echo $filter === 'trending' ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700'; ?> transition">
                <i class="fas fa-fire mr-2"></i>Trending
            </a>
            <a href="?filter=photos" 
               class="px-4 py-2 rounded-lg <?php echo $filter === 'photos' ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700'; ?> transition">
                <i class="fas fa-image mr-2"></i>Photos
            </a>
            <a href="?filter=videos" 
               class="px-4 py-2 rounded-lg <?php echo $filter === 'videos' ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700'; ?> transition">
                <i class="fas fa-video mr-2"></i>Videos
            </a>
        </div>
    </div>

    <?php if (mysqli_num_rows($posts) === 0): ?>
    <!-- Empty State -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-search text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold mb-2">No Posts Found</h3>
        <p class="text-gray-600 dark:text-gray-400">Try changing your filter or check back later</p>
    </div>
    <?php else: ?>
    
    <!-- Posts Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 md:gap-4 mb-6">
        <?php while ($post = mysqli_fetch_assoc($posts)): ?>
        <a href="<?php echo BASE_URL; ?>/post.php?id=<?php echo $post['id']; ?>" 
           class="relative aspect-square bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden group">
            <?php if ($post['media_type'] === 'image'): ?>
            <img src="<?php echo BASE_URL . '/uploads/posts/' . $post['media_path']; ?>" 
                 alt="Post" 
                 class="w-full h-full object-cover">
            <?php elseif ($post['media_type'] === 'video'): ?>
            <video class="w-full h-full object-cover">
                <source src="<?php echo BASE_URL . '/uploads/posts/' . $post['media_path']; ?>" type="video/mp4">
            </video>
            <div class="absolute top-2 right-2">
                <i class="fas fa-play-circle text-white text-2xl drop-shadow-lg"></i>
            </div>
            <?php endif; ?>
            
            <!-- Hover Overlay -->
            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center space-x-6 text-white">
                <div class="flex items-center">
                    <i class="fas fa-heart mr-2"></i>
                    <span><?php echo $post['likes_count']; ?></span>
                </div>
                <div class="flex items-center">
                    <i class="fas fa-comment mr-2"></i>
                    <span><?php echo $post['comments_count']; ?></span>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="flex justify-center space-x-2">
        <?php if ($page > 1): ?>
        <a href="?filter=<?php echo $filter; ?>&page=<?php echo $page - 1; ?>" 
           class="bg-white dark:bg-gray-800 px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
            <i class="fas fa-chevron-left"></i>
        </a>
        <?php endif; ?>
        
        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
        <a href="?filter=<?php echo $filter; ?>&page=<?php echo $i; ?>" 
           class="px-4 py-2 rounded-lg <?php echo $i === $page ? 'bg-primary text-white' : 'bg-white dark:bg-gray-800 hover:bg-gray-100 dark:hover:bg-gray-700'; ?>">
            <?php echo $i; ?>
        </a>
        <?php endfor; ?>
        
        <?php if ($page < $total_pages): ?>
        <a href="?filter=<?php echo $filter; ?>&page=<?php echo $page + 1; ?>" 
           class="bg-white dark:bg-gray-800 px-4 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
            <i class="fas fa-chevron-right"></i>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>
