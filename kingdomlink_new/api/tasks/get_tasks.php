<?php
// api/tasks/get_tasks.php
require_once '../../config/db.php'; // your DB connection

session_start();
$userId = $_SESSION['user']['id'] ?? null;

if (!$userId) {
  http_response_code(401);
  echo json_encode(['error' => 'Unauthorized']);
  exit;
}

$stmt = $pdo->prepare("SELECT id, title, status FROM tasks WHERE mentee_id = ?");
$stmt->execute([$userId]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($tasks);
