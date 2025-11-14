<?php
header('Content-Type: application/json');

// --- THE FIX: Hard-coded absolute path ---
require 'C:/xampp/htdocs/attendance_app/config/database.php';

try {
    $stmt = $pdo->query("SELECT id, course_name FROM courses WHERE is_active = 1 ORDER BY course_name");
    $courses = $stmt->fetchAll();
    echo json_encode($courses);
    
} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Database error in get_courses: ' . $e->getMessage()]);
}