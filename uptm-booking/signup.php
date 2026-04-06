<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: lecturer-dashboard.php");
    exit();
}

$error = '';
$success = '';
$name = $email = $faculty = $contact = '';

// List of faculties
$faculties = [
    'FABA' => 'Faculty of Business and Accountancy (FABA)',
    'FCOM' => 'Faculty of Computing & Multimedia (FCOM)',
    'FESSH' => 'Faculty of Education, Social Sciences and Humanities (FESSH)',
    'IPS' => 'Institute of Professional Studies (IPS)',
    'IGS' => 'Institute of Graduate Studies (IGS)',
    'CIGLS' => 'Centre of Islamic, General And Language Studies (CIGLS)'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $faculty = sanitize($_POST['faculty']);
    $contact = sanitize($_POST['contact']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($name) || empty($faculty) || empty($contact) || empty($email) || empty($password)) {
        $error = "Please fill in all fields";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address";
    } elseif (!preg_match('/^\d{10,11}$/', $contact)) {
        $error = "Please enter a valid contact number (10-11 digits)";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } else {
        try {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Email already registered. Please use a different email or login.";
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // CORRECT: Insert new user
                $stmt = $pdo->prepare("INSERT INTO users (name, email, password, faculty, contact, role) VALUES (?, ?, ?, ?, ?, 'lecturer')");
                
                if ($stmt->execute([$name, $email, $hashed_password, $faculty, $contact])) {
                    $success = "Registration successful! You can now login.";
                    // Clear form fields
                    $name = $email = $faculty = $contact = '';
                } else {
                    $error = "Registration failed. Please try again.";
                }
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
    <title>UPTM Lab Booking System - Sign Up</title>
    <style>
        /* Add your CSS here - same as before */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #FFFFFF;
            padding: 20px;
        }
        .signup-wrapper {
            width: 500px;
            text-align: center;
        }
        header {
            margin-bottom: 20px;
        }
        header img {
            max-width: 100%;
            height: auto;
        }
        .signup-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
        }
        .signup-container h2 {
            color: #001F5B;
            margin-bottom: 10px;
        }
        .signup-container p {
            color: #666;
            margin-bottom: 25px;
            font-size: 14px;
        }
        .signup-form input[type="text"],
        .signup-form input[type="email"],
        .signup-form input[type="password"],
        .signup-form select {
            width: 100%;
            padding: 12px 15px;
            margin: 8px 0;
            border: 1px solid #001F5B;
            border-radius: 5px;
            font-size: 16px;
        }
        .signup-form select {
            background-color: white;
            cursor: pointer;
        }
        .signup-form button {
            width: 100%;
            padding: 12px;
            background-color: #001F5B;
            color: #fff;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        .signup-form button:hover {
            background-color: #003366;
        }
        .error {
            color: red;
            margin-top: 10px;
            font-size: 14px;
            min-height: 20px;
        }
        .success {
            color: green;
            margin-top: 10px;
            font-size: 14px;
            min-height: 20px;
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
        .note {
            font-size: 12px;
            color: #888;
            margin-top: 10px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="signup-wrapper">
        <header>
            <img src="images/uptm.png" alt="UPTM Logo">
        </header>

        <div class="signup-container">
            <h2>UPTM Lab Booking System</h2>
            <p>Lecturer Registration</p>
            
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="signup-form">
                <input type="text" name="name" placeholder="Full Name:" value="<?php echo htmlspecialchars($name); ?>" required>
                
                <select name="faculty" required>
                    <option value="">Select Faculty/Institute/Centre</option>
                    <?php foreach($faculties as $key => $value): ?>
                        <option value="<?php echo $key; ?>" <?php echo ($faculty == $key) ? 'selected' : ''; ?>>
                            <?php echo $value; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                
                <input type="text" name="contact" placeholder="Contact No.:" value="<?php echo htmlspecialchars($contact); ?>" required>
                <small class="note">Format: 0123456789 (10-11 digits)</small>
                
                <input type="email" name="email" placeholder="E-mail:" value="<?php echo htmlspecialchars($email); ?>" required>
                
                <input type="password" name="password" placeholder="Password:" required>
                <small class="note">Minimum 6 characters</small>
                
                <input type="password" name="confirm_password" placeholder="Confirm Password:" required>
                
                <button type="submit">Sign Up</button>
            </form>

            <div class="links">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>
</body>
</html>