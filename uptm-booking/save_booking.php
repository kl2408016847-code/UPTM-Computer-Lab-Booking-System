<?php
session_start();
require_once 'includes/config.php';

header('Content-Type: application/json');

// Debug - log what's happening
error_log("=== SAVE BOOKING CALLED ===");

// Check login
if (!isset($_SESSION['user_id'])) {
    error_log("ERROR: User not logged in");
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit();
}

error_log("User ID: " . $_SESSION['user_id']);
error_log("User Name: " . $_SESSION['user_name']);

// Get POST data
$input = file_get_contents('php://input');
error_log("Raw input: " . $input);

$data = json_decode($input, true);

if (!$data) {
    error_log("ERROR: No data received");
    echo json_encode(['success' => false, 'message' => 'No data received']);
    exit();
}

error_log("Decoded data: " . print_r($data, true));

// Validate
if (empty($data['lab_id']) || empty($data['booking_date']) || empty($data['start_time']) || empty($data['end_time'])) {
    error_log("ERROR: Missing required fields");
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit();
}

// Check for conflict BEFORE inserting
try {
    $checkStmt = $pdo->prepare("
        SELECT COUNT(*) FROM bookings 
        WHERE lab_id = ? 
        AND booking_date = ? 
        AND status IN ('pending', 'approved')
        AND (
            (start_time <= ? AND end_time > ?) OR
            (start_time < ? AND end_time >= ?)
        )
    ");
    
    $checkStmt->execute([
        $data['lab_id'],
        $data['booking_date'],
        $data['end_time'], $data['start_time'],
        $data['end_time'], $data['start_time']
    ]);
    
    $conflictCount = $checkStmt->fetchColumn();
    
    if ($conflictCount > 0) {
        error_log("CONFLICT: Time slot already booked");
        echo json_encode(['success' => false, 'message' => 'This time slot is already booked. Please choose another time.']);
        exit();
    }
    
    // Insert booking
    $stmt = $pdo->prepare("
        INSERT INTO bookings (user_id, lab_id, lab_name, booking_date, start_time, end_time, purpose, special_requirements, status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())
    ");
    
    $result = $stmt->execute([
        $_SESSION['user_id'],
        $data['lab_id'],
        $data['lab_name'],
        $data['booking_date'],
        $data['start_time'],
        $data['end_time'],
        $data['purpose'],
        isset($data['special_requirements']) ? $data['special_requirements'] : ''
    ]);
    
    if ($result) {
        error_log("SUCCESS: Booking inserted, ID: " . $pdo->lastInsertId());
        echo json_encode(['success' => true, 'message' => 'Booking submitted successfully!']);
    } else {
        error_log("ERROR: Insert failed");
        echo json_encode(['success' => false, 'message' => 'Failed to save booking']);
    }
    
} catch(PDOException $e) {
    error_log("PDO ERROR: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>