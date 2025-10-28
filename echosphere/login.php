<?php
require_once 'common/config.php';
require_once 'includes/session.php';
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
$success = '';

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $identifier = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($identifier) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $user = getUserByUsernameOrEmail($conn, $identifier);
        
        if ($user && verifyPassword($password, $user['password'])) {
            setUserSession($user['id'], $user['username']);
            redirect('index.php');
        } else {
            $error = 'Invalid username/email or password';
        }
    }
}

// Handle Signup
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signup'])) {
    $username = sanitize($_POST['signup_username']);
    $email = sanitize($_POST['signup_email']);
    $password = $_POST['signup_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all fields';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif (usernameExists($conn, $username)) {
        $error = 'Username already exists';
    } elseif (emailExists($conn, $email)) {
        $error = 'Email already exists';
    } else {
        $hashed_password = hashPassword($password);
        
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $user_id = $stmt->insert_id;
            
            // Initialize echo coins
            $stmt2 = $conn->prepare("INSERT INTO echo_coins (user_id, balance) VALUES (?, 100)");
            $stmt2->bind_param("i", $user_id);
            $stmt2->execute();
            
            setUserSession($user_id, $username);
            redirect('index.php');
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
}

$page_title = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - EchoSphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="assets/js/custom.js" defer></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="glass-effect rounded-2xl shadow-2xl p-8 max-w-md w-full">
        <div class="text-center mb-8">
            <i class="fas fa-broadcast-tower text-5xl text-purple-600 mb-4"></i>
            <h1 class="text-3xl font-bold text-gray-800 mb-2">EchoSphere</h1>
            <p class="text-gray-600">Connect, Share, Echo</p>
        </div>
        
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
        
        <!-- Login Form -->
        <div id="login-form">
            <form method="POST" action="" onsubmit="return validateLoginForm()">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="username">
                        <i class="fas fa-user mr-2"></i>Username or Email
                    </label>
                    <input type="text" id="username" name="username" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:outline-none text-gray-800"
                           placeholder="Enter username or email">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="password">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" id="password" name="password" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:outline-none text-gray-800"
                           placeholder="Enter password">
                </div>
                
                <button type="submit" name="login" 
                        class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold py-3 rounded-lg hover:opacity-90 transition duration-200">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </button>
            </form>
            
            <div class="text-center mt-6">
                <p class="text-gray-600">Don't have an account?</p>
                <button onclick="toggleAuthForm()" class="text-purple-600 font-semibold hover:underline mt-2">
                    Create Account
                </button>
            </div>
        </div>
        
        <!-- Signup Form -->
        <div id="signup-form" class="hidden">
            <form method="POST" action="" onsubmit="return validateSignupForm()">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="signup_username">
                        <i class="fas fa-user mr-2"></i>Username
                    </label>
                    <input type="text" id="signup_username" name="signup_username" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:outline-none text-gray-800"
                           placeholder="Choose a username">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="signup_email">
                        <i class="fas fa-envelope mr-2"></i>Email
                    </label>
                    <input type="email" id="signup_email" name="signup_email" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:outline-none text-gray-800"
                           placeholder="Enter your email">
                </div>
                
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="signup_password">
                        <i class="fas fa-lock mr-2"></i>Password
                    </label>
                    <input type="password" id="signup_password" name="signup_password" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:outline-none text-gray-800"
                           placeholder="Create a password">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2" for="confirm_password">
                        <i class="fas fa-lock mr-2"></i>Confirm Password
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" 
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-purple-500 focus:outline-none text-gray-800"
                           placeholder="Confirm your password">
                </div>
                
                <button type="submit" name="signup" 
                        class="w-full bg-gradient-to-r from-purple-600 to-pink-600 text-white font-semibold py-3 rounded-lg hover:opacity-90 transition duration-200">
                    <i class="fas fa-user-plus mr-2"></i>Sign Up
                </button>
            </form>
            
            <div class="text-center mt-6">
                <p class="text-gray-600">Already have an account?</p>
                <button onclick="toggleAuthForm()" class="text-purple-600 font-semibold hover:underline mt-2">
                    Login Here
                </button>
            </div>
        </div>
    </div>
</body>
</html>
