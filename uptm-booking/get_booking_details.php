<?php
session_start();
require_once 'includes/config.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT b.*, u.name as user_name, u.email as user_email 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    WHERE b.id = ?
");
$stmt->execute([$id]);
$booking = $stmt->fetch();

if ($booking):
?>
<style>
    .detail-table { width: 100%; border-collapse: collapse; }
    .detail-table td { padding: 10px; border-bottom: 1px solid #ddd; }
    .detail-table td:first-child { font-weight: bold; width: 140px; background: #f5f5f5; }
    .status-pending { color: #f39c12; }
    .status-approved { color: #27ae60; }
    .status-rejected { color: #e74c3c; }
</style>
<table class="detail-table">
    <tr><td>Lab:</td><td><?php echo htmlspecialchars($booking['lab_name']); ?></td></tr>
    <tr><td>Date:</td><td><?php echo date('d F Y', strtotime($booking['booking_date'])); ?></td></tr>
    <tr><td>Time:</td><td><?php echo date('h:i A', strtotime($booking['start_time'])) . ' - ' . date('h:i A', strtotime($booking['end_time'])); ?></td></tr>
    <tr><td>Lecturer:</td><td><?php echo htmlspecialchars($booking['user_name']); ?></td></tr>
    <tr><td>Email:</td><td><?php echo htmlspecialchars($booking['user_email']); ?></td></tr>
    <tr><td>Purpose:</td><td><?php echo nl2br(htmlspecialchars($booking['purpose'])); ?></td></tr>
    <tr><td>Requirements:</td><td><?php echo isset($booking['special_requirements']) ? nl2br(htmlspecialchars($booking['special_requirements'])) : 'None'; ?></td></tr>
    <tr><td>Status:</td><td><span class="status-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td></tr>
    <tr><td>Admin Notes:</td><td><?php echo isset($booking['admin_notes']) ? nl2br(htmlspecialchars($booking['admin_notes'])) : '-'; ?></td></tr>
</table>
<?php else: ?>
<p>Booking not found</p>
<?php endif; ?>