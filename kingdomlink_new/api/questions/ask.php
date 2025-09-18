<?php
require_once __DIR__ . '/../../core/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $mentee_id = $_POST['mentee_id'];
  $question = trim($_POST['question']);

  if (!$mentee_id || !$question) {
    echo json_encode(['success' => false, 'error' => 'Missing data']);
    exit;
  }

  // Get assigned mentor ID
  $stmt = $pdo->prepare("SELECT mentor_id FROM mentee_mentor WHERE mentee_id = ?");
  $stmt->execute([$mentee_id]);
  $mentor_id = $stmt->fetchColumn();

  if (!$mentor_id) {
    echo json_encode(['success' => false, 'error' => 'No mentor assigned']);
    exit;
  }

  $stmt = $pdo->prepare("INSERT INTO questions (mentee_id, mentor_id, question) VALUES (?, ?, ?)");
  $success = $stmt->execute([$mentee_id, $mentor_id, $question]);

  echo json_encode(['success' => $success]);
}
?>
