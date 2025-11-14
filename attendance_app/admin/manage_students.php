<?php 
session_start(); // This line MUST be first
require 'admin_nav.php'; 
require '../config/database.php'; 

$message = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']); 
}

$stmt = $pdo->query("SELECT * FROM students ORDER BY name");
$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="container">
        <h2>Manage Students</h2>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'Error') !== false || strpos($message, 'Warning') !== false ? 'error-msg' : 'success-msg'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <h3>Upload Student CSV</h3>
            <p>Upload a CSV file with four columns, in this exact order: <strong>surname</strong>, <strong>first_name</strong>, <strong>other_name</strong>, <strong>index_number</strong>. (The first row should be a header).</p>
            <form action="../api/admin_api.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="uploadCsv">
                <label for="studentCsv">Student CSV File:</label>
                <input type="file" name="studentCsv" id="studentCsv" accept=".csv" required>
                <button type="submit">Upload CSV</button>
            </form>
            <p class="small-text">Note: Existing students will be updated if their index_number matches.</p>
        </div>

        <div class="card">
            <h3>Add Single Student</h3>
            <form action="../api/admin_api.php" method="POST">
                <input type="hidden" name="action" value="addStudent">
                <label for="index_number">Index Number:</label>
                <input type="text" name="index_number" id="index_number" required>
                <label for="name">Full Name:</label>
                <input type="text" name="name" id="name" required>
                <button type="submit">Add Student</button>
            </form>
        </div>

        <div class="card">
            <h3>Current Students (<?php echo count($students); ?>)</h3>
            
            <label for="studentSearch" class="sr-only">Search Students:</label>
            <input type="text" id="studentSearch" placeholder="Type a name or index number to filter..." style="margin-bottom: 1rem;">
            
            <div class="table-container">
                <table id="studentTable">
                    <thead>
                        <tr>
                            <th>Index Number</th>
                            <th>Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="studentTableBody">
                        <?php if (empty($students)): ?>
                            <tr id="noStudentsRow"><td colspan="3">No students found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['index_number']); ?></td>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td>
                                        <form action="../api/admin_api.php" method="POST" style="display:inline;">
                                            <input type="hidden" name="action" value="deleteStudent">
                                            <input type="hidden" name="student_id" value="<?php echo $student['id']; ?>">
                                            <button type="submit" class="btn-danger-small" onclick="return confirm('Are you sure you want to delete this student?');">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card danger-zone">
            <h3>Danger Zone</h3>
            <p>This action will permanently delete **ALL** students and **ALL** related attendance records. This cannot be undone.</p>
            <form action="../api/admin_api.php" method="POST">
                <input type="hidden" name="action" value="deleteAllStudents">
                <button type="submit" class="btn-danger" onclick="return confirm('Are you sure you want to delete ALL students and ALL attendance records? This is final.');">
                    Delete All Students
                </button>
            </form>
        </div>
    </div>
    
    <script src="manage_students.js"></script>
</body>
</html>