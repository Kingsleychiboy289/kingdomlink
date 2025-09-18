<?php
require_once __DIR__ . '/../../core/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $question_id = $_POST['question_id'];
  $answer = trim($_POST['answer']);

  $stmt = $pdo->prepare("UPDATE questions SET answer = ?, answered_at = NOW() WHERE id = ?");
  $success = $stmt->execute([$answer, $question_id]);

  header("Location: /kingdomlink/dashboard/mentor/index.php");
  exit;
}
?>
