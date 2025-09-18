<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../../core/database.php';

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$currentUserId = $_SESSION['user']['id'];
$recipientId = isset($_GET['recipient_id']) ? intval($_GET['recipient_id']) : 0;

if ($recipientId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid recipient ID']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT m.*, u.name AS sender_name
        FROM messages m
        JOIN users u ON m.sender_id = u.id
        WHERE (m.sender_id = :user1 AND m.recipient_id = :user2)
           OR (m.sender_id = :user2 AND m.recipient_id = :user1)
        ORDER BY m.created_at ASC
    ");
    $stmt->execute([
        'user1' => $currentUserId,
        'user2' => $recipientId
    ]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true, 'messages' => $messages]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'DB Error: ' . $e->getMessage()]);
}
