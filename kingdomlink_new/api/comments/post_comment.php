<?php
header('Content-Type: application/json');
session_start();

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../core/Session.php';

$user = currentUser();
if (!$user) {
  http_response_code(401);
  echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$verse_id = $data['verse_id'] ?? null;
$comment = trim($data['comment'] ?? '');

if (!$verse_id || !$comment) {
  http_response_code(400);
  echo json_encode(['status' => 'error', 'message' => 'Invalid data']);
  exit;
}

try {
  $stmt = $pdo->prepare("INSERT INTO comments (user_id, verse_id, comment, created_at) VALUES (?, ?, ?, NOW())");
  $stmt->execute([$user['id'], $verse_id, $comment]);

  echo json_encode(['status' => 'success', 'message' => 'Comment posted']);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
}
