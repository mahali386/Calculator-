<?php
require_once 'common/config.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = getCurrentUserId();
$error = '';
$success = '';

// Handle Echo Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_echo'])) {
    $content_text = sanitize($_POST['content_text']);
    $is_silent = isset($_POST['is_silent']) ? 1 : 0;
    $content_type = 'text';
    $content_url = null;
    
    // Handle file upload
    if (isset($_FILES['content_file']) && $_FILES['content_file']['error'] === UPLOAD_ERR_OK) {
        $file_type = $_FILES['content_file']['type'];
        
        if (strpos($file_type, 'image') !== false) {
            $content_type = 'image';
        } elseif (strpos($file_type, 'video') !== false) {
            $content_type = 'video';
        }
        
        $upload_result = uploadFile($_FILES['content_file']);
        
        if ($upload_result['success']) {
            $content_url = $upload_result['filename'];
        } else {
            $error = $upload_result['message'];
        }
    }
    
    if (empty($error)) {
        if (empty($content_text) && empty($content_url)) {
            $error = 'Please add some content to your echo';
        } else {
            $stmt = $conn->prepare("INSERT INTO echoes (user_id, content_type, content_text, content_url, is_silent) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isssi", $user_id, $content_type, $content_text, $content_url, $is_silent);
            
            if ($stmt->execute()) {
                $success = 'Echo created successfully!';
                header("Location: index.php");
                exit();
            } else {
                $error = 'Failed to create echo. Please try again.';
            }
        }
    }
}

$page_title = 'Create Echo';
include 'common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white mb-2">Create Echo</h2>
        <p class="text-gray-400">Share your thoughts with the world</p>
    </div>
    
    <?php if ($error): ?>
    <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded-lg mb-4">
        <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <?php if ($success): ?>
    <div class="bg-green-900 border border-green-700 text-green-200 px-4 py-3 rounded-lg mb-4">
        <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
    </div>
    <?php endif; ?>
    
    <div class="echo-card rounded-xl p-6">
        <form method="POST" enctype="multipart/form-data">
            <!-- Text Content -->
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    <i class="fas fa-pen mr-2"></i>What's on your mind?
                </label>
                <textarea name="content_text" 
                          id="content_text"
                          rows="6" 
                          maxlength="500"
                          class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200 resize-none"
                          placeholder="Share your thoughts..."
                          onkeyup="updateCharCount(this, 'char-count', 500)"></textarea>
                <p id="char-count" class="text-xs text-gray-500 mt-1">500 characters remaining</p>
            </div>
            
            <!-- File Upload -->
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    <i class="fas fa-image mr-2"></i>Add Media (Optional)
                </label>
                <div class="flex items-center space-x-4">
                    <label class="flex-1 cursor-pointer">
                        <div class="border-2 border-dashed border-gray-700 rounded-lg p-4 text-center hover:border-purple-500 transition">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-500 mb-2"></i>
                            <p class="text-sm text-gray-400">Click to upload image or video</p>
                            <p class="text-xs text-gray-600 mt-1">Max size: 10MB</p>
                        </div>
                        <input type="file" 
                               name="content_file" 
                               accept="image/*,video/*" 
                               class="hidden"
                               onchange="previewImage(this)">
                    </label>
                </div>
                <img id="image-preview" class="hidden mt-4 rounded-lg max-h-64 object-cover">
            </div>
            
            <!-- Voice to Post AI (Mock) -->
            <div class="mb-4 p-4 bg-gradient-to-r from-purple-900 to-pink-900 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-white font-semibold mb-1">
                            <i class="fas fa-microphone mr-2"></i>Voice-to-Post AI
                        </h3>
                        <p class="text-xs text-gray-300">Record voice and let AI create your post</p>
                    </div>
                    <button type="button" 
                            onclick="alert('Voice recording feature coming soon! AI will transcribe and generate captions.')"
                            class="bg-white text-purple-600 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition">
                        <i class="fas fa-microphone"></i> Record
                    </button>
                </div>
            </div>
            
            <!-- Silent Echo Option -->
            <div class="mb-6">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_silent" class="w-5 h-5 text-purple-600 bg-gray-800 border-gray-700 rounded focus:ring-purple-500">
                    <div>
                        <span class="text-gray-300 font-semibold">
                            <i class="fas fa-eye-slash mr-2"></i>Silent Echo
                        </span>
                        <p class="text-xs text-gray-500">Post anonymously without showing your identity</p>
                    </div>
                </label>
            </div>
            
            <!-- Submit Button -->
            <div class="flex space-x-3">
                <button type="submit" 
                        name="create_echo"
                        class="flex-1 btn-primary text-white font-semibold py-3 rounded-lg hover:opacity-90 transition">
                    <i class="fas fa-paper-plane mr-2"></i>Publish Echo
                </button>
                <a href="index.php" 
                   class="px-6 py-3 bg-gray-700 text-gray-300 font-semibold rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
    
    <!-- Tips Section -->
    <div class="mt-6 p-4 bg-gray-800 rounded-lg border border-gray-700">
        <h3 class="text-white font-semibold mb-2">
            <i class="fas fa-lightbulb text-yellow-400 mr-2"></i>Tips for Great Echoes
        </h3>
        <ul class="text-sm text-gray-400 space-y-1">
            <li><i class="fas fa-check text-green-500 mr-2"></i>Be authentic and genuine</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i>Use hashtags to reach more people</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i>Add media to make your echo stand out</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i>Engage with your audience</li>
        </ul>
    </div>
</div>

<?php include 'common/bottom_nav.php'; ?>
