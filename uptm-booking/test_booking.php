<?php
session_start();
$_SESSION['user_id'] = 3; // Change to a valid lecturer ID from your users table
$_SESSION['user_name'] = 'Test Lecturer';

require_once 'includes/config.php';

$data = [
    'lab_id' => 1,
    'lab_name' => 'Lab 1',
    'booking_date' => date('Y-m-d'),
    'start_time' => '14:00:00',
    'end_time' => '16:00:00',
    'purpose' => 'TEST BOOKING - DELETE LATER',
    'special_requirements' => 'None'
];

$ch = curl_init('http://localhost/save_booking.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode<br>";
echo "Response: $response<br>";

if ($response) {
    $result = json_decode($response, true);
    if ($result['success']) {
        echo "<br>✅ Test booking successful!";
    } else {
        echo "<br>❌ Error: " . $result['message'];
    }
}
?>