<?php
require_once __DIR__ . '/../../core/database.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentor') {
    echo json_encode(['error' => 'Only mentors can assign tasks.']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$menteeId = $data['mentee_id'] ?? null;
$title = trim($data['title'] ?? '');

if (!$menteeId || !$title) {
    echo json_encode(['error' => 'Missing title or mentee_id']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO tasks (mentee_id, title) VALUES (?, ?)");
    $stmt->execute([$menteeId, $title]);
    echo json_encode(['success' => true, 'message' => 'Task assigned successfully']);
} catch (Exception $e) {
    echo json_encode(['error' => 'Could not assign task.']);
}
