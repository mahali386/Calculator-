<?php
$pageTitle = 'Edit Profile';
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$currentUserId = getCurrentUserId();
$user = getUserById($currentUserId);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bio = sanitizeInput($_POST['bio']);
    $profilePicUrl = $user['profile_pic_url'];
    
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $uploadedUrl = uploadFile($_FILES['profile_pic']);
        if ($uploadedUrl) {
            $profilePicUrl = $uploadedUrl;
        }
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE users SET bio = ?, profile_pic_url = ? WHERE id = ?");
    $stmt->bind_param("ssi", $bio, $profilePicUrl, $currentUserId);
    
    if ($stmt->execute()) {
        $success = 'Profile updated successfully!';
        $user = getUserById($currentUserId);
    } else {
        $error = 'Failed to update profile';
    }
    
    $stmt->close();
    $conn->close();
}

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="bg-gray-800 rounded-lg p-6">
        <h2 class="text-2xl font-bold mb-6">Edit Profile</h2>
        
        <?php if ($error): ?>
            <div class="bg-red-500 bg-opacity-20 border border-red-500 text-red-500 rounded-lg p-3 mb-4 text-sm">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="bg-green-500 bg-opacity-20 border border-green-500 text-green-500 rounded-lg p-3 mb-4 text-sm">
                <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-6 text-center">
                <img src="<?php echo htmlspecialchars($user['profile_pic_url']); ?>" alt="Profile" class="w-24 h-24 rounded-full bg-gray-700 mx-auto mb-3">
                <label class="inline-block bg-gray-700 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg cursor-pointer transition">
                    <i class="fas fa-camera mr-2"></i>Change Photo
                    <input type="file" name="profile_pic" accept="image/*" class="hidden">
                </label>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">Username</label>
                <input type="text" value="<?php echo htmlspecialchars($user['username']); ?>" disabled class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-gray-400 cursor-not-allowed">
                <p class="text-xs text-gray-400 mt-1">Username cannot be changed</p>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium mb-2">Bio</label>
                <textarea name="bio" rows="4" placeholder="Tell us about yourself..." class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition resize-none"><?php echo htmlspecialchars($user['bio']); ?></textarea>
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg transition">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
                <a href="/profile.php" class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition text-center">
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom_nav.php'; ?>
