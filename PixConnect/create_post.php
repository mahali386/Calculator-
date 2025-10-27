<?php
require_once __DIR__ . '/common/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle post creation
if (isset($_POST['create_post'])) {
    $caption = sanitize($_POST['caption']);
    
    // Validate caption length
    if (strlen($caption) > 2200) {
        $error = 'Caption must be 2200 characters or less';
    } elseif (!isset($_FILES['media']) || $_FILES['media']['error'] === 4) {
        $error = 'Please upload an image or video';
    } else {
        $allowed_images = ['jpg', 'jpeg', 'png'];
        $allowed_videos = ['mp4'];
        $filename = $_FILES['media']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed_images)) {
            $media_type = 'image';
        } elseif (in_array($ext, $allowed_videos)) {
            $media_type = 'video';
        } else {
            $error = 'Only JPG, PNG, and MP4 files are allowed';
        }
        
        if (empty($error)) {
            $new_filename = uniqid() . '.' . $ext;
            $upload_path = POST_DIR . $new_filename;
            
            if (move_uploaded_file($_FILES['media']['tmp_name'], $upload_path)) {
                $query = "INSERT INTO posts (user_id, caption, media_path, media_type, created_at, likes_count, comments_count, status) VALUES (?, ?, ?, ?, NOW(), 0, 0, 'active')";
                $stmt = mysqli_prepare($conn, $query);
                mysqli_stmt_bind_param($stmt, "isss", $user_id, $caption, $new_filename, $media_type);
                
                if (mysqli_stmt_execute($stmt)) {
                    $success = 'Post created successfully!';
                    header("refresh:1;url=" . BASE_URL . "/index.php");
                } else {
                    $error = 'Failed to create post';
                }
            } else {
                $error = 'Failed to upload file';
            }
        }
    }
}

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold mb-6">
            <i class="fas fa-plus-circle text-primary mr-2"></i>Create New Post
        </h2>
        
        <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
            <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
        </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
            <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
        </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-300 mb-2 font-semibold">
                    <i class="fas fa-image mr-2"></i>Upload Image or Video
                </label>
                <input type="file" name="media" accept=".jpg,.jpeg,.png,.mp4" required
                       class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary text-gray-900 dark:text-white">
                <p class="text-sm text-gray-500 mt-2">Supported formats: JPG, PNG, MP4</p>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-300 mb-2 font-semibold">
                    <i class="fas fa-pen mr-2"></i>Caption
                </label>
                <textarea name="caption" rows="5" maxlength="2200"
                          class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary text-gray-900 dark:text-white resize-none"
                          placeholder="Write a caption... (max 2200 characters)"></textarea>
                <p class="text-sm text-gray-500 mt-2">Add hashtags to reach more people</p>
            </div>

            <div class="flex space-x-4">
                <button type="submit" name="create_post"
                        class="flex-1 bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition duration-200">
                    <i class="fas fa-paper-plane mr-2"></i>Post
                </button>
                <a href="<?php echo BASE_URL; ?>/index.php"
                   class="flex-1 bg-gray-300 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 rounded-lg font-semibold text-center hover:bg-gray-400 dark:hover:bg-gray-600 transition">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>
