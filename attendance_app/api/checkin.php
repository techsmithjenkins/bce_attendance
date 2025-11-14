<?php
// Handles the student check-in
header('Content-Type: application/json');
// --- USE THE ABSOLUTE PATH ---
require $_SERVER['DOCUMENT_ROOT'] . '/attendance_app/config/database.php';

// Get the posted data
$data = json_decode(file_get_contents('php://input'));

if (!$data || !isset($data->studentId) || !isset($data->courseId)) {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid input.']);
    exit;
}

$studentId = $data->studentId;
$courseId = $data->courseId;
$ip_address = $_SERVER['REMOTE_ADDR']; // Get client IP

try {
    // 1. Check if the course is active
    $stmt = $pdo->prepare("SELECT is_active FROM courses WHERE id = ?");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch();

    if (!$course) {
        http_response_code(404);
        echo json_encode(['message' => 'Course not found.']);
        exit;
    }

    if ($course['is_active'] == 0) {
        http_response_code(403); // Forbidden
        echo json_encode(['message' => 'This course is not open for check-in.']);
        exit;
    }

    // 2. If active, insert the attendance record
    $sql = "INSERT INTO attendance (student_id, course_id, timestamp, ip_address) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$studentId, $courseId, date('Y-m-d H:i:s'), $ip_address]);

    echo json_encode(['message' => 'Successfully checked in!']);

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Database error: ' . $e->getMessage()]);
}