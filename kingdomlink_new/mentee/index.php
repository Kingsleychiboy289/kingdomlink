<?php
require_once __DIR__ . '/../core/database.php';
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: /kingdomlink/auth/login.php");
  exit;
}

$user = $_SESSION['user'];

// Fetch assigned mentor ID
$mentorId = null;
if ($user['role'] === 'mentee') {
  $stmt = $pdo->prepare("SELECT mentor_id FROM mentor_mentee WHERE mentee_id = ?");
  $stmt->execute([$user['id']]);
  $mentorId = $stmt->fetchColumn();
}

// Handle Join Group Submission
$joinGroupSuccess = null;
$joinGroupError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['group_name'])) {
  $groupName = trim($_POST['group_name']);

  $stmt = $pdo->prepare("SELECT id FROM groups WHERE name = ?");
  $stmt->execute([$groupName]);
  $group = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($group) {
    $check = $pdo->prepare("SELECT * FROM group_members WHERE mentee_id = ? AND group_id = ?");
    $check->execute([$user['id'], $group['id']]);

    if (!$check->fetch()) {
      $insert = $pdo->prepare("INSERT INTO group_members (mentee_id, group_id) VALUES (?, ?)");
      $insert->execute([$user['id'], $group['id']]);
      $joinGroupSuccess = "🎉 You’ve joined the group '{$groupName}'!";
    } else {
      $joinGroupError = "You’re already a member of '{$groupName}'.";
    }
  } else {
    $joinGroupError = "Group not found.";
  }
}

