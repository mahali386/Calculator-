<?php
require_once 'common/config.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

requireLogin();

$user_id = getCurrentUserId();
$user = getUserById($conn, $user_id);
$error = '';
$success = '';

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $username = sanitize($_POST['username']);
    $email = sanitize($_POST['email']);
    $bio = sanitize($_POST['bio']);
    $profile_pic_url = $user['profile_pic_url'];
    
    // Check if username is taken by another user
    if ($username !== $user['username'] && usernameExists($conn, $username)) {
        $error = 'Username already taken';
    } elseif ($email !== $user['email'] && emailExists($conn, $email)) {
        $error = 'Email already taken';
    } else {
        // Handle profile picture upload
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $upload_result = uploadFile($_FILES['profile_pic'], ['image/jpeg', 'image/png', 'image/gif']);
            
            if ($upload_result['success']) {
                $profile_pic_url = $upload_result['filename'];
            } else {
                $error = $upload_result['message'];
            }
        }
        
        if (empty($error)) {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, bio = ?, profile_pic_url = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $username, $email, $bio, $profile_pic_url, $user_id);
            
            if ($stmt->execute()) {
                $success = 'Profile updated successfully!';
                $_SESSION['username'] = $username;
                $user = getUserById($conn, $user_id);
            } else {
                $error = 'Failed to update profile';
            }
        }
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'Please fill in all password fields';
    } elseif (!verifyPassword($current_password, $user['password'])) {
        $error = 'Current password is incorrect';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } elseif (strlen($new_password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } else {
        $hashed_password = hashPassword($new_password);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $hashed_password, $user_id);
        
        if ($stmt->execute()) {
            $success = 'Password changed successfully!';
        } else {
            $error = 'Failed to change password';
        }
    }
}

$page_title = 'Edit Profile';
include 'common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-white mb-2">Edit Profile</h2>
        <p class="text-gray-400">Update your profile information</p>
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
    
    <!-- Profile Information -->
    <div class="echo-card rounded-xl p-6 mb-6">
        <h3 class="text-lg font-semibold text-white mb-4">
            <i class="fas fa-user mr-2"></i>Profile Information
        </h3>
        
        <form method="POST" enctype="multipart/form-data">
            <!-- Profile Picture -->
            <div class="mb-6 text-center">
                <img src="assets/uploads/<?php echo htmlspecialchars($user['profile_pic_url']); ?>" 
                     alt="Profile Picture"
                     id="profile-pic-preview"
                     class="w-24 h-24 rounded-full object-cover mx-auto mb-4 border-4 border-purple-500"
                     onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['username']); ?>&background=667eea&color=fff&size=200'">
                
                <label class="cursor-pointer inline-block bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    <i class="fas fa-camera mr-2"></i>Change Photo
                    <input type="file" 
                           name="profile_pic" 
                           accept="image/*" 
                           class="hidden"
                           onchange="previewImage(this)">
                </label>
            </div>
            
            <!-- Username -->
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    Username
                </label>
                <input type="text" 
                       name="username" 
                       value="<?php echo htmlspecialchars($user['username']); ?>"
                       required
                       class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200">
            </div>
            
            <!-- Email -->
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    Email
                </label>
                <input type="email" 
                       name="email" 
                       value="<?php echo htmlspecialchars($user['email']); ?>"
                       required
                       class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200">
            </div>
            
            <!-- Bio -->
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    Bio
                </label>
                <textarea name="bio" 
                          rows="4" 
                          maxlength="200"
                          class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200 resize-none"
                          placeholder="Tell us about yourself..."><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                <p class="text-xs text-gray-500 mt-1">Max 200 characters</p>
            </div>
            
            <div class="flex space-x-3">
                <button type="submit" 
                        name="update_profile"
                        class="flex-1 btn-primary text-white font-semibold py-3 rounded-lg">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
                <a href="profile.php" 
                   class="px-6 py-3 bg-gray-700 text-gray-300 font-semibold rounded-lg hover:bg-gray-600 transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
    
    <!-- Change Password -->
    <div class="echo-card rounded-xl p-6 mb-6">
        <h3 class="text-lg font-semibold text-white mb-4">
            <i class="fas fa-lock mr-2"></i>Change Password
        </h3>
        
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    Current Password
                </label>
                <input type="password" 
                       name="current_password" 
                       class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200">
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    New Password
                </label>
                <input type="password" 
                       name="new_password" 
                       class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200">
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-300 text-sm font-semibold mb-2">
                    Confirm New Password
                </label>
                <input type="password" 
                       name="confirm_password" 
                       class="w-full px-4 py-3 rounded-lg bg-gray-800 border border-gray-700 focus:border-purple-500 focus:outline-none text-gray-200">
            </div>
            
            <button type="submit" 
                    name="change_password"
                    class="w-full btn-primary text-white font-semibold py-3 rounded-lg">
                <i class="fas fa-key mr-2"></i>Change Password
            </button>
        </form>
    </div>
    
    <!-- Account Actions -->
    <div class="echo-card rounded-xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">
            <i class="fas fa-cog mr-2"></i>Account Settings
        </h3>
        
        <div class="space-y-3">
            <a href="logout.php" 
               class="block w-full text-center bg-gray-700 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
            
            <button class="block w-full text-center bg-red-900 hover:bg-red-800 text-red-200 font-semibold py-3 rounded-lg transition"
                    onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
                <i class="fas fa-trash mr-2"></i>Delete Account
            </button>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile-pic-preview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'common/bottom_nav.php'; ?>
