<?php
// This file is the Admin "gatekeeper".
session_start(); 

$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle Login POST request
$login_error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    require '../config/database.php';
    $username = $_POST['username'];
    $password = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password_hash'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $admin['username'];
        $is_logged_in = true;
        header("Location: index.php"); 
        exit;
    } else {
        $login_error = "Invalid username or password.";
    }
}

// If NOT logged in, show login form
if (!$is_logged_in): 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="login-container">
        <form method="POST" action="index.php">
            <h2>Admin Login</h2>
            <?php if ($login_error): ?>
                <p class="error-msg"><?php echo $login_error; ?></p>
            <?php endif; ?>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>

<?php 
// If LOGGED IN, show dashboard
else: 
    require 'admin_nav.php'; // Include the navigation header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Today's Attendance Link</h2>
            <p>Project this screen. Students scan this code to check in.</p>
            <canvas id="qrCanvas"></canvas>
            <p id="linkText">Loading link...</p>
        </div>

        <div class="card">
            <h2>Manage Course Status</h2>
            <p>Only "Active" courses will appear on the student check-in page.</p>
            <div id="courseStatusContainer">
                </div>
        </div>

        <div class="card">
            <h2>Quick Links</h2>
            <p>Go to other management pages.</p>
            <a href="manage_students.php" class="btn-link">Manage Students</a>
            <a href="manage_courses.php" class="btn-link">Manage Courses</a>
            <a href="reports.php" class="btn-link">View Reports</a>
        </div>
    </div>
    
    <script src="../lib/js/qrcode.min.js"></script>
    
    <script src="admin_dashboard.js"></script> 
</body>
</html>
<?php endif; // End logged-in check ?>