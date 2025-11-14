<?php 
session_start(); // Start the session
require 'admin_nav.php'; // Include navigation (checks if logged in)
require '../config/database.php'; // Get $pdo connection

// Check for any "flash messages" from the API
$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); // Clear the message
}

// Fetch all courses from DB to display in the table
$stmt = $pdo->query("SELECT * FROM courses ORDER BY course_name");
$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <h2>Manage Courses</h2>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'Error') !== false || strpos($message, 'Warning') !== false ? 'error-msg' : 'success-msg'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h3>Add New Course</h3>
            <form action="../api/admin_api.php" method="POST">
                <input type="hidden" name="action" value="addCourse">
                <label for="course_name">Course Name:</label>
                <input type="text" name="course_name" id="course_name" required>
                <button type="submit">Add Course</button>
            </form>
        </div>

        <div class="card">
            <h3>Current Courses (<?php echo count($courses); ?>)</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Course Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($courses)): ?>
                            <tr><td colspan="3">No courses found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $course['is_active'] ? 'active' : ''; ?>">
                                            <?php echo $course['is_active'] ? 'OPEN' : 'CLOSED'; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <form action="../api/admin_api.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="deleteCourse">
                                            <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                                            <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to delete this course? This will also delete ALL attendance records for this course.');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>