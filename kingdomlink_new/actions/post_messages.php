<?php
session_start();
require_once __DIR__ . '/../core/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user']['id'] ?? null;
    $group_id = $_POST['group_id'] ?? null;
    $message = trim($_POST['message'] ?? '');

    if (!$user_id || !$group_id || !$message) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields.']);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO messages (group_id, user_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$group_id, $user_id, $message]);

        echo json_encode(['status' => 'success']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
