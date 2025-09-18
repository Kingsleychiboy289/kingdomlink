<?php
require_once '../../core/database.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
  echo json_encode(['success' => false, 'error' => 'Not authenticated']);
  exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$question = trim($data['question'] ?? '');

if ($question === '') {
  echo json_encode(['success' => false, 'error' => 'Empty question']);
  exit;
}

$stmt = $pdo->prepare("INSERT INTO mentor_questions (mentee_id, question) VALUES (?, ?)");
$stmt->execute([$_SESSION['user']['id'], $question]);

echo json_encode(['success' => true]);
