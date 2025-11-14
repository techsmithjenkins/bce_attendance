<?php
/*
 * ONE-TIME ADMIN CREATION SCRIPT
 * Run this script once by visiting it in your browser.
 * !! DELETE THIS FILE AFTER YOU RUN IT !!
 */

// Include our database connection
require 'database.php';

// --- DEFINE YOUR NEW ADMIN ---
$username = 'admin';
$password = 'admin123';
// -----------------------------

echo "Attempting to create admin user: <strong>$username</strong>...<br>";

try {
    // Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL statement
    $sql = "INSERT INTO admin (username, password_hash) VALUES (?, ?)";
    $stmt = $pdo->prepare($sql);
    
    // Execute the statement
    $stmt->execute([$username, $hashed_password]);

    echo "<strong style='color: green;'>SUCCESS!</strong> Admin user '$username' has been created.<br>";
    echo "You can now log in with the password: <strong>$password</strong><br><br>";
    echo "<strong style='color: red;'>!! IMPORTANT: DELETE THIS FILE NOW (create_admin.php) !!</strong>";

} catch (\PDOException $e) {
    if ($e->errorInfo[1] == 1062) {
        // Error 1062 is "Duplicate entry"
        echo "<strong style='color: orange;'>WARNING:</strong> An admin with the username '<strong>$username</strong>' already exists. No action was taken.<br>";
        echo "<strong style='color: red;'>!! IMPORTANT: DELETE THIS FILE NOW (create_admin.php) !!</strong>";
    } else {
        // Other database error
        echo "<strong style='color: red;'>DATABASE ERROR:</strong> " . $e->getMessage();
    }
}