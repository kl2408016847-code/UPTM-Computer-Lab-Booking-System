<?php
require_once 'includes/auth.php';

// If already logged in, redirect to admin dashboard
if (isLoggedIn() && isAdmin()) {
    header('Location: admin-dashboard.php');
    exit();
}

$error = '';
$debug = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // DEBUG: Show what we received
    $debug .= "🔍 Email entered: " . htmlspecialchars($email) . "<br>";
    $debug .= "🔍 Password entered: " . htmlspecialchars($password) . "<br>";
    
    // Check if email ends with @uptm.edu.my
    if (!str_ends_with($email, '@uptm.edu.my')) {
        $error = 'Email must be @uptm.edu.my domain';
        $debug .= "❌ Email domain invalid<br>";
    } else {
        try {
            // Check database connection
            global $pdo;
            if (!$pdo) {
                $debug .= "❌ Database connection failed<br>";
                $error = "Database connection error";
            } else {
                $debug .= "✅ Database connected<br>";
                
                // Query the database
                $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute(array($email));
                $user = $stmt->fetch();
                
                if ($user) {
                    $debug .= "✅ User found in database!<br>";
                    $debug .= "   - User ID: " . $user['id'] . "<br>";
                    $debug .= "   - User Name: " . htmlspecialchars($user['name']) . "<br>";
                    $debug .= "   - User Role: " . $user['role'] . "<br>";
                    $debug .= "   - Password hash: " . $user['password'] . "<br>";
                    
                    // Test password verification
                    if (password_verify($password, $user['password'])) {
                        $debug .= "✅✅ PASSWORD CORRECT!<br>";
                        
                        if ($user['role'] === 'admin') {
                            $debug .= "✅ User is ADMIN! Setting session...<br>";
                            
                            $_SESSION['user_id'] = $user['id'];
                            $_SESSION['user_name'] = $user['name'];
                            $_SESSION['user_email'] = $user['email'];
                            $_SESSION['user_role'] = $user['role'];
                            $_SESSION['user_faculty'] = isset($user['faculty']) ? $user['faculty'] : '';
                            
                            $debug .= "✅ Session set! Redirecting to admin dashboard...<br>";
                            
                            // Uncomment this line after debugging works
                            header('Location: admin-dashboard.php');
                            exit();
                        } else {
                            $error = 'Access denied. This account is not an admin.';
                            $debug .= "❌ User is not admin (role: " . $user['role'] . ")<br>";
                        }
                    } else {
                        $debug .= "❌❌ PASSWORD VERIFICATION FAILED!<br>";
                        $error = 'Invalid password';
                    }
                } else {
                    $debug .= "❌ User NOT found with email: " . htmlspecialchars($email) . "<br>";
                    $error = 'Email not registered';
                }
            }
        } catch(Exception $e) {
            $error = 'Database error: ' . $e->getMessage();
            $debug .= "❌ Exception: " . $e->getMessage() . "<br>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - UPTM Lab Booking System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #001F5B 0%, #003580 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .container {
            width: 100%;
            max-width: 500px;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            padding: 40px;
            margin-bottom: 20px;
        }
        
        .debug-container {
            background: #1e1e1e;
            color: #00ff00;
            border-radius: 10px;
            padding: 20px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            max-height: 400px;
            overflow-y: auto;
            border: 2px solid #333;
        }
        
        .debug-container h3 {
            color: #fff;
            margin-bottom: 10px;
            border-bottom: 1px solid #333;
            padding-bottom: 5px;
        }
        
        .debug-content {
            color: #00ff00;
            line-height: 1.6;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo i {
            font-size: 50px;
            color: #001F5B;
            margin-bottom: 15px;
        }
        
        .logo h2 {
            color: #001F5B;
            font-size: 24px;
        }
        
        .logo p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #001F5B;
        }
        
        .login-btn {
            width: 100%;
            padding: 14px;
            background: #001F5B;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .login-btn:hover {
            background: #003580;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
        
        .info-box {
            background: #e3f2fd;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 14px;
        }
        
        .info-box p {
            color: #004085;
            margin-bottom: 5px;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: #001F5B;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Debug Section -->
        <?php if (!empty($debug)): ?>
        <div class="debug-container">
            <h3>🔍 DEBUG INFORMATION:</h3>
            <div class="debug-content">
                <?php echo $debug; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Login Form -->
        <div class="login-container">
            <div class="logo">
                <i class="fas fa-user-shield"></i>
                <h2>Admin Login</h2>
                <p>UPTM Lab Booking System</p>
            </div>
            
            <?php if ($error): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" placeholder="admin@uptm.edu.my" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="login-btn">
                    <i class="fas fa-sign-in-alt"></i> Login as Admin
                </button>
            </form>
            
            <div class="info-box">
                <p><i class="fas fa-info-circle"></i> Default Admin Login:</p>
                <p>Email: admin@uptm.edu.my</p>
                <p>Password:password</p>
            </div>
            
            <div class="back-link">
                <a href="login.php"><i class="fas fa-arrow-left"></i> Back to Lecturer Login</a>
            </div>
        </div>
    </div>
</body>
</html>