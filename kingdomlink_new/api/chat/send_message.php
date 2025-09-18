<?php
require_once __DIR__ . '/../../../core/database.php';
session_start();

header('Content-Type: application/json');

ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$user = $_SESSION['user'];
$sender_id    = $user['id'];
$sender_role  = $user['role'];

$data = json_decode(file_get_contents("php://input"), true);

// Make sure all required fields are present
if (
    !isset($data['receiver_id']) || 
    !isset($data['receiver_role']) || 
    !isset($data['message']) || 
    empty(trim($data['message']))
) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

$receiver_id   = $data['receiver_id'];
$receiver_role = $data['receiver_role'];
$message       = trim($data['message']);
$recipientId = $data['recipient_id'] ?? null;

try {
    $stmt = $pdo->prepare("
        INSERT INTO messages (sender_id, sender_role, recipient_id, receiver_role, message)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$sender_id, $sender_role, $receiver_id, $receiver_role, $message]);

    echo json_encode(['success' => true, 'message' => 'Message sent']);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'DB Error: ' . $e->getMessage()
    ]);
}
