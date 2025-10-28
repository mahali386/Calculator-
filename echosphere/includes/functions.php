<?php
require_once __DIR__ . '/../common/config.php';

// Sanitize input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Get user by ID
function getUserById($userId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user;
}

// Get user by username or email
function getUserByUsernameOrEmail($identifier) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $user;
}

// Create new user
function createUser($username, $email, $password) {
    $conn = getDBConnection();
    $hashedPassword = hashPassword($password);
    $stmt = $conn->prepare("INSERT INTO users (username, email, password, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    $success = $stmt->execute();
    $userId = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $success ? $userId : false;
}

// Get all echoes for feed
function getFeedEchoes($userId, $limit = 50) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT e.*, u.username, u.profile_pic_url,
        (SELECT COUNT(*) FROM vibes WHERE echo_id = e.id) as vibe_count,
        (SELECT COUNT(*) FROM remixes WHERE original_echo_id = e.id) as remix_count
        FROM echoes e
        JOIN users u ON e.user_id = u.id
        WHERE e.user_id IN (SELECT following_id FROM followers WHERE follower_id = ?)
        OR e.user_id = ?
        ORDER BY e.created_at DESC
        LIMIT ?
    ");
    $stmt->bind_param("iii", $userId, $userId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $echoes = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $echoes;
}

// Get user echoes
function getUserEchoes($userId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT e.*,
        (SELECT COUNT(*) FROM vibes WHERE echo_id = e.id) as vibe_count,
        (SELECT COUNT(*) FROM remixes WHERE original_echo_id = e.id) as remix_count
        FROM echoes e
        WHERE e.user_id = ?
        ORDER BY e.created_at DESC
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $echoes = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $echoes;
}

// Create echo
function createEcho($userId, $contentType, $contentText, $contentUrl, $isSilent) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("INSERT INTO echoes (user_id, content_type, content_text, content_url, is_silent, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("isssi", $userId, $contentType, $contentText, $contentUrl, $isSilent);
    $success = $stmt->execute();
    $echoId = $conn->insert_id;
    $stmt->close();
    $conn->close();
    return $success ? $echoId : false;
}

// Get follower/following counts
function getFollowCounts($userId) {
    $conn = getDBConnection();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as followers FROM followers WHERE following_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $followers = $stmt->get_result()->fetch_assoc()['followers'];
    $stmt->close();
    
    $stmt = $conn->prepare("SELECT COUNT(*) as following FROM followers WHERE follower_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $following = $stmt->get_result()->fetch_assoc()['following'];
    $stmt->close();
    
    $conn->close();
    return ['followers' => $followers, 'following' => $following];
}

// Get total vibes for user
function getTotalVibes($userId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total_vibes 
        FROM vibes v
        JOIN echoes e ON v.echo_id = e.id
        WHERE e.user_id = ?
    ");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $conn->close();
    return $result['total_vibes'];
}

// Check if following
function isFollowing($followerId, $followingId) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT id FROM followers WHERE follower_id = ? AND following_id = ?");
    $stmt->bind_param("ii", $followerId, $followingId);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result->num_rows > 0;
    $stmt->close();
    $conn->close();
    return $exists;
}

// Upload file
function uploadFile($file) {
    $targetDir = UPLOAD_DIR;
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $fileName = uniqid() . '_' . time() . '.' . $fileExtension;
    $targetFile = $targetDir . $fileName;
    
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'mp4', 'webm', 'mp3', 'wav'];
    
    if (!in_array($fileExtension, $allowedTypes)) {
        return false;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return false;
    }
    
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return '/assets/uploads/' . $fileName;
    }
    
    return false;
}

// Format time ago
function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return $diff . 's';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . 'm';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . 'h';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . 'd';
    } else {
        return date('M j', $time);
    }
}

// Get active rooms
function getActiveRooms() {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT r.*, u.username as creator_username,
        (SELECT COUNT(*) FROM room_participants WHERE room_id = r.id) as participant_count
        FROM rooms r
        JOIN users u ON r.created_by_user_id = u.id
        WHERE r.is_active = 1
        ORDER BY r.created_at DESC
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    $rooms = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $rooms;
}

// Search users
function searchUsers($query) {
    $conn = getDBConnection();
    $searchTerm = '%' . $query . '%';
    $stmt = $conn->prepare("SELECT id, username, profile_pic_url, bio FROM users WHERE username LIKE ? OR bio LIKE ? LIMIT 20");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $users = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $users;
}

// Search echoes
function searchEchoes($query) {
    $conn = getDBConnection();
    $searchTerm = '%' . $query . '%';
    $stmt = $conn->prepare("
        SELECT e.*, u.username, u.profile_pic_url
        FROM echoes e
        JOIN users u ON e.user_id = u.id
        WHERE e.content_text LIKE ?
        ORDER BY e.created_at DESC
        LIMIT 20
    ");
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $echoes = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $conn->close();
    return $echoes;
}
?>
