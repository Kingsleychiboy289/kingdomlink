<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../../core/database.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);
    $email = trim($data['email'] ?? '');
    $password = trim($data['password'] ?? '');
    $role = $data['role'] ?? '';

    if (!$email || !$password || !$role) {
        echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
        exit;
    }

    $table = $role === 'mentor' ? 'users' : 'mentees';
    $stmt = $pdo->prepare("SELECT * FROM $table WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user) {
        echo json_encode(['status' => 'error', 'message' => 'No user found with that email.']);
        exit;
    }

    if (!password_verify($password, $user['password'])) {
        echo json_encode(['status' => 'error', 'message' => 'Password does not match.']);
        exit;
    }

    $_SESSION['user'] = $user;

    echo json_encode([
        'status' => 'success',
        'message' => 'Login successful.',
        'redirect' => $role === 'mentor'
            ? '/kingdomlink/dashboard/index.php'
            : '/kingdomlink/dashboard/mentee/index.php'
    ]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Server error. Try again.']);
}
?>
<script>
const form = document.getElementById('loginForm');
const msg = document.getElementById('message');
const userType = document.getElementById('userType');

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  msg.textContent = "Signing you in...";
  msg.className = "text-center mt-4 text-sm text-gray-500";

  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value.trim();
  const type = userType.value;

  const endpoint = '../api/auth/login.php'; // Use single endpoint

  try {
    const res = await fetch(endpoint, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password, role: type }) // include role
    });

    const data = await res.json();

    if (data.status === 'success') {
      msg.textContent = data.message || "Login successful.";
      msg.className = "text-center mt-4 text-green-600 font-semibold";
      setTimeout(() => {
        window.location.href = data.redirect;
      }, 1200);
    } else {
      msg.textContent = data.message || "Invalid email or password.";
      msg.className = "text-center mt-4 text-red-600 font-semibold";
    }
  } catch (err) {
    msg.textContent = "Server error. Please try again.";
    msg.className = "text-center mt-4 text-red-600 font-semibold";
  }
});
</script>
