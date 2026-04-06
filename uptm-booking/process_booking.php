<?php
session_start();
require_once 'includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$booking_id = isset($_POST['booking_id']) ? intval($_POST['booking_id']) : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';
$admin_notes = isset($_POST['admin_notes']) ? $_POST['admin_notes'] : '';

if (!$booking_id || !$action) {
    echo json_encode(['success' => false, 'message' => 'Missing booking ID or action']);
    exit();
}

try {
    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'approved', admin_notes = ? WHERE id = ?");
        $stmt->execute([$admin_notes, $booking_id]);
        echo json_encode(['success' => true, 'message' => 'Booking approved successfully!']);
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'rejected', admin_notes = ? WHERE id = ?");
        $stmt->execute([$admin_notes, $booking_id]);
        echo json_encode(['success' => true, 'message' => 'Booking rejected successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>