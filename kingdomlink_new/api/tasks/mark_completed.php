// /kingdomlink/api/tasks/mark_completed.php
<?php
require_once __DIR__ . '/../../core/database.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentee') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$taskId = $data['task_id'] ?? null;

if (!$taskId) {
    echo json_encode(['error' => 'Task ID required']);
    exit;
}

try {
    // Verify task belongs to mentee
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND mentee_id = ?");
    $stmt->execute([$taskId, $_SESSION['user']['id']]);
    $task = $stmt->fetch();

    if (!$task) {
        echo json_encode(['error' => 'Invalid task']);
        exit;
    }

    $stmt = $pdo->prepare("UPDATE tasks SET status = 'completed' WHERE id = ?");
    $stmt->execute([$taskId]);

    echo json_encode(['success' => true, 'message' => 'Task marked as completed']);
} catch (Exception $e) {
    echo json_encode(['error' => 'Failed to update task']);
}
