<?php
session_start();
require_once 'includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit();
}

$booking_id = isset($_POST['booking_id']) ? $_POST['booking_id'] : 0;

if (!$booking_id) {
    echo json_encode(['success' => false, 'message' => 'No booking ID']);
    exit();
}

$stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_id = ?");
$stmt->execute([$booking_id, $_SESSION['user_id']]);

echo json_encode(['success' => true, 'message' => 'Booking cancelled']);
?>