<?php
session_start();
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/helpers.php';

$user = currentUser();
if (!$user) {
  header("Location: ../auth/login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Groups - KingdomLink</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="max-w-6xl mx-auto py-10 px-6">
    <h1 class="text-3xl font-bold text-purple-700 mb-6">🛡️ My Groups</h1>

    <?php if (empty($groups)): ?>
      <p class="text-gray-500">You haven't created any groups yet.</p>
    <?php else: ?>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach ($groups as $group): ?>
          <div class="bg-white p-5 rounded-lg shadow hover:shadow-md transition">
            <h2 class="text-xl font-bold text-purple-700 mb-1"><?= htmlspecialchars($group['name']) ?></h2>
            <p class="text-gray-600 mb-3"><?= htmlspecialchars($group['description']) ?></p>
            <div class="text-sm text-gray-500 mb-2">Created: <?= date("M j, Y", strtotime($group['created_at'])) ?></div>
            <div class="flex space-x-2">
              <a href="chat.php?group_id=<?= $group['id'] ?>"
                 class="bg-green-600 hover:bg-green-700 text-white text-sm px-4 py-2 rounded">💬 Open Chat</a>
              <form method="POST" action="../api/groups/delete_group.php" onsubmit="return confirm('Delete this group?')">
                <input type="hidden" name="group_id" value="<?= $group['id'] ?>">
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-sm px-4 py-2 rounded">🗑 Delete</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
