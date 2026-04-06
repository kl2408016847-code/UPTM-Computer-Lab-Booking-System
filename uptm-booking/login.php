<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: admin-dashboard.php");
    } else {
        header("Location: lecturer-dashboard.php");
    }
    exit();
}

$error = '';
$email = '';
$selectedRole = 'lecturer';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $selectedRole = isset($_POST['role']) ? $_POST['role'] : 'lecturer';
    
    if (empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                // Check if role matches selected role
                if ($selectedRole === 'admin' && $user['role'] !== 'admin') {
                    $error = "This account is not an admin account. Please select 'Lecturer' tab.";
                } elseif ($selectedRole === 'lecturer' && $user['role'] !== 'lecturer') {
                    $error = "This account is not a lecturer account. Please select 'Admin' tab.";
                } else {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = $user['role'];
                    $_SESSION['user_faculty'] = isset($user['faculty']) ? $user['faculty'] : '';
                    $_SESSION['user_contact'] = isset($user['contact']) ? $user['contact'] : '';
                    
                    if ($user['role'] === 'admin') {
                        header("Location: admin-dashboard.php");
                    } else {
                        header("Location: lecturer-dashboard.php");
                    }
                    exit();
                }
            } else {
                $error = "Invalid email or password";
            }
        } catch(PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPTM Lab Booking System - Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #001F5B 0%, #003580 100%);
            padding: 20px;
        }
        .login-wrapper {
            width: 480px;
            text-align: center;
        }
        .logo-container {
            background: white;
            border-radius: 20px 20px 0 0;
            padding: 30px 20px 20px;
        }
        .logo-container img {
            max-width: 180px;
            height: auto;
        }
        .login-container {
            background-color: #fff;
            padding: 30px 40px 40px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .login-container h2 {
            color: #001F5B;
            margin-bottom: 10px;
            font-size: 24px;
        }
        .login-tabs {
            display: flex;
            margin-bottom: 25px;
            border-bottom: 2px solid #e0e0e0;
        }
        .tab-btn {
            flex: 1;
            padding: 12px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            color: #666;
            transition: all 0.3s;
        }
        .tab-btn.active {
            color: #001F5B;
            border-bottom: 3px solid #001F5B;
        }
        .tab-btn:hover {
            color: #001F5B;
        }
        .login-form input[type="email"],
        .login-form input[type="password"] {
            width: 100%;
            padding: 14px 15px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        .login-form input:focus {
            outline: none;
            border-color: #001F5B;
        }
        .login-form button {
            width: 100%;
            padding: 14px;
            background-color: #001F5B;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 20px;
            transition: background 0.3s;
        }
        .login-form button:hover {
            background-color: #003366;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: center;
        }
        .info-box {
            background: #e3f2fd;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 13px;
            text-align: left;
        }
        .info-box h4 {
            color: #001F5B;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .info-box p {
            color: #004085;
            margin-bottom: 5px;
        }
        .info-box i {
            margin-right: 8px;
            width: 20px;
        }
        .links {
            margin-top: 20px;
            text-align: center;
        }
        .links a {
            color: #001F5B;
            text-decoration: none;
            font-size: 14px;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="logo-container">
            <img src="images/uptm.png" alt="UPTM Logo">
        </div>

        <div class="login-container">
            <h2>Lab Booking System</h2>
            
            <!-- TABS FOR LECTURER AND ADMIN -->
            <div class="login-tabs">
                <button type="button" class="tab-btn active" id="lecturerTab">
                    <i class="fas fa-chalkboard-user"></i> Lecturer
                </button>
                <button type="button" class="tab-btn" id="adminTab">
                    <i class="fas fa-user-shield"></i> Admin
                </button>
            </div>
            
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="" class="login-form">
                <input type="hidden" name="role" id="roleInput" value="lecturer">
                <input type="email" name="email" placeholder="Email Address" value="<?php echo htmlspecialchars($email); ?>" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>

            <!-- Lecturer Info Box (shown by default) -->
            <div id="lecturerInfo" class="info-box">
                <h4><i class="fas fa-info-circle"></i> Lecturer Authentication</h4>
                <p><i class="fas fa-envelope"></i> Must use <strong>@uptm.edu.my</strong> email domain</p>
                <p><i class="fas fa-lock"></i> Password must be at least 6 characters</p>
                <p><i class="fas fa-question-circle"></i> Don't have an account? <a href="signup.php">Sign up here</a></p>
            </div>
            
            <!-- Admin Info Box (hidden by default) -->
            <div id="adminInfo" class="info-box" style="display: none;">
                <h4><i class="fas fa-info-circle"></i> Admin Login</h4>
                <p><i class="fas fa-envelope"></i> Email: <strong>admin@uptm.edu.my</strong></p>
                <p><i class="fas fa-lock"></i> Default Password: <strong>admin123</strong></p>
                <p><i class="fas fa-shield-alt"></i> Admin has full access to manage all bookings</p>
            </div>
        </div>
    </div>

    <script>
        // Tab switching functionality
        var lecturerTab = document.getElementById('lecturerTab');
        var adminTab = document.getElementById('adminTab');
        var roleInput = document.getElementById('roleInput');
        var lecturerInfo = document.getElementById('lecturerInfo');
        var adminInfo = document.getElementById('adminInfo');
        
        lecturerTab.onclick = function() {
            lecturerTab.classList.add('active');
            adminTab.classList.remove('active');
            roleInput.value = 'lecturer';
            lecturerInfo.style.display = 'block';
            adminInfo.style.display = 'none';
        };
        
        adminTab.onclick = function() {
            adminTab.classList.add('active');
            lecturerTab.classList.remove('active');
            roleInput.value = 'admin';
            lecturerInfo.style.display = 'none';
            adminInfo.style.display = 'block';
        };
    </script>
</body>
</html>