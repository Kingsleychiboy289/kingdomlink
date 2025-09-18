<?php
session_start();
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../config/database.php';

$user = currentUser();
 if (!$user || $user['role'] !== 'mentor') {
   header("Location: ../auth/login.php");
   exit;
 }

// Fetch mentees
$stmt = $pdo->prepare("
  SELECT u.id, u.name, u.email, u.created_at 
  FROM users u 
  INNER JOIN mentor_mentees mm ON mm.mentee_id = u.id 
  WHERE mm.mentor_id = ?
  ORDER BY u.created_at DESC
");
$stmt->execute([$user['id']]);
$mentees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>My Mentees • KingdomLink</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-100 to-white min-h-screen text-gray-800">
  <div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
      <h1 class="text-3xl font-bold text-blue-700">👥 My Mentees</h1>
      <a href="index.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">← Back to Dashboard</a>
    </div>

    <?php if (count($mentees) === 0): ?>
      <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg shadow">
        You have not added any mentees yet.
      </div>
    <?php else: ?>
      <div class="overflow-x-auto rounded-lg shadow">
        <table class="min-w-full bg-white divide-y divide-gray-200">
          <thead class="bg-blue-600 text-white">
            <tr>
              <th class="px-6 py-3 text-left text-sm font-semibold">Avatar</th>
              <th class="px-6 py-3 text-left text-sm font-semibold">Name</th>
              <th class="px-6 py-3 text-left text-sm font-semibold">Email</th>
              <th class="px-6 py-3 text-left text-sm font-semibold">Date Joined</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <?php foreach ($mentees as $mentee): ?>
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                  <img src="https://ui-avatars.com/api/?name=<?= urlencode($mentee['name']) ?>&background=3b82f6&color=fff&rounded=true&size=32" class="rounded-full w-8 h-8" />
                </td>
                <td class="px-6 py-4 font-medium text-gray-700"><?= htmlspecialchars($mentee['name']) ?></td>
                <td class="px-6 py-4 text-sm text-gray-600"><?= htmlspecialchars($mentee['email']) ?></td>
                <td class="px-6 py-4 text-sm text-gray-500"><?= date('M j, Y', strtotime($mentee['created_at'])) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
