<?php
require_once __DIR__ . '/common/config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user info
$query = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

// Handle profile update
if (isset($_POST['update_profile'])) {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $bio = sanitize($_POST['bio']);
    
    if (empty($full_name) || empty($email)) {
        $error = 'Name and email are required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        // Check if email is taken by another user
        $query = "SELECT id FROM users WHERE email = ? AND id != ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $email, $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if (mysqli_num_rows($result) > 0) {
            $error = 'Email already in use';
        } else {
            // Handle profile picture upload
            $profile_pic = $user['profile_pic'];
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === 0) {
                $allowed = ['jpg', 'jpeg', 'png'];
                $filename = $_FILES['profile_pic']['name'];
                $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                
                if (in_array($ext, $allowed)) {
                    $new_filename = uniqid() . '.' . $ext;
                    $upload_path = PROFILE_PIC_DIR . $new_filename;
                    
                    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $upload_path)) {
                        // Delete old profile pic
                        if ($profile_pic && file_exists(PROFILE_PIC_DIR . $profile_pic)) {
                            unlink(PROFILE_PIC_DIR . $profile_pic);
                        }
                        $profile_pic = $new_filename;
                    }
                }
            }
            
            $query = "UPDATE users SET full_name = ?, email = ?, bio = ?, profile_pic = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ssssi", $full_name, $email, $bio, $profile_pic, $user_id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Profile updated successfully';
                $user['full_name'] = $full_name;
                $user['email'] = $email;
                $user['bio'] = $bio;
                $user['profile_pic'] = $profile_pic;
            } else {
                $error = 'Failed to update profile';
            }
        }
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = 'All password fields are required';
    } elseif (!password_verify($current_password, $user['password'])) {
        $error = 'Current password is incorrect';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } elseif (strlen($new_password) < 6) {
        $error = 'Password must be at least 6 characters';
    } else {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $query = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $hashed_password, $user_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Password changed successfully';
        } else {
            $error = 'Failed to change password';
        }
    }
}

// Handle account deletion
if (isset($_POST['delete_account'])) {
    $confirm = $_POST['confirm_delete'];
    
    if ($confirm === 'DELETE') {
        // Delete user's posts
        $query = "SELECT media_path FROM posts WHERE user_id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        while ($post = mysqli_fetch_assoc($result)) {
            if (file_exists(POST_DIR . $post['media_path'])) {
                unlink(POST_DIR . $post['media_path']);
            }
        }
        
        // Delete profile picture
        if ($user['profile_pic'] && file_exists(PROFILE_PIC_DIR . $user['profile_pic'])) {
            unlink(PROFILE_PIC_DIR . $user['profile_pic']);
        }
        
        // Delete from database
        $query = "DELETE FROM users WHERE id = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        
        session_destroy();
        redirect('login.php');
    } else {
        $error = 'Please type DELETE to confirm account deletion';
    }
}

require_once __DIR__ . '/common/header.php';
?>

<div class="max-w-2xl mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold mb-6">
        <i class="fas fa-cog text-primary mr-2"></i>Settings
    </h1>
    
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

    <!-- Update Profile -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">
            <i class="fas fa-user-edit mr-2"></i>Update Profile
        </h2>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">Full Name</label>
                <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required
                       class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required
                       class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">Bio</label>
                <textarea name="bio" rows="4"
                          class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary resize-none"><?php echo htmlspecialchars($user['bio']); ?></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">Profile Picture</label>
                <?php if ($user['profile_pic']): ?>
                <img src="<?php echo BASE_URL . '/uploads/profile_pics/' . $user['profile_pic']; ?>" 
                     alt="Current profile" 
                     class="w-20 h-20 rounded-full object-cover mb-2">
                <?php endif; ?>
                <input type="file" name="profile_pic" accept=".jpg,.jpeg,.png"
                       class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <button type="submit" name="update_profile"
                    class="w-full bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition duration-200">
                <i class="fas fa-save mr-2"></i>Save Changes
            </button>
        </form>
    </div>

    <!-- Change Password -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">
            <i class="fas fa-key mr-2"></i>Change Password
        </h2>
        
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">Current Password</label>
                <input type="password" name="current_password" required
                       class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">New Password</label>
                <input type="password" name="new_password" required minlength="6"
                       class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">Confirm New Password</label>
                <input type="password" name="confirm_password" required minlength="6"
                       class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <button type="submit" name="change_password"
                    class="w-full bg-blue-500 text-white py-3 rounded-lg font-semibold hover:bg-blue-600 transition">
                <i class="fas fa-lock mr-2"></i>Change Password
            </button>
        </form>
    </div>

    <!-- Logout -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">
            <i class="fas fa-sign-out-alt mr-2"></i>Logout
        </h2>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Sign out of your account</p>
        <a href="<?php echo BASE_URL; ?>/logout.php" 
           class="block w-full bg-gray-500 text-white py-3 rounded-lg font-semibold text-center hover:bg-gray-600 transition">
            <i class="fas fa-sign-out-alt mr-2"></i>Logout
        </a>
    </div>

    <!-- Delete Account -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 border-2 border-red-500">
        <h2 class="text-xl font-bold mb-4 text-red-500">
            <i class="fas fa-exclamation-triangle mr-2"></i>Danger Zone
        </h2>
        <p class="text-gray-600 dark:text-gray-400 mb-4">Once you delete your account, there is no going back. Please be certain.</p>
        
        <form method="POST" onsubmit="return confirm('Are you absolutely sure? This action cannot be undone!');">
            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 mb-2">Type <strong>DELETE</strong> to confirm</label>
                <input type="text" name="confirm_delete" required
                       class="w-full px-4 py-3 rounded-lg bg-gray-100 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 focus:outline-none focus:ring-2 focus:ring-red-500">
            </div>

            <button type="submit" name="delete_account"
                    class="w-full bg-red-500 text-white py-3 rounded-lg font-semibold hover:bg-red-600 transition">
                <i class="fas fa-trash-alt mr-2"></i>Delete Account Permanently
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/common/bottom.php'; ?>
