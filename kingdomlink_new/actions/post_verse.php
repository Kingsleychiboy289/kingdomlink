<?php
session_start();
require_once __DIR__ . '/../core/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $verse = trim($_POST['verse'] ?? '');
    $reference = trim($_POST['reference'] ?? '');
    $user_id = $_SESSION['user']['id'] ?? null;

    if (empty($verse) || empty($reference) || !$user_id) {
        die("Missing fields.");
    }

    try {
        $stmt = $conn->prepare("INSERT INTO verses (verse, reference, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$verse, $reference, $user_id]);

        header("Location: /kingdomlink/dashboard/index.php?verse_posted=1");
        exit;
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    echo "Invalid request.";
}
