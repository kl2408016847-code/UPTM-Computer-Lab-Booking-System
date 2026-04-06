<?php
session_start();
require_once 'includes/config.php';

header('Content-Type: application/json');

$lab_id = isset($_GET['lab_id']) ? intval($_GET['lab_id']) : 0;
$date = isset($_GET['date']) ? $_GET['date'] : '';

if (!$lab_id || !$date) {
    echo json_encode(['booked' => false]);
    exit();
}

try {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM bookings 
        WHERE lab_id = ? 
        AND booking_date = ? 
        AND status IN ('pending', 'approved')
    ");
    $stmt->execute([$lab_id, $date]);
    $count = $stmt->fetchColumn();
    
    echo json_encode(['booked' => $count > 0]);
    
} catch(PDOException $e) {
    echo json_encode(['booked' => false]);
}
?>