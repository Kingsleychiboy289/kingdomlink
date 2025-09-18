<?php
session_start();
require_once __DIR__ . '/../core/database.php';

header('Content-Type: application/json');

$group_id = $_GET['group_id'] ?? null;

if (!$group_id) {
    echo json_encode(['status' => 'error', 'message' => 'Group ID is required.']);
    exit;
}

try {
    $stmt = $conn->prepare("
        SELECT messages.*, users.name AS sender_name
        FROM messages
        JOIN users ON messages.user_id = users.id
        WHERE group_id = ?
        ORDER BY messages.created_at ASC
    ");
    $stmt->execute([$group_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(['status' => 'success', 'messages' => $messages]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
