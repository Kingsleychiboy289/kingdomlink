<?php
require_once(__DIR__ . '/../../core/database.php');
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'mentee') {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user']['id'];
$data = json_decode(file_get_contents('php://input'), true);
$groupId = trim($data['group_id'] ?? '');

if (!$groupId) {
    echo json_encode(['status' => 'error', 'message' => 'Group ID is required.']);
    exit;
}

// Check if group exists
$stmt = $pdo->prepare("SELECT id FROM groups WHERE id = ?");
$stmt->execute([$groupId]);
$group = $stmt->fetch();

if (!$group) {
    echo json_encode(['status' => 'error', 'message' => 'Group not found.']);
    exit;
}

// Check if user already in group
$stmt = $pdo->prepare("SELECT id FROM group_members WHERE group_id = ? AND user_id = ?");
$stmt->execute([$groupId, $userId]);
$exists = $stmt->fetch();

if ($exists) {
    echo json_encode(['status' => 'error', 'message' => 'You are already in this group.']);
    exit;
}

// Join the group
$stmt = $pdo->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
$stmt->execute([$groupId, $userId]);

echo json_encode(['status' => 'success', 'message' => 'Group joined successfully!']);
