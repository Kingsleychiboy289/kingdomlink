<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../../core/database.php';

try {
    if (!isset($pdo)) {
        throw new Exception("Database connection failed.");
    }

    $input = json_decode(file_get_contents('php://input'), true);
    if (!isset($input['name'], $input['email'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing information.']);
        exit;
    }

    $name = trim($input['name']);
    $email = trim($input['email']);
    $mentorId = $_SESSION['user']['id'] ?? null;

    if (!$mentorId) {
        echo json_encode(['status' => 'error', 'message' => 'User not authenticated.']);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO mentees (mentor_id, name, email) VALUES (?, ?, ?)");
    $stmt->execute([$mentorId, $name, $email]);

    echo json_encode(['status' => 'success', 'message' => 'Mentee added successfully.']);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error: ' . $e->getMessage()]);
}
