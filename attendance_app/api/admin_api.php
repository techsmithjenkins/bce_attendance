<?php
// This single file handles ALL secure admin API requests.
session_start();



// 1. Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Content-Type: application/json');
    http_response_code(403); // Forbidden
    echo json_encode(['message' => 'Access denied. Please log in.']);
    exit;
}

// 2. Include database
require $_SERVER['DOCUMENT_ROOT'] . '/attendance_app/config/database.php';

// 3. Get the requested "action"
// We check both GET and POST for flexibility
$action = $_REQUEST['action'] ?? '';

// 4. Handle the action
try {
    switch ($action) {
        
        // --- ACTION: getServerIP ---
        case 'getServerIP':
            header('Content-Type: application/json');
            $ipAddress = '127.0.0.1'; // Default
            $interfaces = preg_split('/(comp\.\d+|@)/', shell_exec('ipconfig'));
            foreach ($interfaces as $interface) {
                if (preg_match('/IPv4 Address.*: (192\.168\.\d+\.\d+|10\.\d+\.\d+\.\d+|172\.(1[6-9]|2[0-9]|3[0-1])\.\d+\.\d+)/', $interface, $matches)) {
                    $ipAddress = $matches[1];
                    break;
                }
            }
            echo json_encode(['ip' => $ipAddress, 'port' => $_SERVER['SERVER_PORT']]);
            break;

        // --- ACTION: getAllCourses ---
        case 'getAllCourses':
            header('Content-Type: application/json');
            $stmt = $pdo->query("SELECT id, course_name, is_active FROM courses ORDER BY course_name");
            echo json_encode($stmt->fetchAll());
            break;

        // --- ACTION: toggleCourse ---
        case 'toggleCourse':
            header('Content-Type: application/json');
            $courseId = $_POST['courseId'] ?? '';
            if (!$courseId) {
                http_response_code(400);
                echo json_encode(['message' => 'Course ID required.']);
                exit;
            }
            $sql = "UPDATE courses SET is_active = 1 - is_active WHERE id = ?";
            $pdo->prepare($sql)->execute([$courseId]);
            echo json_encode(['message' => 'Status updated.']);
            break;

        // --- ACTION: addStudent ---
        case 'addStudent':
            $index_number = trim($_POST['index_number'] ?? '');
            $name = trim($_POST['name'] ?? '');
            if (!$index_number || !$name) {
                $_SESSION['message'] = "Error: All fields are required.";
            } else {
                try {
                    $sql = "INSERT INTO students (index_number, name) VALUES (?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name)";
                    $pdo->prepare($sql)->execute([$index_number, $name]);
                    $_SESSION['message'] = "Success: Student '$name' has been added/updated.";
                } catch (\PDOException $e) {
                     if ($e->errorInfo[1] == 1062) {
                        $_SESSION['message'] = "Warning: A student with that index number already exists.";
                    } else {
                        $_SESSION['message'] = "Error: " . $e->getMessage();
                    }
                }
            }
            header("Location: ../admin/manage_students.php");
            exit;

        // --- ACTION: deleteStudent ---
        case 'deleteStudent':
            $student_id = $_POST['student_id'] ?? '';
            if (!$student_id) {
                $_SESSION['message'] = "Error: Invalid Student ID.";
            } else {
                try {
                    $pdo->beginTransaction();
                    $pdo->prepare("DELETE FROM attendance WHERE student_id = ?")->execute([$student_id]);
                    $pdo->prepare("DELETE FROM students WHERE id = ?")->execute([$student_id]);
                    $pdo->commit();
                    $_SESSION['message'] = "Success: Student and their attendance records have been deleted.";
                } catch (\PDOException $e) {
                    $pdo->rollBack();
                    $_SESSION['message'] = "Error: " . $e->getMessage();
                }
            }
            header("Location: ../admin/manage_students.php");
            exit;

        // +++ NEW ACTION +++
        // --- ACTION: deleteAllStudents ---
        case 'deleteAllStudents':
            try {
                $pdo->beginTransaction();
                // Must delete from attendance first due to foreign key
                $pdo->exec("DELETE FROM attendance");
                // Now safe to delete all students
                $pdo->exec("DELETE FROM students");
                $pdo->commit();
                $_SESSION['message'] = "Success: All students and all attendance records have been permanently deleted.";
            } catch (\PDOException $e) {
                $pdo->rollBack();
                $_SESSION['message'] = "Error: " . $e->getMessage();
            }
            header("Location: ../admin/manage_students.php");
            exit;

        // --- ACTION: uploadCsv ---
        case 'uploadCsv':
            if (!isset($_FILES['studentCsv']) || $_FILES['studentCsv']['error'] !== UPLOAD_ERR_OK) {
                $_SESSION['message'] = "Error: File upload failed. Code: " . $_FILES['studentCsv']['error'];
                header("Location: ../admin/manage_students.php");
                exit;
            }
            $csvFile = $_FILES['studentCsv']['tmp_name'];
            $mime_type = mime_content_type($csvFile);
            if ($mime_type !== 'text/plain' && $mime_type !== 'text/csv' && $mime_type !== 'application/csv') {
                $_SESSION['message'] = "Error: Invalid file type. Please upload a .csv file. (Detected: $mime_type)";
                header("Location: ../admin/manage_students.php");
                exit;
            }
            $file = fopen($csvFile, 'r');
            if ($file === false) {
                $_SESSION['message'] = "Error: Could not open uploaded file.";
                header("Location: ../admin/manage_students.php");
                exit;
            }

            $pdo->beginTransaction();
            $sql = "INSERT INTO students (index_number, name) VALUES (?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name)";
            $stmt = $pdo->prepare($sql);
            $successCount = 0;
            $errorCount = 0;

            try {
                fgetcsv($file); // Skip header
                while (($row = fgetcsv($file)) !== false) {
                    if (count($row) < 4) { $errorCount++; continue; }
                    $surname = trim($row[0]);
                    $first_name = trim($row[1]);
                    $other_name = trim($row[2]);
                    $index_number = trim($row[3]);
                    $full_name = trim("$surname $first_name $other_name");
                    if (empty($index_number) || empty($full_name)) { $errorCount++; continue; }
                    $stmt->execute([$index_number, $full_name]);
                    $successCount++;
                }
                $pdo->commit(); 
                $_SESSION['message'] = "Success: CSV processed. $successCount students added/updated. $errorCount rows skipped.";
            } catch (\Exception $e) {
                $pdo->rollBack(); 
                $_SESSION['message'] = "Error during CSV import: " . $e->getMessage();
            }
            fclose($file);
            header("Location: ../admin/manage_students.php");
            exit;

        // --- ACTION: addCourse ---
        case 'addCourse':
            $course_name = trim($_POST['course_name'] ?? '');
            if (!$course_name) {
                $_SESSION['message'] = "Error: Course name cannot be empty.";
            } else {
                try {
                    $sql = "INSERT INTO courses (course_name) VALUES (?)";
                    $pdo->prepare($sql)->execute([$course_name]);
                    $_SESSION['message'] = "Success: Course '$course_name' has been added.";
                } catch (\PDOException $e) {
                    if ($e->errorInfo[1] == 1062) {
                        $_SESSION['message'] = "Warning: A course with that name already exists.";
                    } else {
                        $_SESSION['message'] = "Error: " . $e->getMessage();
                    }
                }
            }
            header("Location: ../admin/manage_courses.php");
            exit;

        // --- ACTION: deleteCourse ---
        case 'deleteCourse':
            $course_id = $_POST['course_id'] ?? '';
            if (!$course_id) {
                $_SESSION['message'] = "Error: Invalid Course ID.";
            } else {
                try {
                    $pdo->beginTransaction();
                    $pdo->prepare("DELETE FROM attendance WHERE course_id = ?")->execute([$course_id]);
                    $pdo->prepare("DELETE FROM courses WHERE id = ?")->execute([$course_id]);
                    $pdo->commit();
                    $_SESSION['message'] = "Success: Course and all its attendance records have been deleted.";
                } catch (\PDOException $e) {
                    $pdo->rollBack();
                    $_SESSION['message'] = "Error: " . $e->getMessage();
                }
            }
            header("Location: ../admin/manage_courses.php");
            exit;

        // --- ACTION: searchRecords ---
        case 'searchRecords':
            header('Content-Type: application/json');
            $courseId = $_GET['courseId'] ?? null;
            $studentId = $_GET['studentId'] ?? null;
            $params = [];
            $sql = "SELECT s.name as student_name, c.course_name, a.timestamp, a.ip_address 
                    FROM attendance a
                    JOIN students s ON s.id = a.student_id
                    JOIN courses c ON c.id = a.course_id";
            $conditions = [];
            if ($studentId && $studentId !== 'null') { 
                $conditions[] = "a.student_id = ?";
                $params[] = $studentId;
            }
            if ($courseId && $courseId !== 'null') { 
                $conditions[] = "a.course_id = ?";
                $params[] = $courseId;
            }
            if (count($conditions) > 0) {
                $sql .= " WHERE " . implode(" AND ", $conditions);
            }
            $sql .= " ORDER BY a.timestamp DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            echo json_encode($stmt->fetchAll());
            break;

        // --- ACTION: exportCsv ---
        case 'exportCsv':
            $courseId = $_GET['courseId'] ?? '';
            if (!$courseId) {
                header('Content-Type: application/json');
                http_response_code(400);
                die(json_encode(['message' => 'Course ID required.']));
            }
            $stmt = $pdo->prepare("SELECT course_name FROM courses WHERE id = ?");
            $stmt->execute([$courseId]);
            $course = $stmt->fetch();
            $courseName = $course ? str_replace(' ', '_', $course['course_name']) : 'Export';
            $stmt = $pdo->query("SELECT id, name, index_number FROM students ORDER BY name");
            $students = $stmt->fetchAll();
            $stmt = $pdo->prepare("SELECT student_id, timestamp, ip_address FROM attendance WHERE course_id = ?");
            $stmt->execute([$courseId]);
            $records = $stmt->fetchAll();
            $dateSet = [];
            $ipLog = []; 
            foreach ($records as $r) {
                $date = date('Y-m-d', strtotime($r['timestamp']));
                $dateSet[$date] = true;
                $ipLog[$date][$r['ip_address']][] = $r['student_id'];
            }
            $dates = array_keys($dateSet);
            sort($dates);
            $grid = [];
            $headers = ['ID', 'Name'];
            foreach ($dates as $date) {
                $headers[] = $date;
            }
            foreach ($students as $student) {
                $row = ['ID' => $student['index_number'], 'Name' => $student['name']];
                foreach ($dates as $date) {
                    $entry = null;
                    foreach ($records as $r) {
                        if ($r['student_id'] == $student['id'] && date('Y-m-d', strtotime($r['timestamp'])) == $date) {
                            $entry = $r;
                            break;
                        }
                    }
                    if ($entry) {
                        $ip = $entry['ip_address'];
                        $isDuplicate = (count($ipLog[$date][$ip] ?? []) > 1);
                        $row[$date] = "P (IP: " . $ip . ($isDuplicate ? " !)" : ")");
                    } else {
                        $row[$date] = "A";
                    }
                }
                $grid[] = $row;
            }
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $courseName . '_Attendance.csv"');
            if (empty($grid)) { echo "No attendance data found for this course."; exit; }
            $output = fopen('php://output', 'w');
            fputcsv($output, $headers);
            foreach ($grid as $row) {
                fputcsv($output, $row);
            }
            fclose($output);
            exit;

        // --- DEFAULT (Unknown Action) ---
        default:
            header('Content-Type: application/json');
            http_response_code(400);
            echo json_encode(['message' => 'Invalid action.']);
            break;
    }
} catch (\PDOException $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode(['message' => 'Database error: ' . $e->getMessage()]);
}