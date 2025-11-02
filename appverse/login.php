<?php
require_once __DIR__ . '/common/db.php';

// Redirect if already logged in
if (is_logged_in()) {
    if (is_developer()) {
        redirect('dashboard.php');
    } else {
        redirect('index.php');
    }
}

$error = '';
$success = '';

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                if ($user['role'] === 'developer') {
                    redirect('dashboard.php');
                } else {
                    redirect('index.php');
                }
            } else {
                $error = 'Invalid email or password';
            }
        } else {
            $error = 'Invalid email or password';
        }
        $stmt->close();
    }
}

// Handle Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = sanitize_input($_POST['username']);
    $email = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $role = sanitize_input($_POST['role']);
    
    if (empty($username) || empty($email) || empty($password) || empty($role)) {
        $error = 'Please fill in all fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif (!in_array($role, ['user', 'developer'])) {
        $error = 'Invalid account type';
    } else {
        // Check if username or email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Username or email already exists';
        } else {
            // Insert new user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);
            
            if ($stmt->execute()) {
                $success = 'Registration successful! Please login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
        $stmt->close();
    }
}

$page_title = 'Login';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo $page_title . ' - ' . SITE_NAME; ?></title>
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
            <a href="index.php" class="inline-flex items-center space-x-2">
                <i class="fas fa-cube text-5xl text-blue-500"></i>
                <span class="text-3xl font-bold bg-gradient-to-r from-blue-500 to-purple-600 bg-clip-text text-transparent">AppVerse</span>
            </a>
        </div>
        
        <!-- Tab Container -->
        <div class="bg-dark-card rounded-lg shadow-xl overflow-hidden border border-gray-700">
            <!-- Tabs -->
            <div class="flex border-b border-gray-700">
                <button onclick="switchTab('login')" data-tab="login" class="flex-1 py-4 text-center font-semibold border-b-2 border-blue-500 text-blue-500 transition">
                    Login
                </button>
                <button onclick="switchTab('register')" data-tab="register" class="flex-1 py-4 text-center font-semibold border-b-2 border-transparent text-gray-400 hover:text-gray-300 transition">
                    Register
                </button>
            </div>
            
            <!-- Messages -->
            <?php if ($error): ?>
                <div class="m-6 mb-0 bg-red-500/10 border border-red-500 text-red-500 rounded-lg p-4">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="m-6 mb-0 bg-green-500/10 border border-green-500 text-green-500 rounded-lg p-4">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <div data-tab-content="login" class="p-6">
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" required 
                               class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Password</label>
                        <input type="password" name="password" required 
                               class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                    </div>
                    
                    <button type="submit" name="login" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </button>
                </form>
            </div>
            
            <!-- Register Form -->
            <div data-tab-content="register" class="p-6 hidden">
                <form method="POST" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Username</label>
                        <input type="text" name="username" required 
                               class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" required 
                               class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Password</label>
                        <input type="password" name="password" required minlength="6"
                               class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Account Type</label>
                        <select name="role" required 
                                class="w-full bg-dark-bg text-gray-100 rounded-lg py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 border border-gray-700">
                            <option value="user">User</option>
                            <option value="developer">Developer</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="register" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                        <i class="fas fa-user-plus mr-2"></i>Register
                    </button>
                </form>
            </div>
        </div>
        
        <p class="text-center text-gray-400 text-sm mt-6">
            <a href="index.php" class="hover:text-blue-400 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to Home
            </a>
        </p>
    </div>
    
    <script src="/appverse/assets/js/main.js"></script>
</body>
</html>
