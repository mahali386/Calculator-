<?php
require_once __DIR__ . '/../common/db.php';

// Redirect if already logged in
if (is_admin_logged_in()) {
    redirect('index.php');
}

$error = '';

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $username;
                redirect('index.php');
            } else {
                $error = 'Invalid username or password';
            }
        } else {
            $error = 'Invalid username or password';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Login - AppVerse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0f172a',
                            card: '#1e293b',
                            hover: '#334155',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark-bg text-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo -->
        <div class="text-center mb-8">
            <i class="fas fa-shield-alt text-5xl text-red-500 mb-4"></i>
            <h1 class="text-3xl font-bold">Admin Panel</h1>
            <p class="text-gray-400 mt-2">AppVerse Administration</p>
        </div>
        
        <!-- Login Form -->
        <div class="bg-dark-card rounded-lg shadow-xl p-8 border border-gray-700">
            <h2 class="text-2xl font-bold mb-6">Login</h2>
            
            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500 text-red-500 rounded-lg p-4 mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Username</label>
                    <input type="text" name="username" required 
                           class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-red-500 border border-gray-700">
                </div>
                
                <div>
                    <label class="block text-sm font-medium mb-2">Password</label>
                    <input type="password" name="password" required 
                           class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-red-500 border border-gray-700">
                </div>
                
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-lg transition">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>
            </form>
        </div>
        
        <p class="text-center text-gray-400 text-sm mt-6">
            <a href="/appverse/index.php" class="hover:text-blue-400 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Site
            </a>
        </p>
    </div>
    
    <script src="/appverse/assets/js/main.js"></script>
</body>
</html>
