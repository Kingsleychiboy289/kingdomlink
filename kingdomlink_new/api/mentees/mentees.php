<?php
session_start();
require_once __DIR__ . '/../core/database.php';

if (!isset($_SESSION['user'])) {
    header('Location: /kingdomlink/auth/login.php');
    exit;
}

$userId = $_SESSION['user']['id'];

// Fetch mentees from DB
$stmt = $conn->prepare("SELECT * FROM mentees WHERE added_by = ?");
$stmt->execute([$userId]);
$mentees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Mentees - KingdomLink</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900 dark:bg-gray-900 dark:text-white">

  <div class="min-h-screen flex flex-col">
    <!-- Header -->
    <header class="bg-purple-700 text-white p-4 shadow-md">
      <h1 class="text-xl font-bold">My Mentees</h1>
    </header>

    <!-- Main -->
    <main class="flex-1 p-6">
      <?php if (count($mentees) === 0): ?>
        <div class="text-center text-gray-500 mt-12">
          <p>You haven't added any mentees yet.</p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <?php foreach ($mentees as $mentee): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4 border border-gray-200 dark:border-gray-700">
              <h2 class="text-lg font-semibold mb-1"><?= htmlspecialchars($mentee['name']) ?></h2>
              <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Email:</strong> <?= htmlspecialchars($mentee['email']) ?></p>
              <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Phone:</strong> <?= htmlspecialchars($mentee['phone']) ?></p>
              <p class="text-sm text-gray-600 dark:text-gray-300"><strong>Added:</strong> <?= date('F j, Y', strtotime($mentee['created_at'])) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>

</body>
</html>
