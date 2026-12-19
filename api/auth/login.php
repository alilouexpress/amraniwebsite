<?php
/**
 * Login API
 * Handles admin authentication
 */

require_once '../../config/config.php';
require_once '../../config/database.php';
require_once '../../includes/functions.php';

session_start();

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!isset($input['username']) || !isset($input['password'])) {
    jsonResponse(['success' => false, 'message' => 'Username and password are required'], 400);
}

$username = sanitize($input['username']);
$password = $input['password'];

try {
    // Get user from database
    $sql = "SELECT id, username, email, password_hash, role, full_name, avatar, is_active 
            FROM users 
            WHERE username = ? OR email = ?";
    
    $user = getRow($pdo, $sql, [$username, $username]);
    
    // Check if user exists
    if (!$user) {
        jsonResponse(['success' => false, 'message' => 'Invalid credentials'], 401);
    }
    
    // Check if user is active
    if (!$user['is_active']) {
        jsonResponse(['success' => false, 'message' => 'Account is disabled'], 403);
    }
    
    // Verify password
    if (!password_verify($password, $user['password_hash'])) {
        jsonResponse(['success' => false, 'message' => 'Invalid credentials'], 401);
    }
    
    // Create session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['logged_in'] = true;
    $_SESSION['login_time'] = time();
    
    // Update last login
    $updateSql = "UPDATE users SET last_login = NOW() WHERE id = ?";
    executeQuery($pdo, $updateSql, [$user['id']]);
    
    // Log activity
    logActivity($pdo, $user['id'], 'login', 'User logged in successfully');
    
    // Return success response
    jsonResponse([
        'success' => true,
        'message' => 'Login successful',
        'user' => [
            'id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
            'full_name' => $user['full_name'],
            'avatar' => $user['avatar']
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'An error occurred during login'], 500);
}
?>
