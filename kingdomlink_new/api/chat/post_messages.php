<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../../core/database.php';

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);
$senderId = $_SESSION['user']['id'];
$recipientId = isset($input['recipient_id']) ? intval($input['recipient_id']) : 0;
$message = isset($input['message']) ? trim($input['message']) : '';

if ($recipientId <= 0 || $message === '') {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO messages (sender_id, recipient_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$senderId, $recipientId, $message]);
    echo json_encode(['success' => true, 'message' => 'Message sent successfully']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'DB Error: ' . $e->getMessage()]);
}
