<?php
require_once 'includes/auth.php';
requireLecturer();

$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
$userFaculty = $_SESSION['user_faculty'];
$userId = $_SESSION['user_id'];
$lecturerId = 'LEC' . str_pad($userId, 3, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPTM Lab Booking System - Lecturer Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f5f7fa; }
        .header { background-color: #001F5B; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .header-logo { display: flex; align-items: center; gap: 15px; }
        .header-logo img { height: 50px; width: auto; }
        .header-title h1 { font-size: 22px; }
        .header-title p { font-size: 14px; opacity: 0.8; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-details { text-align: right; }
        .user-name { font-weight: 600; font-size: 16px; }
        .user-role { font-size: 14px; opacity: 0.9; }
        .logout-btn { background-color: #e74c3c; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .logout-btn:hover { background-color: #c0392b; }
        .container { display: flex; min-height: calc(100vh - 80px); }
        .sidebar { width: 250px; background-color: white; padding: 25px 20px; box-shadow: 2px 0 10px rgba(0,0,0,0.05); }
        .nav-menu { list-style: none; margin-top: 20px; }
        .nav-item { margin-bottom: 8px; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 12px 15px; color: #555; text-decoration: none; border-radius: 6px; transition: all 0.3s; cursor: pointer; }
        .nav-link:hover { background-color: #f0f7ff; color: #001F5B; }
        .nav-link.active { background-color: #001F5B; color: white; }
        .nav-link i { width: 20px; text-align: center; }
        .main-content { flex: 1; padding: 30px; }
        .page-title { margin-bottom: 30px; }
        .page-title h2 { font-size: 28px; color: #001F5B; margin-bottom: 8px; }
        .page-title p { color: #666; font-size: 16px; }
        .labs-section { margin-bottom: 40px; }
        .section-title { font-size: 20px; color: #001F5B; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #eaeaea; display: flex; justify-content: space-between; align-items: center; }
        .labs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; }
        .lab-card { background: white; border-radius: 10px; padding: 25px 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); transition: transform 0.3s; text-align: center; border: 1px solid #eaeaea; cursor: pointer; }
        .lab-card:hover { transform: translateY(-5px); }
        .lab-icon { font-size: 40px; color: #001F5B; margin-bottom: 15px; }
        .lab-name { font-size: 20px; font-weight: 600; color: #333; margin-bottom: 20px; }
        .booking-btn { background-color: #001F5B; color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-weight: 500; width: 100%; font-size: 15px; }
        .booking-btn:hover { background-color: #003366; }
        .bookings-section { margin-top: 40px; }
        .bookings-table-container { background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .bookings-table { width: 100%; border-collapse: collapse; }
        .bookings-table th { background-color: #001F5B; color: white; padding: 15px; text-align: left; font-weight: 600; }
        .bookings-table td { padding: 15px; border-bottom: 1px solid #eaeaea; }
        .bookings-table tr:hover { background-color: #f9f9f9; }
        .status-badge { padding: 5px 10px; border-radius: 4px; font-size: 13px; font-weight: 500; display: inline-block; }
        .status-pending { background-color: #fff4e6; color: #f39c12; }
        .status-approved { background-color: #e8f7ef; color: #27ae60; }
        .status-cancelled { background-color: #ffeaea; color: #e74c3c; }
        .action-btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 13px; }
        .action-btn.cancel { background-color: #e74c3c; color: white; }
        .empty-state { text-align: center; padding: 40px; color: #777; }
        .modal-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); display: flex; justify-content: center; align-items: center; z-index: 1000; opacity: 0; visibility: hidden; transition: all 0.3s; }
        .modal-overlay.active { opacity: 1; visibility: visible; }
        .modal { background: white; border-radius: 10px; width: 90%; max-width: 800px; max-height: 90vh; overflow-y: auto; }
        .modal-header { background-color: #001F5B; color: white; padding: 20px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .close-modal { background: none; border: none; color: white; font-size: 24px; cursor: pointer; }
        .modal-body { padding: 30px; }
        .calendar-container { margin-bottom: 30px; }
        .calendar-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .calendar-nav-btn { background: #f0f7ff; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; font-size: 18px; color: #001F5B; }
        .calendar-nav-btn:hover { background-color: #e0e9ff; }
        .calendar-month { font-size: 20px; font-weight: 600; color: #001F5B; }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 1px; background-color: #eaeaea; border-radius: 8px; overflow: hidden; }
        .calendar-day-header { background-color: #f0f7ff; padding: 15px 0; text-align: center; font-weight: 600; color: #001F5B; }
        .calendar-day { background-color: white; min-height: 100px; padding: 10px; cursor: pointer; }
        .calendar-day.available { background-color: #f0fff4; }
        .calendar-day.booked { background-color: #ffeaea; cursor: not-allowed; opacity: 0.7; }
        .calendar-day.selected { background-color: #001F5B; color: white; }
        .calendar-day.today { border: 2px solid #001F5B; }
        .calendar-day .date { font-weight: 600; }
        .calendar-day .status { font-size: 11px; margin-top: 5px; }
        .booking-form { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .form-group { margin-bottom: 20px; }
        .form-group.full-width { grid-column: span 2; }
        .form-label { display: block; margin-bottom: 8px; font-weight: 500; color: #555; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 6px; font-size: 16px; }
        .form-input[readonly] { background-color: #f5f5f5; cursor: not-allowed; }
        .form-textarea { resize: vertical; min-height: 100px; }
        .form-actions { grid-column: span 2; display: flex; justify-content: flex-end; gap: 15px; margin-top: 20px; }
        .btn { padding: 12px 24px; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; }
        .btn-primary { background-color: #001F5B; color: white; }
        .btn-secondary { background-color: #f0f0f0; color: #333; }
        .btn-danger { background-color: #e74c3c; color: white; }
        .conflict-warning { background-color: #fff4e6; border-left: 4px solid #f39c12; padding: 15px; margin-bottom: 20px; border-radius: 4px; grid-column: span 2; }
        @media (max-width: 768px) {
            .container { flex-direction: column; }
            .sidebar { width: 100%; padding: 15px; }
            .nav-menu { display: flex; overflow-x: auto; gap: 10px; margin-top: 0; }
            .booking-form { grid-template-columns: 1fr; }
            .form-group.full-width, .form-actions { grid-column: span 1; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-logo">
            <img src="images/uptm.png" alt="UPTM Logo">
            <div class="header-title">
                <h1>UPTM Lab Booking System</h1>
                <p>Lecturer Dashboard</p>
            </div>
        </div>
        <div class="user-info">
            <div class="user-details">
                <div class="user-name"><?php echo htmlspecialchars($userName); ?></div>
                <div class="user-role">Lecturer | <?php echo htmlspecialchars($userFaculty); ?></div>
            </div>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <div class="container">
        <nav class="sidebar">
            <ul class="nav-menu">
                <li class="nav-item"><a href="#" class="nav-link active" data-page="dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="nav-item"><a href="#" class="nav-link" data-page="bookings"><i class="fas fa-calendar-check"></i> My Bookings</a></li>
                <li class="nav-item"><a href="#" class="nav-link" data-page="profile"><i class="fas fa-user"></i> My Profile</a></li>
                <li class="nav-item"><a href="#" class="nav-link" data-page="help"><i class="fas fa-question-circle"></i> Help & Support</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <div id="dashboardPage" class="page-content">
                <div class="page-title">
                    <h2>Lab Booking Dashboard</h2>
                    <p>Book available labs for your classes and manage existing bookings</p>
                </div>
                <section class="labs-section">
                    <div class="section-title"><span>Available Labs</span><span id="currentDateDisplay"></span></div>
                    <div class="labs-grid" id="labsGrid"></div>
                </section>
                <section class="bookings-section">
                    <div class="section-title"><span>My Recent Bookings</span><button class="btn-secondary" id="viewAllBookings">View All</button></div>
                    <div class="bookings-table-container">
                        <table class="bookings-table"><thead><tr><th>Lab</th><th>Date</th><th>Time</th><th>Purpose</th><th>Status</th><th>Actions</th></tr></thead><tbody id="bookingsTableBody"></tbody></table>
                        <div id="emptyBookingsState" class="empty-state" style="display: none;"><i class="fas fa-calendar-times"></i><h3>No Bookings Yet</h3><p>You haven't made any lab bookings yet. Start by selecting a lab above.</p></div>
                    </div>
                </section>
            </div>

            <div id="bookingsPage" class="page-content" style="display: none;">
                <div class="page-title"><h2>My Bookings</h2><p>View and manage all your lab bookings</p></div>
                <div class="bookings-table-container">
                    <table class="bookings-table"><thead><tr><th>Lab</th><th>Date</th><th>Time</th><th>Purpose</th><th>Status</th><th>Actions</th></tr></thead><tbody id="allBookingsTableBody"></tbody></table>
                    <div id="allBookingsEmptyState" class="empty-state" style="display: none;"><i class="fas fa-calendar-times"></i><h3>No Bookings Found</h3></div>
                </div>
            </div>

            <div id="profilePage" class="page-content" style="display: none;">
                <div class="page-title"><h2>My Profile</h2><p>Manage your account information</p></div>
                <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                    <div style="display: flex; align-items: center; gap: 30px;">
                        <div style="font-size: 80px; color: #001F5B;"><i class="fas fa-user-circle"></i></div>
                        <div><h3 style="color: #001F5B; margin-bottom: 10px;"><?php echo htmlspecialchars($userName); ?></h3><p><strong>Email:</strong> <?php echo htmlspecialchars($userEmail); ?></p><p><strong>Lecturer ID:</strong> <?php echo $lecturerId; ?></p><p><strong>Faculty:</strong> <?php echo htmlspecialchars($userFaculty); ?></p></div>
                    </div>
                </div>
            </div>

            <div id="helpPage" class="page-content" style="display: none;">
                <div class="page-title"><h2>Help & Support</h2><p>Get assistance with the lab booking system</p></div>
                <div style="background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                    <h3 style="color: #001F5B; margin-bottom: 20px;">Frequently Asked Questions</h3>
                    <div style="margin-bottom: 20px;"><h4>How do I book a lab?</h4><p>Click on the "Book Now" button on any available lab card, select a date from the calendar, and fill out the booking form.</p></div>
                    <div style="margin-bottom: 20px;"><h4>Can I cancel a booking?</h4><p>Yes, you can cancel any pending or approved booking by clicking the "Cancel" button next to the booking in your bookings list.</p></div>
                    <div><h4>Contact Support</h4><p>Email: support@uptm.edu.my<br>Phone: 03-1234-5678</p></div>
                </div>
            </div>
        </main>
    </div>

    <div class="modal-overlay" id="calendarModal">
        <div class="modal">
            <div class="modal-header"><h3>Select Date for <span id="selectedLabName"></span></h3><button class="close-modal" id="closeCalendarModal">&times;</button></div>
            <div class="modal-body">
                <div class="calendar-container">
                    <div class="calendar-header"><button class="calendar-nav-btn" id="prevMonthBtn"><i class="fas fa-chevron-left"></i></button><div class="calendar-month" id="currentMonthYear"></div><button class="calendar-nav-btn" id="nextMonthBtn"><i class="fas fa-chevron-right"></i></button></div>
                    <div class="calendar-grid" id="calendarGrid"></div>
                </div>
                <div class="form-actions"><button class="btn-secondary" id="cancelCalendarBtn">Cancel</button><button class="btn-primary" id="proceedToBookingBtn" disabled>Proceed to Booking Form</button></div>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="bookingFormModal">
        <div class="modal">
            <div class="modal-header"><h3>Book Lab: <span id="bookingLabName"></span></h3><button class="close-modal" id="closeBookingFormModal">&times;</button></div>
            <div class="modal-body">
                <div id="conflictWarning" class="conflict-warning" style="display: none;"><h4><i class="fas fa-exclamation-triangle"></i> Potential Booking Conflict</h4><ul class="conflict-list" id="conflictList"></ul><p>Please choose a different time or date to avoid conflicts.</p></div>
                <form id="bookingForm" class="booking-form">
                    <div class="form-group"><label class="form-label">Booking Date</label><input type="text" id="bookingDate" class="form-input" readonly></div>
                    <div class="form-group"><label class="form-label">Lecturer Name</label><input type="text" id="lecturerName" class="form-input" value="<?php echo htmlspecialchars($userName); ?>" readonly></div>
                    <div class="form-group"><label class="form-label">Lecturer ID</label><input type="text" id="lecturerId" class="form-input" value="<?php echo $lecturerId; ?>" readonly></div>
                    <div class="form-group"><label class="form-label">Email</label><input type="email" id="lecturerEmail" class="form-input" value="<?php echo htmlspecialchars($userEmail); ?>" readonly></div>
                    <div class="form-group"><label class="form-label">Faculty</label><select id="faculty" class="form-select" required><option value="">Select Faculty</option><option value="Faculty of Business and Accountancy (FABA)">Faculty of Business and Accountancy (FABA)</option><option value="Faculty of Computing & Multimedia (FCOM)" <?php echo ($userFaculty == 'Faculty of Computing & Multimedia (FCOM)') ? 'selected' : ''; ?>>Faculty of Computing & Multimedia (FCOM)</option><option value="Faculty of Education, Social Sciences and Humanities (FESSH)">Faculty of Education, Social Sciences and Humanities (FESSH)</option><option value="Institute of Professional Studies (IPS)">Institute of Professional Studies (IPS)</option><option value="Institute of Graduate Studies (IGS)">Institute of Graduate Studies (IGS)</option><option value="Centre of Islamic, General And Language Studies (CIGLS)">Centre of Islamic, General And Language Studies (CIGLS)</option></select></div>
                    <div class="form-group"><label class="form-label">Start Time</label><select id="startTime" class="form-select" required><option value="">Select Start Time</option></select></div>
                    <div class="form-group"><label class="form-label">End Time</label><select id="endTime" class="form-select" required><option value="">Select End Time</option></select></div>
                    <div class="form-group full-width"><label class="form-label">Purpose / Class Name</label><textarea id="purpose" class="form-textarea" placeholder="e.g., C Programming Class, Database Systems Lab, Final Exam, etc." required></textarea></div>
                    <div class="form-group full-width"><label class="form-label">Special Requirements (Optional)</label><textarea id="specialRequirements" class="form-textarea" placeholder="Any special software, equipment, or accessibility requirements"></textarea></div>
                    <div class="form-actions"><button type="button" class="btn-secondary" id="cancelBookingBtn">Cancel</button><button type="submit" class="btn-primary" id="submitBookingBtn">Submit Booking</button></div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="confirmationModal">
        <div class="modal" style="max-width: 500px;">
            <div class="modal-header"><h3>Confirm Cancellation</h3><button class="close-modal" id="closeConfirmationModal">&times;</button></div>
            <div class="modal-body"><p id="confirmationMessage">Are you sure you want to cancel this booking?</p><div style="display: flex; justify-content: flex-end; gap: 15px; margin-top: 30px;"><button class="btn-secondary" id="cancelActionBtn">No, Keep It</button><button class="btn-danger" id="confirmActionBtn">Yes, Cancel Booking</button></div></div>
        </div>
    </div>

    <script>
        const labs = [
            { id: 1, name: "Lab 1", icon: "fas fa-desktop" },{ id: 2, name: "Lab 2", icon: "fas fa-desktop" },{ id: 3, name: "Lab 3", icon: "fas fa-desktop" },{ id: 4, name: "Lab 4", icon: "fas fa-desktop" },{ id: 5, name: "Lab 11", icon: "fas fa-laptop-code" },{ id: 6, name: "Lab 12", icon: "fas fa-laptop-code" },{ id: 7, name: "Lab 13", icon: "fas fa-laptop-code" },{ id: 8, name: "Lab 14", icon: "fas fa-laptop-code" },{ id: 9, name: "Lab 15", icon: "fas fa-laptop-code" },{ id: 10, name: "Lab LG", icon: "fas fa-microchip" },{ id: 11, name: "Lab CBE", icon: "fas fa-flask" },{ id: 12, name: "Lab Network", icon: "fas fa-network-wired" }
        ];

        let bookings = JSON.parse(localStorage.getItem('lecturerBookings')) || [];
        let currentLabId = null, selectedDate = null, currentMonth = new Date().getMonth(), currentYear = new Date().getFullYear(), selectedBookingId = null;

        const currentUser = { name: '<?php echo addslashes($userName); ?>', email: '<?php echo addslashes($userEmail); ?>', lecturerId: '<?php echo $lecturerId; ?>', faculty: '<?php echo addslashes($userFaculty); ?>' };

        function initializeDashboard() {
            document.getElementById('currentDateDisplay').textContent = new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
            renderLabs();
            renderRecentBookings();
            setupEventListeners();
            generateCalendar(currentMonth, currentYear);
            generateTimeOptions();
        }

        function renderLabs() {
            const labsGrid = document.getElementById('labsGrid');
            labsGrid.innerHTML = '';
            labs.forEach(lab => {
                const labCard = document.createElement('div');
                labCard.className = 'lab-card';
                labCard.innerHTML = `<div class="lab-icon"><i class="${lab.icon}"></i></div><div class="lab-name">${lab.name}</div><button class="booking-btn" data-lab-id="${lab.id}">Book Now <i class="fas fa-arrow-right"></i></button>`;
                labsGrid.appendChild(labCard);
            });
            document.querySelectorAll('.booking-btn').forEach(button => { button.addEventListener('click', function() { openCalendarModal(parseInt(this.dataset.labId)); }); });
        }

        function renderRecentBookings() {
            const tableBody = document.getElementById('bookingsTableBody');
            const emptyState = document.getElementById('emptyBookingsState');
            const userBookings = bookings.filter(b => b.lecturerEmail === currentUser.email);
            if (userBookings.length === 0) { tableBody.innerHTML = ''; emptyState.style.display = 'block'; return; }
            emptyState.style.display = 'none'; tableBody.innerHTML = '';
            userBookings.sort((a,b) => new Date(b.date) - new Date(a.date)).slice(0,5).forEach(booking => {
                const row = document.createElement('tr');
                row.innerHTML = `<td><strong>${booking.labName}</strong></td><td>${formatDate(booking.date)}</td><td>${formatTimeForDisplay(booking.startTime)} - ${formatTimeForDisplay(booking.endTime)}</td><td>${booking.purpose}</td><td><span class="status-badge status-${booking.status}">${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}</span></td><td>${booking.status !== 'cancelled' ? `<button class="action-btn cancel" data-booking-id="${booking.id}">Cancel</button>` : ''}</td>`;
                tableBody.appendChild(row);
            });
            document.querySelectorAll('#bookingsTableBody .action-btn.cancel').forEach(button => { button.addEventListener('click', function() { showCancelConfirmation(parseInt(this.dataset.bookingId)); }); });
        }

        function renderAllBookings() {
            const tableBody = document.getElementById('allBookingsTableBody');
            const emptyState = document.getElementById('allBookingsEmptyState');
            const userBookings = bookings.filter(b => b.lecturerEmail === currentUser.email);
            if (userBookings.length === 0) { tableBody.innerHTML = ''; emptyState.style.display = 'block'; return; }
            emptyState.style.display = 'none'; tableBody.innerHTML = '';
            userBookings.sort((a,b) => new Date(b.date) - new Date(a.date)).forEach(booking => {
                const row = document.createElement('tr');
                row.innerHTML = `<td><strong>${booking.labName}</strong></td><td>${formatDate(booking.date)}</td><td>${formatTimeForDisplay(booking.startTime)} - ${formatTimeForDisplay(booking.endTime)}</td><td>${booking.purpose}</td><td><span class="status-badge status-${booking.status}">${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}</span></td><td>${booking.status !== 'cancelled' ? `<button class="action-btn cancel" data-booking-id="${booking.id}">Cancel</button>` : ''}</td>`;
                tableBody.appendChild(row);
            });
            document.querySelectorAll('#allBookingsTableBody .action-btn.cancel').forEach(button => { button.addEventListener('click', function() { showCancelConfirmation(parseInt(this.dataset.bookingId)); }); });
        }

        function generateCalendar(month, year) {
            const calendarGrid = document.getElementById('calendarGrid');
            calendarGrid.innerHTML = '';
            const monthNames = ["January","February","March","April","May","June","July","August","September","October","November","December"];
            document.getElementById('currentMonthYear').textContent = `${monthNames[month]} ${year}`;
            ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"].forEach(day => { const header = document.createElement('div'); header.className = 'calendar-day-header'; header.textContent = day; calendarGrid.appendChild(header); });
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const today = new Date();
            for(let i=0; i<firstDay; i++) { const empty = document.createElement('div'); empty.className = 'calendar-day empty'; calendarGrid.appendChild(empty); }
            for(let day=1; day<=daysInMonth; day++) {
                const date = new Date(year, month, day);
                const dateString = `${year}-${String(month+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';
                dayElement.dataset.date = dateString;
                if(day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) dayElement.classList.add('today');
                const isPastDate = date < new Date(today.getFullYear(), today.getMonth(), today.getDate());
                if(!isPastDate) dayElement.classList.add('available');
                const dateSpan = document.createElement('div'); dateSpan.className = 'date'; dateSpan.textContent = day; dayElement.appendChild(dateSpan);
                const statusSpan = document.createElement('div'); statusSpan.className = 'status'; statusSpan.textContent = isPastDate ? 'Past' : 'Available'; dayElement.appendChild(statusSpan);
                if(!isPastDate) { dayElement.addEventListener('click', function() { selectDate(this.dataset.date); }); }
                calendarGrid.appendChild(dayElement);
            }
        }

        function selectDate(dateString) { document.querySelectorAll('.calendar-day').forEach(day => day.classList.remove('selected')); const selectedDay = document.querySelector(`.calendar-day[data-date="${dateString}"]`); if(selectedDay) { selectedDay.classList.add('selected'); selectedDate = dateString; document.getElementById('proceedToBookingBtn').disabled = false; } }

        function openCalendarModal(labId) { currentLabId = labId; const lab = labs.find(l => l.id === labId); document.getElementById('selectedLabName').textContent = lab.name; selectedDate = null; document.getElementById('proceedToBookingBtn').disabled = true; document.getElementById('calendarModal').classList.add('active'); }

        function openBookingForm() { document.getElementById('calendarModal').classList.remove('active'); const lab = labs.find(l => l.id === currentLabId); document.getElementById('bookingLabName').textContent = lab.name; document.getElementById('bookingDate').value = formatDate(selectedDate); document.getElementById('conflictWarning').style.display = 'none'; const facultySelect = document.getElementById('faculty'); for(let i=0; i<facultySelect.options.length; i++) { if(facultySelect.options[i].value === currentUser.faculty) { facultySelect.selectedIndex = i; break; } } document.getElementById('startTime').value = ''; document.getElementById('endTime').value = ''; document.getElementById('purpose').value = ''; document.getElementById('specialRequirements').value = ''; document.getElementById('bookingFormModal').classList.add('active'); }

        function generateTimeOptions() { const startSelect = document.getElementById('startTime'); const endSelect = document.getElementById('endTime'); startSelect.innerHTML = '<option value="">Select Start Time</option>'; endSelect.innerHTML = '<option value="">Select End Time</option>'; for(let hour=8; hour<=22; hour++) { for(let minute=0; minute<60; minute+=30) { if(hour===22 && minute>0) break; const time = `${String(hour).padStart(2,'0')}:${String(minute).padStart(2,'0')}`; const display = formatTimeForDisplay(time); startSelect.appendChild(new Option(display, time)); endSelect.appendChild(new Option(display, time)); } } }

        function formatTimeForDisplay(time) { const [h,m] = time.split(':'); const period = h>=12 ? 'PM' : 'AM'; const displayH = h%12 || 12; return `${displayH}:${m} ${period}`; }
        function formatDate(date) { return new Date(date).toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric' }); }
        function timeToMinutes(time) { const [h,m] = time.split(':'); return parseInt(h)*60 + parseInt(m); }

        function checkBookingConflicts(labId, date, startTime, endTime) { const conflicts = []; const newStart = timeToMinutes(startTime); const newEnd = timeToMinutes(endTime); bookings.forEach(booking => { if(booking.status === 'cancelled') return; if(booking.labId === labId && booking.date === date) { const existingStart = timeToMinutes(booking.startTime); const existingEnd = timeToMinutes(booking.endTime); if((newStart >= existingStart && newStart < existingEnd) || (newEnd > existingStart && newEnd <= existingEnd) || (newStart <= existingStart && newEnd >= existingEnd)) { conflicts.push(booking); } } }); return conflicts; }

        function submitBooking(e) { e.preventDefault(); const labId = currentLabId; const lab = labs.find(l => l.id === labId); const labName = lab.name; const date = selectedDate; const startTime = document.getElementById('startTime').value; const endTime = document.getElementById('endTime').value; const purpose = document.getElementById('purpose').value; const faculty = document.getElementById('faculty').value; const specialRequirements = document.getElementById('specialRequirements').value; if(!startTime || !endTime) { alert('Please select both start time and end time.'); return; } if(timeToMinutes(startTime) >= timeToMinutes(endTime)) { alert('End time must be after start time!'); return; } const conflicts = checkBookingConflicts(labId, date, startTime, endTime); if(conflicts.length > 0) { const conflictWarning = document.getElementById('conflictWarning'); const conflictList = document.getElementById('conflictList'); conflictList.innerHTML = ''; conflicts.forEach(conflict => { const li = document.createElement('li'); li.innerHTML = `<strong>${formatTimeForDisplay(conflict.startTime)} - ${formatTimeForDisplay(conflict.endTime)}</strong>: ${conflict.purpose}`; conflictList.appendChild(li); }); conflictWarning.style.display = 'block'; return; } const newBooking = { id: bookings.length > 0 ? Math.max(...bookings.map(b => b.id)) + 1 : 1, labId, labName, date, startTime, endTime, lecturerName: currentUser.name, lecturerId: currentUser.lecturerId, lecturerEmail: currentUser.email, faculty, purpose, specialRequirements, status: "pending", createdAt: new Date().toISOString() }; bookings.push(newBooking); localStorage.setItem('lecturerBookings', JSON.stringify(bookings)); document.getElementById('bookingFormModal').classList.remove('active'); alert(`✓ Booking submitted successfully!\n\nLab: ${labName}\nDate: ${formatDate(date)}\nTime: ${formatTimeForDisplay(startTime)} - ${formatTimeForDisplay(endTime)}\nStatus: Pending Approval`); renderRecentBookings(); }

        function showCancelConfirmation(bookingId) { selectedBookingId = bookingId; const booking = bookings.find(b => b.id === bookingId); if(booking) { document.getElementById('confirmationMessage').textContent = `Are you sure you want to cancel your booking for ${booking.labName} on ${formatDate(booking.date)} from ${formatTimeForDisplay(booking.startTime)} to ${formatTimeForDisplay(booking.endTime)}?`; document.getElementById('confirmationModal').classList.add('active'); } }

        function cancelBooking(bookingId) { const index = bookings.findIndex(b => b.id === bookingId); if(index !== -1) { bookings[index].status = 'cancelled'; localStorage.setItem('lecturerBookings', JSON.stringify(bookings)); renderRecentBookings(); renderAllBookings(); alert('Booking has been cancelled successfully.'); } }

        function setupEventListeners() {
            document.querySelectorAll('.nav-link').forEach(link => { link.addEventListener('click', function(e) { e.preventDefault(); document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active')); this.classList.add('active'); const pageId = this.dataset.page + 'Page'; document.querySelectorAll('.page-content').forEach(page => page.style.display = 'none'); document.getElementById(pageId).style.display = 'block'; if(pageId === 'bookingsPage') renderAllBookings(); }); });
            document.getElementById('viewAllBookings').addEventListener('click', () => document.querySelector('.nav-link[data-page="bookings"]').click());
            document.getElementById('prevMonthBtn').addEventListener('click', () => { currentMonth--; if(currentMonth<0){currentMonth=11;currentYear--;} generateCalendar(currentMonth,currentYear); });
            document.getElementById('nextMonthBtn').addEventListener('click', () => { currentMonth++; if(currentMonth>11){currentMonth=0;currentYear++;} generateCalendar(currentMonth,currentYear); });
            document.getElementById('proceedToBookingBtn').addEventListener('click', openBookingForm);
            document.getElementById('cancelCalendarBtn').addEventListener('click', () => document.getElementById('calendarModal').classList.remove('active'));
            document.getElementById('closeCalendarModal').addEventListener('click', () => document.getElementById('calendarModal').classList.remove('active'));
            document.getElementById('closeBookingFormModal').addEventListener('click', () => document.getElementById('bookingFormModal').classList.remove('active'));
            document.getElementById('closeConfirmationModal').addEventListener('click', () => document.getElementById('confirmationModal').classList.remove('active'));
            document.getElementById('cancelBookingBtn').addEventListener('click', () => document.getElementById('bookingFormModal').classList.remove('active'));
            document.getElementById('cancelActionBtn').addEventListener('click', () => { document.getElementById('confirmationModal').classList.remove('active'); selectedBookingId = null; });
            document.getElementById('confirmActionBtn').addEventListener('click', () => { if(selectedBookingId) { cancelBooking(selectedBookingId); document.getElementById('confirmationModal').classList.remove('active'); selectedBookingId = null; } });
            document.getElementById('bookingForm').addEventListener('submit', submitBooking);
            document.getElementById('startTime').addEventListener('change', function() { const start = this.value; const endSelect = document.getElementById('endTime'); if(start) { const startMin = timeToMinutes(start); Array.from(endSelect.options).forEach(opt => { if(opt.value && timeToMinutes(opt.value) <= startMin) opt.disabled = true; else opt.disabled = false; }); endSelect.value = ""; } });
        }

        document.addEventListener('DOMContentLoaded', initializeDashboard);
    </script>
</body>
</html>