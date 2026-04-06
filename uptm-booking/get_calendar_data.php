<?php
require_once 'includes/auth.php';
requireAdmin();

$lab_id = isset ($_GET['lab_id']) ? $_GET['lab_id'] : 'all';
$month = date('m');
$year = date('Y');

$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
$firstDay = date('w', strtotime("$year-$month-01"));

// Get bookings for the month
if ($lab_id === 'all') {
    $stmt = $pdo->prepare("
        SELECT b.*, l.name as lab_name 
        FROM bookings b 
        JOIN labs l ON b.lab_id = l.id 
        WHERE MONTH(b.booking_date) = ? AND YEAR(b.booking_date) = ?
        AND b.status IN ('approved', 'pending')
        ORDER BY b.booking_date, b.start_time
    ");
    $stmt->execute([$month, $year]);
} else {
    $stmt = $pdo->prepare("
        SELECT b.*, l.name as lab_name 
        FROM bookings b 
        JOIN labs l ON b.lab_id = l.id 
        WHERE b.lab_id = ? AND MONTH(b.booking_date) = ? AND YEAR(b.booking_date) = ?
        AND b.status IN ('approved', 'pending')
        ORDER BY b.booking_date, b.start_time
    ");
    $stmt->execute([$lab_id, $month, $year]);
}

$bookings = $stmt->fetchAll();

// Group bookings by date
$bookingsByDate = [];
foreach ($bookings as $booking) {
    $date = $booking['booking_date'];
    if (!isset($bookingsByDate[$date])) {
        $bookingsByDate[$date] = [];
    }
    $bookingsByDate[$date][] = $booking;
}
?>

<div class="calendar-grid">
    <?php
    // Day headers
    $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    foreach ($days as $day) {
        echo "<div class='calendar-day-header'><strong>$day</strong></div>";
    }
    
    // Empty cells for days before month starts
    for ($i = 0; $i < $firstDay; $i++) {
        echo "<div class='calendar-day empty'></div>";
    }
    
    // Days of the month
    $today = date('Y-m-d');
    for ($day = 1; $day <= $daysInMonth; $day++) {
        $date = sprintf("%04d-%02d-%02d", $year, $month, $day);
        $isToday = ($date === $today) ? ' today' : '';
        
        echo "<div class='calendar-day$isToday'>";
        echo "<div class='date'>$day</div>";
        
        if (isset($bookingsByDate[$date])) {
            foreach ($bookingsByDate[$date] as $booking) {
                $time = date('h:i A', strtotime($booking['start_time']));
                $statusClass = $booking['status'] === 'approved' ? 'booking-approved' : 'booking-pending';
                echo "<div class='calendar-booking $statusClass' title='{$booking['lab_name']} - {$booking['purpose']}'>";
                echo "<i class='fas fa-circle' style='font-size: 6px; margin-right: 3px;'></i> ";
                echo "$time - {$booking['lab_name']}";
                echo "</div>";
            }
        }
        
        echo "</div>";
    }
    ?>
</div>