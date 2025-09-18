<?php
require_once '../../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user']['id'] ?? null;
    $verse = $_POST['verse'] ?? '';
    $description = $_POST['description'] ?? '';

    if (!$user_id || !$verse || !$description) {
        echo json_encode(['status' => 'error', 'message' => 'Missing fields']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO verses (user_id, verse, description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $verse, $description);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Verse posted successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to post verse']);
    }

    $stmt->close();
    $conn->close();
}
