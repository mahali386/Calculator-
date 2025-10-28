<?php
$pageTitle = 'Create Echo';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contentText = sanitizeInput($_POST['content_text']);
    $isSilent = isset($_POST['is_silent']) ? 1 : 0;
    $contentType = 'text';
    $contentUrl = null;
    
    if (isset($_FILES['content_file']) && $_FILES['content_file']['error'] === UPLOAD_ERR_OK) {
        $fileExtension = strtolower(pathinfo($_FILES['content_file']['name'], PATHINFO_EXTENSION));
        
        if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif'])) {
            $contentType = 'image';
        } elseif (in_array($fileExtension, ['mp4', 'webm'])) {
            $contentType = 'video';
        } elseif (in_array($fileExtension, ['mp3', 'wav'])) {
            $contentType = 'voice';
        }
        
        $contentUrl = uploadFile($_FILES['content_file']);
        
        if (!$contentUrl) {
            $error = 'Failed to upload file';
        }
    }
    
    if (!$error) {
        if (empty($contentText) && empty($contentUrl)) {
            $error = 'Please add some content to your echo';
        } else {
            $echoId = createEcho(getCurrentUserId(), $contentType, $contentText, $contentUrl, $isSilent);
            
            if ($echoId) {
                header('Location: /index.php');
                exit();
            } else {
                $error = 'Failed to create echo';
            }
        }
    }
}

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="bg-gray-800 rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6">Create New Echo</h2>
        
        <?php if ($error): ?>
            <div class="bg-red-500 bg-opacity-20 border border-red-500 text-red-500 rounded-lg p-3 mb-4 text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <textarea name="content_text" rows="6" placeholder="What's on your mind?" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition resize-none"></textarea>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    <i class="fas fa-image mr-2"></i>Add Media (Image/Video/Audio)
                </label>
                <input type="file" name="content_file" accept="image/*,video/*,audio/*" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-purple-600 file:text-white file:cursor-pointer hover:file:bg-purple-700">
            </div>
            
            <div class="mb-6">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_silent" class="w-5 h-5 bg-gray-700 border-gray-600 rounded focus:ring-purple-500">
                    <span class="text-sm">
                        <i class="fas fa-eye-slash mr-2"></i>Make this a Silent Echo
                        <span class="block text-xs text-gray-400 mt-1">Only your followers can see this</span>
                    </span>
                </label>
            </div>
            
            <div class="bg-gray-700 rounded-lg p-4 mb-6">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium">
                        <i class="fas fa-microphone mr-2"></i>Voice-to-Post AI
                    </span>
                    <span class="text-xs bg-purple-600 px-2 py-1 rounded">Beta</span>
                </div>
                <p class="text-xs text-gray-400 mb-3">Record your voice and let AI generate text, captions, and hashtags</p>
                <button type="button" onclick="alert('Voice recording feature coming soon!')" class="w-full bg-gray-600 hover:bg-gray-500 text-white font-semibold py-2 rounded-lg transition">
                    <i class="fas fa-microphone mr-2"></i>Start Recording
                </button>
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg transition">
                    <i class="fas fa-paper-plane mr-2"></i>Publish Echo
                </button>
                <a href="/index.php" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition text-center">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom_nav.php'; ?>
