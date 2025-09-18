<?php
require_once __DIR__ . '/../../core/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$role = $data['role'] ?? '';

if (!$name || !$email || !$password || !$role) {
  echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
  exit;
}

// Check if email already exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
  echo json_encode(['status' => 'error', 'message' => 'Oops! Email already registered.']);
  exit;
}

// Insert user
$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$success = $stmt->execute([$name, $email, $hashed, $role]);

if ($success) {
  echo json_encode(['status' => 'success', 'message' => 'Registration successful.']);
} else {
  echo json_encode(['status' => 'error', 'message' => 'Something went wrong.']);
}
