<?php
require_once __DIR__ . '/../../core/database.php';
header('Content-Type: application/json');

// Bypass authentication check (for testing only)

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['mentee_id'], $data['title'], $data['description'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
    exit;
}

$mentee_id   = $data['mentee_id'];
$title       = trim($data['title']);
$description = trim($data['description']);

// Default status and progress
$status = 'pending';
$progress = 0;

try {
    $stmt = $pdo->prepare("INSERT INTO tasks (mentee_id, title, description, status, progress, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$mentee_id, $title, $description, $status, $progress]);

    echo json_encode(['success' => true, 'message' => 'Task assigned successfully.']);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'DB Error: ' . $e->getMessage()]);
}
