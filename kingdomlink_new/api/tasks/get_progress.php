// /kingdomlink/api/tasks/get_progress.php
<?php
require_once __DIR__ . '/../../core/database.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentee') {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$menteeId = $_SESSION['user']['id'];

try {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total, SUM(status = 'completed') as completed FROM tasks WHERE mentee_id = ?");
    $stmt->execute([$menteeId]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $total = (int)$result['total'];
    $completed = (int)$result['completed'];
    $percent = $total > 0 ? round(($completed / $total) * 100) : 0;

    echo json_encode(['success' => true, 'total' => $total, 'completed' => $completed, 'percent' => $percent]);
} catch (Exception $e) {
    echo json_encode(['error' => 'Error fetching progress']);
}
