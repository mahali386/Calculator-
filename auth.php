<?php
/**
 * BWM DIGITAL STORE - Authentication Handler
 * Handles signup, login, and logout operations
 */

ini_set('display_errors', 0);
error_reporting(0);

require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

try {
    $action = $_POST['action'] ?? '';

    if ($action === 'signup') {
        // Validate inputs
        if (!isset($_POST['name']) || empty(trim($_POST['name']))) {
            throw new Exception('Name is required');
        }
        if (!isset($_POST['email']) || !isValidEmail($_POST['email'])) {
            throw new Exception('Valid email is required');
        }
        if (!isset($_POST['password']) || strlen($_POST['password']) < 6) {
            throw new Exception('Password must be at least 6 characters');
        }

        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            throw new Exception('Email already registered');
        }

        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, wallet_balance) VALUES (?, ?, ?, 'user', 0.00)");
        $stmt->execute([$name, $email, $password]);

        $userId = $pdo->lastInsertId();

        // Set session
        $_SESSION['user_id'] = $userId;
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = 'user';

        $response['success'] = true;
        $response['message'] = 'Account created successfully';
        $response['redirect'] = 'index.html';

    } elseif ($action === 'login') {
        // Validate inputs
        if (!isset($_POST['email']) || !isValidEmail($_POST['email'])) {
            throw new Exception('Valid email is required');
        }
        if (!isset($_POST['password']) || empty($_POST['password'])) {
            throw new Exception('Password is required');
        }

        $email = sanitize($_POST['email']);
        $password = $_POST['password'];

        // Fetch user
        $stmt = $pdo->prepare("SELECT id, name, email, password, role, wallet_balance FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            throw new Exception('Invalid email or password');
        }

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['wallet_balance'] = $user['wallet_balance'];

        $response['success'] = true;
        $response['message'] = 'Login successful';
        $response['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        // Redirect based on role
        if ($user['role'] === 'admin') {
            $response['redirect'] = 'admin.html';
        } elseif ($user['role'] === 'seller') {
            $response['redirect'] = 'dashboard.html';
        } else {
            $response['redirect'] = 'index.html';
        }

    } elseif ($action === 'logout') {
        session_destroy();
        $response['success'] = true;
        $response['message'] = 'Logged out successfully';
        $response['redirect'] = 'index.html';

    } elseif ($action === 'check_session') {
        if (isLoggedIn()) {
            $response['success'] = true;
            $response['user'] = [
                'id' => $_SESSION['user_id'],
                'name' => $_SESSION['name'],
                'email' => $_SESSION['email'],
                'role' => $_SESSION['role']
            ];
        } else {
            $response['success'] = false;
            $response['message'] = 'Not logged in';
        }

    } elseif ($action === 'update_password') {
        if (!isLoggedIn()) {
            throw new Exception('Please login first');
        }

        if (!isset($_POST['current_password']) || empty($_POST['current_password'])) {
            throw new Exception('Current password is required');
        }
        if (!isset($_POST['new_password']) || strlen($_POST['new_password']) < 6) {
            throw new Exception('New password must be at least 6 characters');
        }

        $userId = getCurrentUserId();
        $currentPassword = $_POST['current_password'];
        $newPassword = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

        // Verify current password
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($currentPassword, $user['password'])) {
            throw new Exception('Current password is incorrect');
        }

        // Update password
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$newPassword, $userId]);

        $response['success'] = true;
        $response['message'] = 'Password updated successfully';

    } else {
        throw new Exception('Invalid action');
    }

} catch (Exception $e) {
    $response['success'] = false;
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
