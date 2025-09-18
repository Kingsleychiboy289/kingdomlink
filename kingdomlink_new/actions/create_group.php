<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../core/database.php';

try {
    if (!isset($pdo)) {
        throw new Exception("Database connection not available.");
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input) || !isset($input['group_name'])) {
        echo json_encode(['status' => 'error', 'message' => 'Group name is required.']);
        exit;
    }

    $groupName = trim($input['group_name']);
    $userId = $_SESSION['user']['id'] ?? null;

    if (!$userId) {
        echo json_encode(['status' => 'error', 'message' => 'User not authenticated.']);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO groups (name, created_by) VALUES (?, ?)');
    $stmt->execute([$groupName, $userId]);

    echo json_encode(['status' => 'success', 'message' => 'Group created successfully.']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
