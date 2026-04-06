<?php
// includes/auth.php
session_start();
require_once __DIR__ . '/../config/database.php';

// Login function
function login($email, $password) {
    global $pdo;
    
    // Check if email ends with @uptm.edu.my
    if (!str_ends_with($email, '@uptm.edu.my')) {
        return ['success' => false, 'message' => 'Email must be @uptm.edu.my domain'];
    }
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_faculty'] = $user['faculty'];
        
        // Log activity
        logActivity($user['id'], 'login', 'User logged in');
        
        return ['success' => true, 'role' => $user['role']];
    }
    
    return ['success' => false, 'message' => 'Invalid email or password'];
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Require admin access
function requireAdmin() {
    if (!isLoggedIn() || !isAdmin()) {
        header('Location: login.php');
        exit();
    }
}

// Require lecturer access
function requireLecturer() {
    if (!isLoggedIn() || $_SESSION['user_role'] !== 'lecturer') {
        header('Location: login.php');
        exit();
    }
}

// Logout function
function logout() {
    if (isset($_SESSION['user_id'])) {
        logActivity($_SESSION['user_id'], 'logout', 'User logged out');
    }
    session_destroy();
    header('Location: login.php');
    exit();
}

// Log activity
function logActivity($user_id, $action, $details) {
    global $pdo;
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $action, $details, $ip]);
}

// Create notification
function createNotification($user_id, $type, $message, $booking_id = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, message, booking_id) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$user_id, $type, $message, $booking_id]);
}
?>