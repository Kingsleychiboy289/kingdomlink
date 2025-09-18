<?php
session_start();
require_once __DIR__ . '/../core/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['mentee_name'] ?? '');
    $email = trim($_POST['mentee_email'] ?? '');
    $user_id = $_SESSION['user']['id'] ?? null;

    if (empty($name) || empty($email) || !$user_id) {
        die("Missing information.");
    }

    try {
        $stmt = $conn->prepare("INSERT INTO mentees (name, email, added_by) VALUES (?, ?, ?)");
        $stmt->execute([$name, $email, $user_id]);

        header("Location: /kingdomlink/dashboard/index.php?mentee_added=1");
        exit;
    } catch (PDOException $e) {
        die("Failed to add mentee: " . $e->getMessage());
    }
} else {
    echo "Invalid request.";
}