// Fetch tasks
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE mentee_id = ?");
$stmt->execute([$user['id']]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Stats
$assignedTasks = count($tasks);
$completedTasks = count(array_filter($tasks, fn($t) => $t['status'] === 'completed'));
$mentorMessages = 3;
$versesRead = 5;
$progressPercent = ($assignedTasks > 0) ? round(($completedTasks / $assignedTasks) * 100) : 0;
$scriptureOfTheDay = "Proverbs 3:5 – Trust in the LORD with all your heart and lean not on your own understanding.";
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <title>Mentee Dashboard | KingdomLink</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>function toggleDarkMode() {document.documentElement.classList.toggle('dark');}</script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-white transition-all duration-300">

<!-- Navbar -->
<nav class="bg-white dark:bg-gray-800 shadow p-4 flex justify-between items-center">
  <h1 class="text-xl font-bold text-indigo-600 dark:text-indigo-300">KingdomLink Mentee Dashboard</h1>
  <div class="flex gap-3">
    <button onclick="toggleDarkMode()" class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">Toggle Dark</button>
    <a href="../auth/logout.php" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Logout</a>
  </div>
</nav>

<!-- Hero -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-700 text-white py-10 px-6 rounded-b-3xl shadow-lg mb-10">
  <div class="max-w-4xl mx-auto text-center">
    <h2 class="text-3xl font-bold mb-2">Welcome back, <?= htmlspecialchars($user['name']) ?> 👋</h2>
    <p class="text-lg">You are chosen for Kingdom purpose. Stay committed to your growth journey.</p>
  </div>
</section>

<!-- Scripture of the Day -->
<section class="max-w-4xl mx-auto mb-10 px-4">
  <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow border-l-4 border-yellow-400">
    <h3 class="text-xl font-semibold mb-2 text-yellow-500">📖 Scripture of the Day</h3>
    <p class="italic"><?= $scriptureOfTheDay ?></p>
  </div>
</section>

<!-- Stats -->
<section class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 px-4">
  <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow">
    <p class="text-sm text-gray-500 dark:text-gray-400">Assigned Tasks</p>
    <h3 class="text-3xl font-bold"><?= $assignedTasks ?></h3>
  </div>
  <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow">
    <p class="text-sm text-gray-500 dark:text-gray-400">Completed Tasks</p>
    <h3 class="text-3xl font-bold"><?= $completedTasks ?></h3>
  </div>
  <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow">
    <p class="text-sm text-gray-500 dark:text-gray-400">Verses Read</p>
    <h3 class="text-3xl font-bold"><?= $versesRead ?></h3>
  </div>
  <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow">
    <p class="text-sm text-gray-500 dark:text-gray-400">Mentor Messages</p>
    <h3 class="text-3xl font-bold"><?= $mentorMessages ?></h3>
  </div>
</section>

<!-- Progress -->
<section class="max-w-4xl mx-auto mb-10 px-4">
  <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h3 class="text-xl font-semibold mb-4">Your Progress</h3>
    <div class="w-full bg-gray-300 dark:bg-gray-700 rounded-full h-4 mb-2">
      <div class="bg-green-500 h-4 rounded-full transition-all duration-500" style="width: <?= $progressPercent ?>%;"></div>
    </div>
    <p class="text-sm text-gray-600 dark:text-gray-300"><?= $progressPercent ?>% completed</p>
  </div>
</section>

<!-- Tasks -->
<section class="max-w-4xl mx-auto mb-10 px-4">
  <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
    <h3 class="text-xl font-semibold mb-4">📋 Assigned Tasks</h3>
    <?php if ($assignedTasks > 0): ?>
      <ul class="space-y-4">
        <?php foreach ($tasks as $task): ?>
          <li class="flex items-center justify-between bg-gray-100 dark:bg-gray-700 p-4 rounded-md">
            <span><?= htmlspecialchars($task['title']) ?></span>
            <span class="text-xs px-3 py-1 rounded-full
              <?= $task['status'] === 'completed' ? 'bg-green-600 text-white' : 'bg-yellow-500 text-white' ?>">
              <?= ucfirst($task['status']) ?>
            </span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p class="text-gray-500 dark:text-gray-400">No tasks assigned yet. Check back soon!</p>
    <?php endif; ?>
  </div>
</section>

<!-- Action Center -->
<section class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10 px-4">

  <!-- Join Group -->
  <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow hover:shadow-xl transition">
    <h3 class="font-semibold mb-2">Join a Group</h3>
    <p class="text-sm mb-3 text-gray-500 dark:text-gray-400">Search and connect with a discipleship group.</p>
    <?php if ($joinGroupSuccess): ?>
      <p class="text-green-500 text-sm mb-2"><?= $joinGroupSuccess ?></p>
    <?php elseif ($joinGroupError): ?>
      <p class="text-red-500 text-sm mb-2"><?= $joinGroupError ?></p>
    <?php endif; ?>
    <form method="POST" class="space-y-2">
      <input type="text" name="group_name" placeholder="Enter group name" required class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:border-gray-600">
      <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 w-full">Join</button>
    </form>
  </div>

  <!-- Chat Mentor -->
  <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow hover:shadow-xl transition">
    <h3 class="font-semibold mb-2">Chat Mentor</h3>
    <p class="text-sm mb-3 text-gray-500 dark:text-gray-400">Ask for guidance or prayer.</p>
    <?php if ($mentorId): ?>
      <a href="/kingdomlink/chat.php?recipient_id=<?= $mentorId ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Message Mentor</a>
    <?php else: ?>
      <p class="text-red-500 text-sm">No mentor assigned yet.</p>
    <?php endif; ?>
  </div>

  <!-- View Verses -->
  <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow hover:shadow-xl transition">
    <h3 class="font-semibold mb-2">View Verses</h3>
    <p class="text-sm mb-3 text-gray-500 dark:text-gray-400">Explore Bible verses shared with you.</p>
    <a href="verses.php" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Open</a>
  </div>

  <!-- Ask a Question -->
  <div class="bg-white dark:bg-gray-800 p-5 rounded-xl shadow hover:shadow-xl transition">
    <h3 class="font-semibold mb-2">Ask a Question</h3>
    <p class="text-sm mb-3 text-gray-500 dark:text-gray-400">Need help understanding something?</p>
    <button onclick="document.getElementById('askQuestionModal').classList.remove('hidden')" class="bg-orange-500 text-white px-4 py-2 rounded hover:bg-orange-600">Ask</button>
  </div>
</section>

<!-- Ask Question Modal -->
<div id="askQuestionModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-60 hidden z-50">
  <div class="bg-white dark:bg-gray-800 p-6 rounded-lg w-full max-w-lg">
    <h2 class="text-lg font-semibold mb-4">Ask Your Mentor</h2>
    <form id="askQuestionForm">
      <textarea name="question" class="w-full p-3 rounded bg-gray-100 dark:bg-gray-700 dark:text-white" placeholder="Type your question here..." required></textarea>
      <input type="hidden" name="mentee_id" value="<?= $_SESSION['user']['id'] ?>">
      <button type="submit" class="mt-4 bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Send</button>
      <button type="button" onclick="document.getElementById('askQuestionModal').classList.add('hidden')" class="mt-4 ml-2 text-sm text-gray-500 hover:underline">Cancel</button>
    </form>
  </div>
</div>

<!-- Footer -->
<footer class="text-center text-gray-500 text-sm py-8">
  <p>🕊️ KingdomLink — Empowering Kingdom Ambassadors | <?= date('Y') ?></p>
</footer>

<script>
document.getElementById('askQuestionForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  const response = await fetch('/kingdomlink/api/questions/ask.php', {
    method: 'POST',
    body: formData
  });
  const result = await response.json();
  if (result.success) {
    alert("Question sent!");
    document.getElementById('askQuestionModal').classList.add('hidden');
  } else {
    alert("Failed to send question.");
  }
});
</script>

</body>
</html>
