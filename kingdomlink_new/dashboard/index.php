<?php
require_once __DIR__ . '/../core/database.php';


session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /kingdomlink/auth/login.php');
    exit;
}

if (!isset($pdo)) {
    die("Database connection not available.");
}

try {
    $totalUsers   = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $totalGroups  = $pdo->query("SELECT COUNT(*) FROM groups")->fetchColumn();
    $totalMentees = $pdo->query("SELECT COUNT(*) FROM mentees")->fetchColumn();
    $totalTasks   = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
} catch (PDOException $e) {
    die("Database query failed: " . $e->getMessage());
}

$mentorId = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT q.id, m.name AS mentee_name, q.question FROM questions q JOIN mentees m ON q.mentee_id = m.id WHERE q.mentor_id = ? AND q.answer IS NULL ORDER BY q.created_at DESC");
$stmt->execute([$mentorId]);
$questions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KingdomLink Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/alpinejs" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/tsparticles@2.11.1/tsparticles.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <style>
    #particles { position: fixed; width: 100%; height: 100%; z-index: -1; }
    
    .glass {
      background: rgba(219, 234, 254, 0.25);
      box-shadow: 0 8px 32px 0 rgba(30, 58, 138, 0.37);
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      border: 1px solid rgba(59, 130, 246, 0.2);
    }
    
    /* New color scheme */
    :root {
      --primary-blue: #1e3a8a;
      --secondary-blue: #3b82f6;
      --accent-gold: #d97706;
      --accent-olive: #4b5563;
      --text-dark: #1f2937;
      --text-light: #f3f4f6;
    }
      transition: all 0.3s ease;
    }
    
    .glass:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 35px 0 rgba(31, 38, 135, 0.5);
    }
    
    @keyframes fade-in {
      0% { opacity: 0; }
      100% { opacity: 1; }
    }
    
    @keyframes slide-in-left {
      0% { transform: translateX(-50px); opacity: 0; }
      100% { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slide-in-right {
      0% { transform: translateX(50px); opacity: 0; }
      100% { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes bounce-in {
      0% { transform: scale(0.3); opacity: 0; }
      50% { transform: scale(1.05); opacity: 0.9; }
      70% { transform: scale(0.9); opacity: 1; }
      100% { transform: scale(1); opacity: 1; }
    }
    
    .fade-in { animation: fade-in 1s ease forwards; }
    .slide-in-left { animation: slide-in-left 1s ease forwards; }
    .slide-in-right { animation: slide-in-right 1s ease forwards; }
    .bounce-in { animation: bounce-in 1s ease forwards; }
    
    .gradient-btn {
      background: linear-gradient(45deg, #1e3a8a, #3b82f6);
      box-shadow: 0 4px 6px rgba(59, 130, 246, 0.25);
      background-size: 200% 200%;
      animation: gradient 5s ease infinite;
    }
    
    @keyframes gradient {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
  </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-white transition duration-300">
<div id="particles"></div>

<div class="flex min-h-screen">
  <!-- Sidebar -->
  <aside class="w-64 bg-white dark:bg-gray-800 p-5 shadow flex flex-col justify-between animate__animated animate__slideInLeft">
    <div>
      <div class="text-2xl font-bold text-blue-600 mb-6 bounce-in"><i class="fas fa-cross mr-2"></i>KingdomLink</div>
      <nav class="space-y-3">
        <a href="#" class="block px-4 py-2 rounded hover:bg-blue-200 dark:hover:bg-blue-700 transition-all duration-300"><i class="fas fa-home mr-2"></i> Dashboard</a>
        <!-- <a href="#" class="block px-4 py-2 rounded hover:bg-blue-200 dark:hover:bg-blue-700 transition-all duration-300"><i class="fas fa-users mr-2"></i> Groups</a> -->
        <!-- <a href="#" class="block px-4 py-2 rounded hover:bg-blue-200 dark:hover:bg-blue-700 transition-all duration-300"><i class="fas fa-user-friends mr-2"></i> Mentees</a> -->
        <!-- <a href="#" class="block px-4 py-2 rounded hover:bg-blue-200 dark:hover:bg-blue-700 transition-all duration-300"><i class="fas fa-tasks mr-2"></i> Tasks</a> -->
      </nav>
    </div>
    <div class="space-y-2 mt-10">
      <button onclick="openModal('menteeModal')" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded transition-all duration-300 hover:translate-y-1"><i class="fas fa-user-plus mr-2"></i> Add Mentee</button>
      <button onclick="openModal('taskModal')" class="w-full bg-yellow-600 hover:bg-yellow-700 text-white py-2 rounded transition-all duration-300 hover:translate-y-1"><i class="fas fa-clipboard-check mr-2"></i> Assign Task</button>
      <button onclick="window.location.href='/kingdomlink/auth/logout.php'" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded mt-2 transition-all duration-300 hover:translate-y-1"><i class="fas fa-sign-out-alt mr-2"></i> Logout</button>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-8 animate__animated animate__fadeIn">
    <div class="flex items-center justify-between mb-8" data-aos="fade-down" data-aos-duration="800">
      <h1 class="text-3xl font-bold bounce-in">Welcome back 👋</h1>
      <div class="flex items-center gap-4">
        <!-- <button onclick="document.documentElement.classList.toggle('dark')" class="px-2 py-1 bg-blue-500 text-white rounded">🌓</button> -->
        <div class="relative">
          <button id="notifBtn" class="text-xl transform transition-all duration-300 hover:scale-110" type="button">🔔</button>
          <div id="notifDropdown" class="absolute right-0 mt-2 bg-white dark:bg-gray-700 shadow rounded w-64 hidden">
            <p class="p-4 text-sm">No new notifications</p>
          </div>
        </div>
        <img src="/kingdomlink/public/images/avatar.png" alt="avatar" class="w-10 h-10 rounded-full border-2 border-blue-500 transform transition-all duration-300 hover:scale-110" />
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
      <div class="bg-white dark:bg-gray-800 p-6 rounded shadow text-center glass slide-in-left" data-aos="fade-up" data-aos-delay="100">
        <h2 class="text-xl font-bold text-blue-600"><?= $totalUsers ?></h2>
        <p class="text-sm">Users</p>
      </div>
      <div class="bg-white dark:bg-gray-800 p-6 rounded shadow text-center glass slide-in-left" data-aos="fade-up" data-aos-delay="200">
        <h2 class="text-xl font-bold text-blue-600"><?= $totalGroups ?></h2>
        <p class="text-sm">Groups</p>
      </div>
      <div class="bg-white dark:bg-gray-800 p-6 rounded shadow text-center glass slide-in-right" data-aos="fade-up" data-aos-delay="300">
        <h2 class="text-xl font-bold text-blue-600"><?= $totalMentees ?></h2>
        <p class="text-sm">Mentees</p>
        
      </div>
      <div class="bg-white dark:bg-gray-800 p-6 rounded shadow text-center glass slide-in-right" data-aos="fade-up" data-aos-delay="400">
        <h2 class="text-xl font-bold text-blue-600"><?= $totalTasks ?></h2>
        <p class="text-sm">Tasks</p>
      </div>
    </div>
  
    <!-- Chart -->
    <div class="bg-white dark:bg-gray-800 p-6 rounded shadow-lg mb-10" data-aos="fade-up" data-aos-duration="1000">
      <h2 class="text-xl font-semibold mb-4 text-blue-800 dark:text-blue-400">Activity Overview</h2>
      <canvas id="myChart" height="100" class="fade-in"></canvas>
    </div>
  
    <!-- Display Questions -->
    <div class="mt-8" data-aos="fade-up" data-aos-duration="800">
      <h2 class="text-xl font-bold mb-4 text-blue-800 dark:text-blue-400">Unanswered Questions</h2>
      <?php foreach ($questions as $q): ?>
        <div class="bg-white dark:bg-gray-800 p-4 mb-4 rounded shadow-md border-l-4 border-yellow-500 transform transition-all duration-300 hover:translate-x-2 hover:shadow-lg">
          <p><strong class="text-blue-600 dark:text-blue-400"><?= htmlspecialchars($q['mentee_name']) ?>:</strong> <?= htmlspecialchars($q['question']) ?></p>
          <form action="/kingdomlink/api/questions/answer.php" method="POST" class="mt-3">
            <input type="hidden" name="question_id" value="<?= $q['id'] ?>">
            <textarea name="answer" class="w-full p-2 rounded bg-gray-100 dark:bg-gray-700 dark:text-white" placeholder="Type your answer..." required></textarea>
            <button type="submit" class="mt-2 gradient-btn text-white px-4 py-2 rounded hover:bg-green-700 transform transition-all duration-300 hover:scale-105">Submit Answer</button>
          </form>
        </div>
      <?php endforeach; ?>
      <?php if (empty($questions)): ?>
        <div class="text-gray-500 dark:text-gray-400 text-center py-4 italic">No unanswered questions at the moment.</div>
      <?php endif; ?>
    </div>
  </main>
</div>

<!-- Add Mentee Modal -->
<div id="menteeModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white dark:bg-gray-800 p-6 rounded w-96 animate__animated animate__fadeInDown">
    <h2 class="text-lg font-bold mb-4 text-blue-800 dark:text-blue-400">Add Mentee</h2>
    <form id="menteeForm" onsubmit="submitMenteeForm(event)">
      <input type="text" name="name" placeholder="Full Name" required class="w-full p-2 mb-3 rounded border dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-600 transition-all duration-300" />
      <input type="email" name="email" placeholder="Email" required class="w-full p-2 mb-3 rounded border dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-600 transition-all duration-300" />
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeModal('menteeModal')" class="bg-gray-400 hover:bg-gray-500 px-4 py-2 rounded transition-all duration-300 hover:scale-105">Cancel</button>
        <button type="submit" class="gradient-btn text-white px-4 py-2 rounded transition-all duration-300 hover:scale-105">Add</button>
      </div>
      <p id="menteeMessage" class="text-sm mt-2"></p>
    </form>
  </div>
</div>

<!-- Group Modal -->
<div id="groupModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-50">
  <div class="bg-white dark:bg-gray-800 p-6 rounded w-96 animate__animated animate__fadeInDown">
    <h2 class="text-lg font-bold mb-4 text-blue-800 dark:text-blue-400">Create Group</h2>
    <form onsubmit="submitGroupForm(event)">
      <input type="text" id="group_name" placeholder="Group Name" required class="w-full p-2 mb-3 rounded border dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-600 transition-all duration-300" />
      <div class="flex justify-end gap-2">
        <button type="button" onclick="closeModal('groupModal')" class="bg-gray-400 hover:bg-gray-500 px-4 py-2 rounded transition-all duration-300 hover:scale-105">Cancel</button>
        <button type="submit" class="gradient-btn text-white px-4 py-2 rounded transition-all duration-300 hover:scale-105">Create</button>
      </div>
    </form>
  </div>
</div>

<!-- Assign Task Modal -->
<div id="taskModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
  <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow max-w-md w-full">
    <h2 class="text-lg font-semibold mb-4">Assign Task to Mentee</h2>
    <form id="assignTaskForm">
      <label class="block mb-2 text-sm">Mentee:</label>
      <select name="mentee_id" required class="w-full px-3 py-2 mb-4 rounded border dark:bg-gray-700">
        <option value="">Select a mentee</option>
        <?php
          $mentees = $pdo->query("SELECT id, name FROM mentees ORDER BY name")->fetchAll();
          foreach ($mentees as $mentee) {
            echo '<option value="' . htmlspecialchars($mentee['id']) . '">' . htmlspecialchars($mentee['name']) . '</option>';
          }
        ?>
      </select>

      <label class="block mb-2 text-sm">Task Title:</label>
      <input type="text" name="title" required class="w-full px-3 py-2 mb-4 rounded border dark:bg-gray-700">

      <div class="flex justify-end gap-3">
        <button type="button" onclick="closeTaskModal()" class="bg-gray-500 text-white px-4 py-2 rounded">Cancel</button>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Assign</button>
      </div>
    </form>
  </div>
</div>



<!-- Scripts -->
<script>
// Modal functions with animations
function openModal(id) {
  const modal = document.getElementById(id);
  modal.classList.remove('hidden');
  const modalContent = modal.querySelector('div');
  modalContent.classList.add('animate__animated', 'animate__fadeInDown');
}

function closeModal(id) {
  const modal = document.getElementById(id);
  const modalContent = modal.querySelector('div');
  modalContent.classList.remove('animate__fadeInDown');
  modalContent.classList.add('animate__fadeOutUp');
  
  setTimeout(() => {
    modal.classList.add('hidden');
    modalContent.classList.remove('animate__fadeOutUp');
    modalContent.classList.add('animate__fadeInDown');
  }, 500);
}

function submitMenteeForm(event) {
  event.preventDefault();
  const form = document.getElementById('menteeForm');
  const formData = new FormData(form);
  const data = {
    name: formData.get('name'),
    email: formData.get('email')
  };

  fetch('/kingdomlink/api/mentees/add_mentee.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  })
  .then(res => res.json())
  .then(response => {
    const msg = document.getElementById('menteeMessage');
    if (response.status === 'success') {
      msg.textContent = 'Mentee added successfully!';
      msg.className = 'text-green-600';
      form.reset();

      // Optional redirect to mentees.php or refresh with flag
      setTimeout(() => {
        window.location.href = '/kingdomlink/dashboard/index.php?highlight=mentees';
      }, 1000);
    } else {
      msg.textContent = response.message || 'Error adding mentee.';
      msg.className = 'text-red-600';
    }
  })
  .catch(() => {
    document.getElementById('menteeMessage').textContent = 'Request failed.';
  });
}

function closeTaskModal() {
    document.getElementById('taskModal').classList.add('hidden');
  }

document.addEventListener('DOMContentLoaded', function() {
  document.getElementById('assignTaskForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const mentee_id = formData.get('mentee_id');
    const title = formData.get('title');
    // Add a description input in your form if you want to use it
    const description = formData.get('description') || '';

    const data = {
      mentee_id,
      title,
      description
    };

    const res = await fetch('/kingdomlink/api/tasks/assign_task.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });

    const result = await res.json();
    alert(result.message);
    if (result.success) {
      closeTaskModal();
      this.reset();
    }
  });
});

// Initialize AOS
AOS.init({
  duration: 800,
  easing: 'ease-in-out',
  once: true,
  mirror: false
});

// Chart
new Chart(document.getElementById('myChart'), {
  type: 'bar',
  data: {
    labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
    datasets: [{
      label: 'Activity',
      data: [12, 19, 3, 5, 2, 3, 10],
      backgroundColor: 'rgba(59,130,246,0.7)',
      borderRadius: 5
    }]
  },
  options: {
    responsive: true,
    scales: { y: { beginAtZero: true } },
    animation: {
      duration: 2000,
      easing: 'easeOutQuart'
    }
  }
});

// Particles
tsParticles.load("particles", {
  fullScreen: { enable: false },
  background: { color: "#111827" },
  particles: {
    number: { value: 80 },
    color: { value: "#3b82f6" },
    shape: { type: "circle" },
    opacity: { value: 0.5 },
    size: { value: 3 },
    move: { enable: true, speed: 1 }
  }
});

// Notification dropdown toggle
document.getElementById('notifBtn').onclick = function(e) {
    e.stopPropagation();
    document.getElementById('notifDropdown').classList.toggle('hidden');
};
// Hide dropdown when clicking outside
document.addEventListener('click', function(e) {
    document.getElementById('notifDropdown').classList.add('hidden');
});
// Prevent closing when clicking inside dropdown
document.getElementById('notifDropdown').onclick = function(e) {
    e.stopPropagation();
};
</script>
</body>
</html>
