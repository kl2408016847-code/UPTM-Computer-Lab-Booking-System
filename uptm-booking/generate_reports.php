<?php
require_once 'includes/auth.php';
requireAdmin();

$type = isset ($_GET['type']) ? $_GET['type'] : 'daily';
$status = isset ($_GET['status']) ? $_GET['status'] : 'all';
$start = isset ($_GET['start']) ? $_GET['start'] : date('Y-m-d');
$end = isset ($_GET['end']) ?$_GET['end'] : date('Y-m-d');

// Build query based on filters
$query = "
    SELECT b.*, u.name as user_name, u.email, u.faculty 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    WHERE 1=1
";

if ($status !== 'all') {
    $query .= " AND b.status = '$status'";
}

switch ($type) {
    case 'daily':
        $query .= " AND b.booking_date = '$start'";
        $title = "Daily Report - " . date('d M Y', strtotime($start));
        break;
    case 'weekly':
        $weekStart = date('Y-m-d', strtotime('monday this week', strtotime($start)));
        $weekEnd = date('Y-m-d', strtotime('sunday this week', strtotime($start)));
        $query .= " AND b.booking_date BETWEEN '$weekStart' AND '$weekEnd'";
        $title = "Weekly Report - " . date('d M Y', strtotime($weekStart)) . " to " . date('d M Y', strtotime($weekEnd));
        break;
    case 'monthly':
        $month = date('m', strtotime($start));
        $year = date('Y', strtotime($start));
        $query .= " AND MONTH(b.booking_date) = $month AND YEAR(b.booking_date) = $year";
        $title = "Monthly Report - " . date('F Y', strtotime($start));
        break;
    case 'custom':
        $query .= " AND b.booking_date BETWEEN '$start' AND '$end'";
        $title = "Custom Report - " . date('d M Y', strtotime($start)) . " to " . date('d M Y', strtotime($end));
        break;
}

$query .= " ORDER BY b.booking_date DESC, b.start_time";
$stmt = $pdo->prepare($query);
$stmt->execute();
$bookings = $stmt->fetchAll();

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="report_' . date('Y-m-d') . '.csv"');

$output = fopen('php://output', 'w');

// Add title
fputcsv($output, [$title]);
fputcsv($output, []); // Empty line

// Add headers
fputcsv($output, ['Date', 'Lab', 'Lecturer', 'Email', 'Faculty', 'Start Time', 'End Time', 'Purpose', 'Status', 'Booked On']);

// Add data
// Add data
foreach ($bookings as $booking) {
    fputcsv($output, array(
        date('d M Y', strtotime($booking['booking_date'])),
        isset($booking['lab_name']) ? $booking['lab_name'] : '',
        isset($booking['user_name']) ? $booking['user_name'] : '',
        isset($booking['email']) ? $booking['email'] : '',
        isset($booking['faculty']) ? $booking['faculty'] : 'N/A',
        date('h:i A', strtotime($booking['start_time'])),
        date('h:i A', strtotime($booking['end_time'])),
        isset($booking['purpose']) ? $booking['purpose'] : '',
        isset($booking['status']) ? ucfirst($booking['status']) : '',
        isset($booking['created_at']) ? date('d M Y H:i', strtotime($booking['created_at'])) : ''
    ));
}

// Add summary
fputcsv($output, []); // Empty line
fputcsv($output, ['SUMMARY']);
fputcsv($output, ['Total Bookings:', count($bookings)]);

// Count by status
$statusCounts = [];
foreach ($bookings as $booking) {
    $status = $booking['status'];
    if (!isset($statusCounts[$status])) {
        $statusCounts[$status] = 0;
    }
    $statusCounts[$status]++;
}

foreach ($statusCounts as $status => $count) {
    fputcsv($output, [ucfirst($status) . ':', $count]);
}

fclose($output);
exit();
?>