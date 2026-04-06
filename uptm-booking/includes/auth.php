<?php
require_once 'config.php';

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin');
}

// Check if user is lecturer
function isLecturer() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'lecturer');
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

// Redirect if not admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: lecturer-dashboard.php");
        exit();
    }
}

// Redirect if not lecturer
function requireLecturer() {
    requireLogin();
    if (!isLecturer()) {
        header("Location: admin-dashboard.php");
        exit();
    }
}
?>