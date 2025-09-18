<?php
require_once __DIR__ . '/../../core/database.php';
session_start();

$sender_id = $_SESSION['user']['id'];
$receiver_id = $_GET['receiver_id'] ?? 0;

$stmt = $pdo->prepare("
  SELECT * FROM private_messages
  WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?)
  ORDER BY created_at ASC
");
$stmt->execute([$sender_id, $receiver_id, $receiver_id, $sender_id]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
