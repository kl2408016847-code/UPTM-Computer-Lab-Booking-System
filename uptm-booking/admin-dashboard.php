<?php
require_once 'includes/auth.php';
requireAdmin();

$adminName = $_SESSION['user_name'];
$adminEmail = $_SESSION['user_email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Lab Booking System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: #f4f6f9; }
        .wrapper { display: flex; }
        .sidebar {
            width: 260px;
            background: #001F5B;
            min-height: 100vh;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
        }
        .sidebar-header { padding: 30px 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header img { max-width: 120px; margin-bottom: 15px; }
        .sidebar-header h3 { font-size: 20px; margin-top: 10px; }
        .sidebar-header p { font-size: 13px; opacity: 0.8; }
        .nav-menu { list-style: none; padding: 20px 0; }
        .nav-item { padding: 12px 25px; margin: 5px 10px; border-radius: 8px; transition: all 0.3s; cursor: pointer; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.1); }
        .nav-item i { margin-right: 12px; width: 20px; }
        .nav-item a { color: white; text-decoration: none; display: block; }
        .main-content { flex: 1; margin-left: 260px; padding: 20px; }
        .header {
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h2 { color: #001F5B; font-size: 24px; }
        .user-info { display: flex; align-items: center; gap: 20px; }
        .user-details { text-align: right; }
        .user-name { font-weight: 600; color: #001F5B; }
        .user-role { font-size: 13px; color: #666; }
        .logout-btn { background: #dc3545; color: white; padding: 8px 20px; border-radius: 5px; text-decoration: none; }
        .logout-btn:hover { background: #c82333; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); display: flex; align-items: center; gap: 20px; }
        .stat-icon { width: 60px; height: 60px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .stat-icon.blue { background: #e3f2fd; color: #1976d2; }
        .stat-icon.orange { background: #fff3e0; color: #f57c00; }
        .stat-icon.green { background: #e8f5e9; color: #388e3c; }
        .stat-icon.purple { background: #f3e5f5; color: #7b1fa2; }
        .stat-details h3 { font-size: 28px; margin: 0; color: #333; }
        .stat-details p { margin: 5px 0 0; color: #666; font-size: 14px; }
        .section-title { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .section-title h3 { color: #001F5B; font-size: 20px; }
        .table-container { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #001F5B; color: white; padding: 12px; font-weight: 500; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f9f9f9; }
        .status-badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; display: inline-block; }
        .status-pending { background: #fff3e0; color: #f57c00; }
        .status-approved { background: #e8f5e9; color: #388e3c; }
        .status-rejected { background: #ffebee; color: #d32f2f; }
        .status-cancelled { background: #f5f5f5; color: #616161; }
        .action-btn { padding: 6px 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 12px; margin: 0 3px; }
        .btn-approve { background: #28a745; color: white; }
        .btn-reject { background: #dc3545; color: white; }
        .btn-view { background: #17a2b8; color: white; }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: white;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .modal-header { background: #001F5B; color: white; padding: 20px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center; }
        .modal-body { padding: 20px; }
        .close-btn { background: none; border: none; color: white; font-size: 24px; cursor: pointer; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; }
        .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-primary { background: #001F5B; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-secondary { background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .profile-card { background: white; border-radius: 10px; padding: 30px; max-width: 600px; }
        .profile-header { display: flex; align-items: center; gap: 30px; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px; }
        .profile-avatar { font-size: 80px; color: #001F5B; }
        .info-note { background: #e8f0fe; padding: 15px; border-radius: 8px; margin-top: 20px; color: #004085; font-size: 14px; }
        @media (max-width: 768px) {
            .sidebar { left: -260px; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            <div class="sidebar-header">
                <img src="images/uptm.png" alt="UPTM Logo">
                <h3>Admin Panel</h3>
                <p>Lab Booking System</p>
            </div>
            <ul class="nav-menu">
                <li class="nav-item active" data-page="dashboard"><a href="#"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="nav-item" data-page="pending"><a href="#"><i class="fas fa-clock"></i> Pending Requests</a></li>
                <li class="nav-item" data-page="history"><a href="#"><i class="fas fa-history"></i> Booking History</a></li>
                <li class="nav-item" data-page="profile"><a href="#"><i class="fas fa-user"></i> Profile</a></li>
                <li class="nav-item" data-page="guide"><a href="#"><i class="fas fa-question-circle"></i> Admin Guide</a></li>
            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h2><i class="fas fa-bars menu-toggle" style="cursor: pointer; margin-right: 15px;"></i> Admin Dashboard</h2>
                <div class="user-info">
                    <div class="user-details">
                        <div class="user-name"><?php echo htmlspecialchars($adminName); ?></div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>

            <!-- Dashboard Page -->
            <div id="dashboardPage" class="page-content">
                <div class="stats-grid" id="statsGrid">
                    <div class="stat-card"><div class="stat-icon blue"><i class="fas fa-calendar-check"></i></div><div class="stat-details"><h3 id="totalBookings">0</h3><p>Total Bookings</p></div></div>
                    <div class="stat-card"><div class="stat-icon orange"><i class="fas fa-clock"></i></div><div class="stat-details"><h3 id="pendingBookings">0</h3><p>Pending Requests</p></div></div>
                    <div class="stat-card"><div class="stat-icon green"><i class="fas fa-check-circle"></i></div><div class="stat-details"><h3 id="approvedBookings">0</h3><p>Approved Bookings</p></div></div>
                    <div class="stat-card"><div class="stat-icon purple"><i class="fas fa-users"></i></div><div class="stat-details"><h3 id="totalLecturers">0</h3><p>Total Lecturers</p></div></div>
                </div>

                <div class="section-title"><h3><i class="fas fa-clock"></i> Pending Requests</h3><button class="btn-approve" style="padding: 8px 15px;" onclick="document.querySelector('[data-page=\"pending\"]').click()">View All</button></div>
                <div class="table-container">
                    <div id="recentPendingTable"></div>
                </div>
            </div>

            <!-- Pending Page -->
            <div id="pendingPage" class="page-content" style="display: none;">
                <div class="section-title"><h3><i class="fas fa-clock"></i> All Pending Requests</h3></div>
                <div class="table-container">
                    <div id="allPendingTable"></div>
                </div>
            </div>

            <!-- History Page -->
            <div id="historyPage" class="page-content" style="display: none;">
                <div class="section-title"><h3><i class="fas fa-history"></i> Booking History</h3></div>
                <div class="table-container">
                    <div id="historyTable"></div>
                </div>
            </div>

            <!-- Profile Page -->
            <div id="profilePage" class="page-content" style="display: none;">
                <div class="section-title"><h3><i class="fas fa-user"></i> Admin Profile</h3></div>
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar"><i class="fas fa-user-circle"></i></div>
                        <div>
                            <h3 style="color: #001F5B; margin-bottom: 10px;"><?php echo htmlspecialchars($adminName); ?></h3>
                            <p><strong><i class="fas fa-envelope"></i> Email:</strong> <?php echo htmlspecialchars($adminEmail); ?></p>
                            <p><strong><i class="fas fa-shield-alt"></i> Role:</strong> System Administrator</p>
                        </div>
                    </div>
                    <div class="info-note"><i class="fas fa-info-circle"></i> Admin profile is read-only. Contact IT support for changes.</div>
                </div>
            </div>

            <!-- Guide Page -->
            <div id="guidePage" class="page-content" style="display: none;">
                <div class="section-title"><h3><i class="fas fa-question-circle"></i> Admin Guide</h3></div>
                <div class="table-container">
                    <h4>How to use the Admin Dashboard:</h4>
                    <ol style="margin-left: 20px; line-height: 1.8;">
                        <li><strong>Dashboard</strong> - View statistics of all bookings from localStorage</li>
                        <li><strong>Pending Requests</strong> - View all booking requests waiting for approval</li>
                        <li><strong>Approve/Reject</strong> - Click Approve or Reject to manage bookings</li>
                        <li><strong>View Details</strong> - See complete booking information</li>
                        <li><strong>Booking History</strong> - See all bookings with their status</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- View Booking Modal -->
    <div class="modal" id="viewBookingModal">
        <div class="modal-content">
            <div class="modal-header"><h5>Booking Details</h5><button class="close-btn" onclick="closeModal('viewBookingModal')">&times;</button></div>
            <div class="modal-body" id="bookingDetails"></div>
        </div>
    </div>

    <!-- Action Modal -->
    <div class="modal" id="actionModal">
        <div class="modal-content">
            <div class="modal-header"><h5 id="actionModalTitle">Approve/Reject Booking</h5><button class="close-btn" onclick="closeModal('actionModal')">&times;</button></div>
            <div class="modal-body">
                <input type="hidden" id="actionBookingId">
                <input type="hidden" id="actionType">
                <div class="form-group">
                    <label>Admin Notes (Optional)</label>
                    <textarea id="adminNotes" rows="3" placeholder="Add any notes or reason for rejection..."></textarea>
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button class="btn-secondary" onclick="closeModal('actionModal')">Cancel</button>
                    <button class="btn-primary" onclick="confirmAction()">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Load bookings from localStorage (same as lecturer dashboard)
        let bookings = JSON.parse(localStorage.getItem('lecturerBookings')) || [];

        // Get all unique lecturers
        function getUniqueLecturers() {
            const lecturers = new Set();
            bookings.forEach(booking => {
                if (booking.lecturerEmail) lecturers.add(booking.lecturerEmail);
            });
            return lecturers.size;
        }

        // Update statistics
        function updateStats() {
            const total = bookings.length;
            const pending = bookings.filter(b => b.status === 'pending').length;
            const approved = bookings.filter(b => b.status === 'approved').length;
            const lecturers = getUniqueLecturers();
            
            document.getElementById('totalBookings').textContent = total;
            document.getElementById('pendingBookings').textContent = pending;
            document.getElementById('approvedBookings').textContent = approved;
            document.getElementById('totalLecturers').textContent = lecturers;
        }

        // Format date for display
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        // Format time
        function formatTime(timeString) {
            if (!timeString) return '';
            const [hours, minutes] = timeString.split(':');
            const period = hours >= 12 ? 'PM' : 'AM';
            const displayHours = hours % 12 || 12;
            return `${displayHours}:${minutes} ${period}`;
        }

        // Render pending requests table
        function renderPendingRequests() {
            const pendingBookings = bookings.filter(b => b.status === 'pending');
            
            if (pendingBookings.length === 0) {
                document.getElementById('recentPendingTable').innerHTML = '<p style="text-align:center; padding:40px; color:#999;">No pending requests found.</p>';
                document.getElementById('allPendingTable').innerHTML = '<p style="text-align:center; padding:40px; color:#999;">No pending requests found.</p>';
                return;
            }

            // Recent pending (first 5)
            let recentHtml = '<table><thead><tr><th>Date</th><th>Lab</th><th>Lecturer</th><th>Time</th><th>Purpose</th><th>Actions</th></tr></thead><tbody>';
            pendingBookings.slice(0,5).forEach(booking => {
                recentHtml += `<tr>
                    <td>${formatDate(booking.date)}</td>
                    <td>${booking.labName}</td>
                    <td>${booking.lecturerName}</td>
                    <td>${formatTime(booking.startTime)} - ${formatTime(booking.endTime)}</td>
                    <td>${booking.purpose.substring(0, 30)}${booking.purpose.length > 30 ? '...' : ''}</td>
                    <td>
                        <button class="action-btn btn-approve" onclick="approveBooking(${booking.id})"><i class="fas fa-check"></i> Approve</button>
                        <button class="action-btn btn-reject" onclick="rejectBooking(${booking.id})"><i class="fas fa-times"></i> Reject</button>
                        <button class="action-btn btn-view" onclick="viewBooking(${booking.id})"><i class="fas fa-eye"></i> View</button>
                    </td>
                </tr>`;
            });
            recentHtml += '</tbody></table>';
            document.getElementById('recentPendingTable').innerHTML = recentHtml;

            // All pending
            let allHtml = '<table><thead><tr><th>Date</th><th>Lab</th><th>Lecturer</th><th>Email</th><th>Time</th><th>Purpose</th><th>Actions</th></tr></thead><tbody>';
            pendingBookings.forEach(booking => {
                allHtml += `<tr>
                    <td>${formatDate(booking.date)}</td>
                    <td>${booking.labName}</td>
                    <td>${booking.lecturerName}</td>
                    <td>${booking.lecturerEmail}</td>
                    <td>${formatTime(booking.startTime)} - ${formatTime(booking.endTime)}</td>
                    <td>${booking.purpose}</td>
                    <td>
                        <button class="action-btn btn-approve" onclick="approveBooking(${booking.id})"><i class="fas fa-check"></i></button>
                        <button class="action-btn btn-reject" onclick="rejectBooking(${booking.id})"><i class="fas fa-times"></i></button>
                        <button class="action-btn btn-view" onclick="viewBooking(${booking.id})"><i class="fas fa-eye"></i></button>
                    </td>
                </tr>`;
            });
            allHtml += '</tbody></table>';
            document.getElementById('allPendingTable').innerHTML = allHtml;
        }

        // Render history table
        function renderHistory() {
            const allBookings = [...bookings].sort((a,b) => new Date(b.date) - new Date(a.date));
            
            if (allBookings.length === 0) {
                document.getElementById('historyTable').innerHTML = '<p style="text-align:center; padding:40px; color:#999;">No bookings found.</p>';
                return;
            }

            let html = '<table><thead><tr><th>Date</th><th>Lab</th><th>Lecturer</th><th>Time</th><th>Purpose</th><th>Status</th><th>Admin Notes</th><th>Action</th></tr></thead><tbody>';
            allBookings.forEach(booking => {
                let statusClass = '';
                if (booking.status === 'pending') statusClass = 'status-pending';
                else if (booking.status === 'approved') statusClass = 'status-approved';
                else if (booking.status === 'rejected') statusClass = 'status-rejected';
                else statusClass = 'status-cancelled';
                
                html += `<tr>
                    <td>${formatDate(booking.date)}</td>
                    <td>${booking.labName}</td>
                    <td>${booking.lecturerName}</td>
                    <td>${formatTime(booking.startTime)} - ${formatTime(booking.endTime)}</td>
                    <td>${booking.purpose}</td>
                    <td><span class="status-badge ${statusClass}">${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}</span></td>
                    <td>${booking.adminNotes || '-'}</td>
                    <td><button class="action-btn btn-view" onclick="viewBooking(${booking.id})"><i class="fas fa-eye"></i></button></td>
                </tr>`;
            });
            html += '</tbody></table>';
            document.getElementById('historyTable').innerHTML = html;
        }

        // Approve booking
        function approveBooking(bookingId) {
            document.getElementById('actionBookingId').value = bookingId;
            document.getElementById('actionType').value = 'approve';
            document.getElementById('actionModalTitle').innerHTML = '<i class="fas fa-check-circle"></i> Approve Booking';
            document.getElementById('actionModal').classList.add('active');
        }

        // Reject booking
        function rejectBooking(bookingId) {
            document.getElementById('actionBookingId').value = bookingId;
            document.getElementById('actionType').value = 'reject';
            document.getElementById('actionModalTitle').innerHTML = '<i class="fas fa-times-circle"></i> Reject Booking';
            document.getElementById('actionModal').classList.add('active');
        }

        // Confirm action (approve/reject)
        function confirmAction() {
            const bookingId = parseInt(document.getElementById('actionBookingId').value);
            const action = document.getElementById('actionType').value;
            const adminNotes = document.getElementById('adminNotes').value;
            
            const bookingIndex = bookings.findIndex(b => b.id === bookingId);
            
            if (bookingIndex !== -1) {
                if (action === 'approve') {
                    bookings[bookingIndex].status = 'approved';
                } else {
                    bookings[bookingIndex].status = 'rejected';
                }
                bookings[bookingIndex].adminNotes = adminNotes;
                
                localStorage.setItem('lecturerBookings', JSON.stringify(bookings));
                
                alert(`Booking ${action}d successfully!`);
                location.reload();
            }
            
            closeModal('actionModal');
        }

        // View booking details
        function viewBooking(bookingId) {
            const booking = bookings.find(b => b.id === bookingId);
            
            if (booking) {
                const detailsHtml = `
                    <table style="width:100%; border-collapse:collapse;">
                        <tr><td style="padding:8px; font-weight:bold; width:140px;">Lab:</td><td style="padding:8px;">${booking.labName}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Date:</td><td style="padding:8px;">${formatDate(booking.date)}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Time:</td><td style="padding:8px;">${formatTime(booking.startTime)} - ${formatTime(booking.endTime)}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Lecturer:</td><td style="padding:8px;">${booking.lecturerName}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Email:</td><td style="padding:8px;">${booking.lecturerEmail}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Faculty:</td><td style="padding:8px;">${booking.faculty || 'N/A'}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Purpose:</td><td style="padding:8px;">${booking.purpose}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Requirements:</td><td style="padding:8px;">${booking.specialRequirements || 'None'}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Status:</td><td style="padding:8px;"><span class="status-badge status-${booking.status}">${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}</span></td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Admin Notes:</td><td style="padding:8px;">${booking.adminNotes || '-'}</td></tr>
                        <tr><td style="padding:8px; font-weight:bold;">Booked On:</td><td style="padding:8px;">${new Date(booking.createdAt).toLocaleString()}</td></tr>
                    </table>
                `;
                document.getElementById('bookingDetails').innerHTML = detailsHtml;
                document.getElementById('viewBookingModal').classList.add('active');
            }
        }

        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Navigation
        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('.nav-item').forEach(nav => nav.classList.remove('active'));
                this.classList.add('active');
                const pageId = this.dataset.page + 'Page';
                document.querySelectorAll('.page-content').forEach(page => page.style.display = 'none');
                document.getElementById(pageId).style.display = 'block';
                
                // Refresh data when switching pages
                if (pageId === 'pendingPage') renderPendingRequests();
                if (pageId === 'historyPage') renderHistory();
            });
        });

        // Menu toggle for mobile
        document.querySelector('.menu-toggle').addEventListener('click', function() {
            const sidebar = document.querySelector('.sidebar');
            if (sidebar.style.left === '0px') {
                sidebar.style.left = '-260px';
            } else {
                sidebar.style.left = '0px';
            }
        });

        // Initialize dashboard
        function init() {
            updateStats();
            renderPendingRequests();
            renderHistory();
        }
        
        init();
    </script>
</body>
</html>