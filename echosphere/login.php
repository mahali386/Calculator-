<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: /index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['signup'])) {
        $username = sanitizeInput($_POST['username']);
        $email = sanitizeInput($_POST['email']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];
        
        if (empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
            $error = 'All fields are required';
        } elseif (!validateEmail($email)) {
            $error = 'Invalid email address';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters';
        } else {
            $existingUser = getUserByUsernameOrEmail($username);
            if ($existingUser) {
                $error = 'Username already exists';
            } else {
                $userId = createUser($username, $email, $password);
                if ($userId) {
                    setUserSession($userId, $username);
                    header('Location: /index.php');
                    exit();
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    } elseif (isset($_POST['login'])) {
        $identifier = sanitizeInput($_POST['identifier']);
        $password = $_POST['password'];
        
        if (empty($identifier) || empty($password)) {
            $error = 'All fields are required';
        } else {
            $user = getUserByUsernameOrEmail($identifier);
            if ($user && verifyPassword($password, $user['password'])) {
                setUserSession($user['id'], $user['username']);
                header('Location: /index.php');
                exit();
            } else {
                $error = 'Invalid credentials';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EchoSphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-purple-500 mb-2">
                <i class="fas fa-wave-square mr-2"></i>EchoSphere
            </h1>
            <p class="text-gray-400">Connect, Share, Amplify</p>
        </div>
        
        <div class="bg-gray-800 rounded-lg p-8">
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
            
            <div class="flex mb-6 bg-gray-700 rounded-lg p-1">
                <button onclick="showLogin()" id="loginTab" class="flex-1 py-2 rounded-lg bg-purple-600 text-white font-semibold transition">
                    Login
                </button>
                <button onclick="showSignup()" id="signupTab" class="flex-1 py-2 rounded-lg text-gray-400 font-semibold transition">
                    Sign Up
                </button>
            </div>
            
            <form method="POST" id="loginForm">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Username or Email</label>
                        <input type="text" name="identifier" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Password</label>
                        <input type="password" name="password" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                    </div>
                    
                    <button type="submit" name="login" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg transition">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login
                    </button>
                </div>
            </form>
            
            <form method="POST" id="signupForm" class="hidden">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-2">Username</label>
                        <input type="text" name="username" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Email</label>
                        <input type="email" name="email" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Password</label>
                        <input type="password" name="password" required minlength="6" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Confirm Password</label>
                        <input type="password" name="confirm_password" required minlength="6" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-purple-500 transition">
                    </div>
                    
                    <button type="submit" name="signup" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 rounded-lg transition">
                        <i class="fas fa-user-plus mr-2"></i>Sign Up
                    </button>
                </div>
            </form>
        </div>
        
        <div class="text-center mt-6">
            <a href="/admin/login.php" class="text-gray-400 hover:text-purple-500 text-sm transition">
                <i class="fas fa-shield-alt mr-1"></i>Admin Login
            </a>
        </div>
    </div>
    
    <script>
        function showLogin() {
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('signupForm').classList.add('hidden');
            document.getElementById('loginTab').classList.add('bg-purple-600', 'text-white');
            document.getElementById('loginTab').classList.remove('text-gray-400');
            document.getElementById('signupTab').classList.remove('bg-purple-600', 'text-white');
            document.getElementById('signupTab').classList.add('text-gray-400');
        }
        
        function showSignup() {
            document.getElementById('signupForm').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('signupTab').classList.add('bg-purple-600', 'text-white');
            document.getElementById('signupTab').classList.remove('text-gray-400');
            document.getElementById('loginTab').classList.remove('bg-purple-600', 'text-white');
            document.getElementById('loginTab').classList.add('text-gray-400');
        }
    </script>
    <script src="/assets/js/custom.js"></script>
</body>
</html>
