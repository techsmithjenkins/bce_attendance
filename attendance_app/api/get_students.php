<?php
header('Content-Type: application/json');

// --- THE FIX: Hard-coded absolute path ---
// This path is explicit and cannot be wrong.
require 'C:/xampp/htdocs/attendance_app/config/database.php';

try {
    $stmt = $pdo->query("SELECT id, name, index_number FROM students ORDER BY name");
    $students = $stmt->fetchAll();
    echo json_encode($students);

} catch (\PDOException $e) {
    http_response_code(500);
    echo json_encode(['message' => 'Database error in get_students: ' . $e->getMessage()]);
}