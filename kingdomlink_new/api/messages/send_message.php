<?php
require_once __DIR__ . '/../../core/database.php';
require_once __DIR__ . '/../../core/Session.php';

header('Content-Type: application/json');

$user = currentUser();
if (!$user) {
  http_response_code(401);
  echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$group_id = $data['group_id'] ?? null;
$message = trim($data['message'] ?? '');

if (!$group_id || !$message) {
  echo json_encode(['status' => 'error', 'message' => 'Missing data']);
  exit;
}

try {
  $stmt = $pdo->prepare("INSERT INTO messages (group_id, sender_id, message, created_at) VALUES (?, ?, ?, NOW())");
  $stmt->execute([$group_id, $user['id'], $message]);
  echo json_encode(['status' => 'success']);
} catch (Exception $e) {
  echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
