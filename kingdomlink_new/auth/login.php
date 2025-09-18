<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (isset($_SESSION['user'])) {
  header("Location: ../dashboard/index.php");
  exit;
}

// Custom background images
$general_bg = "../public/images/general_bg.jpg"; // your custom general background
$left_bg = "../public/images/left_side_bg.jpg";  // your custom left image
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login • KingdomLink</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      background: url('<?= $general_bg ?>') no-repeat center center fixed;
      background-size: cover;
      overflow-x: hidden;
    }
    .glass {
      background: rgba(219, 234, 254, 0.2);
      backdrop-filter: blur(15px);
      -webkit-backdrop-filter: blur(15px);
      transition: all 0.3s ease;
      border: 1px solid rgba(59, 130, 246, 0.2);
    }
    .glass:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    /* Decorative orbs */
    .orb { position: absolute; filter: blur(30px); opacity: 0.5; border-radius: 9999px; }
    .orb-1 { width: 220px; height: 220px; background: #93c5fd; top: 8%; left: 6%; animation: float 9s ease-in-out infinite; }
    .orb-2 { width: 280px; height: 280px; background: #c4b5fd; bottom: 10%; right: 8%; animation: float 11s ease-in-out infinite; animation-delay: 1.2s; }
    .orb-3 { width: 160px; height: 160px; background: #fcd34d; bottom: 22%; left: 12%; animation: float 10s ease-in-out infinite; animation-delay: .6s; }
    /* Fancy ring around card */
    .card-ring { position: relative; }
    .card-ring::before {
      content: '';
      position: absolute;
      inset: -1px;
      border-radius: 16px;
      padding: 1px;
      background: linear-gradient(120deg, rgba(30,58,138,.5), rgba(124,58,237,.4), rgba(59,130,246,.5));
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
      -webkit-mask-composite: xor; mask-composite: exclude;
      pointer-events: none;
    }
    
    /* Modern animations */
    .fade-in {
      animation: fadeIn 1s ease-in;
    }
    .slide-in-left {
      animation: slideInLeft 1s ease-in-out;
    }
    .slide-in-right {
      animation: slideInRight 1s ease-in-out;
    }
    .bounce-in {
      animation: bounceIn 1s;
    }
    .pulse {
      animation: pulse 2s infinite;
    }
    
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes slideInLeft {
      from { transform: translateX(-100px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideInRight {
      from { transform: translateX(100px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    @keyframes bounceIn {
      0% { transform: scale(0.3); opacity: 0; }
      50% { transform: scale(1.05); }
      70% { transform: scale(0.9); }
      100% { transform: scale(1); opacity: 1; }
    }
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
    
    /* Gradient buttons */
    .gradient-btn {
      background: linear-gradient(45deg, #1e3a8a, #3b82f6);
      transition: all 0.3s ease;
    }
    .gradient-btn:hover {
      background: linear-gradient(45deg, #3b82f6, #1e3a8a);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(30, 58, 138, 0.4);
    }
    .gradient-btn:active { transform: translateY(0); filter: brightness(.98); }
    
    /* Form input animations */
    .form-input {
      transition: all 0.3s ease;
      border: 2px solid transparent;
    }
    .form-input:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
      transform: translateY(-2px);
    }
    .input-icon { position: absolute; inset-inline-start: 12px; top: 50%; transform: translateY(-50%); color: #6b7280; }
    .input-with-icon { padding-inline-start: 40px; }
    
    /* New color scheme */
    :root {
      --primary-blue: #1e3a8a;
      --secondary-blue: #3b82f6;
      --accent-gold: #d97706;
      --accent-olive: #4b5563;
      --text-dark: #1f2937;
      --text-light: #f3f4f6;
    }
    .brand-gradient {
      background-image: linear-gradient(90deg, #1e3a8a, #7c3aed, #1e3a8a);
      background-size: 200% auto; -webkit-background-clip: text; background-clip: text; color: transparent;
      animation: shine 7s linear infinite;
    }
    
    /* Fix for animation transitions */
    .animate__animated {
      --animate-duration: 0.8s;
    }
  </style>
</head>
<body class="min-h-screen flex items-center justify-center px-6 py-10 relative">

  <!-- Decorative Orbs -->
  <div class="orb orb-1"></div>
  <div class="orb orb-2"></div>
  <div class="orb orb-3"></div>

  <div class="w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 shadow-2xl rounded-2xl overflow-hidden bg-white/10 glass card-ring animate__animated animate__fadeIn">

    <!-- Left side -->
    <div class="hidden md:flex items-center justify-center bg-cover bg-center animate__animated animate__slideInLeft" style="background-image: url('<?= $left_bg ?>')">
      <div class="text-white p-10 bg-blue-900 bg-opacity-70 w-full h-full flex flex-col items-center justify-center">
        <h1 class="text-4xl font-extrabold mb-4 text-center fade-in">Welcome to KingdomLink</h1>
        <p class="text-center text-lg slide-in-left">Connect. Grow. Lead. Join your Kingdom family and step into purpose.</p>
        <div class="space-y-4 text-sm mt-6" data-aos="fade-up" data-aos-delay="300">
          <div class="flex items-center transform transition-all duration-300 hover:translate-x-2">
            <span class="mr-2 text-amber-400">✓</span>
            <span>Connect with your mentor</span>
          </div>
          <div class="flex items-center transform transition-all duration-300 hover:translate-x-2">
            <span class="mr-2 text-amber-400">✓</span>
            <span>Track your spiritual growth</span>
          </div>
          <div class="flex items-center transform transition-all duration-300 hover:translate-x-2">
            <span class="mr-2 text-amber-400">✓</span>
            <span>Access personalized resources</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Login form -->
    <div class="p-10 bg-white/90 backdrop-blur-md animate__animated animate__slideInRight">
      <h2 class="text-3xl font-extrabold text-blue-900 mb-2 text-center bounce-in">Sign In</h2>
      <p class="text-center text-gray-600 mb-6">Welcome back! Let’s continue your journey.</p>

      <!-- User Type -->
      <div class="mb-6 text-center" data-aos="fade-up" data-aos-delay="200">
        <label class="text-gray-700 font-medium mr-4">Login as:</label>
        <select id="userType" class="py-2 px-4 border border-gray-300 rounded-lg form-input bg-blue-50">
          <option value="mentor">Mentor</option>
          <option value="mentee">Mentee</option>
        </select>
      </div>

      <form id="loginForm" class="space-y-5" data-aos="fade-up" data-aos-delay="300">
        <div>
          <label for="email" class="block text-gray-700 font-medium">Email</label>
          <div class="relative">
            <span class="input-icon">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M2.94 6.34A2 2 0 014.75 5h10.5a2 2 0 011.8 1.34l-7.05 4.12a1 1 0 01-.99 0L2.94 6.34z"/><path d="M18 8.09V13a2 2 0 01-2 2H4a2 2 0 01-2-2V8.09l6.46 3.77a3 3 0 003.08 0L18 8.09z"/></svg>
            </span>
            <input type="email" id="email" required placeholder="you@domain.com"
              class="input-with-icon w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg form-input bg-blue-50" />
          </div>
        </div>
        <div>
          <label for="password" class="block text-gray-700 font-medium">Password</label>
          <input type="password" id="password" required placeholder="••••••••"
            class="w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg form-input bg-blue-50" />
        </div>
        <button type="submit"
          class="w-full py-3 gradient-btn text-white font-semibold rounded-lg transform transition-all duration-300 hover:scale-105 shadow-lg">
          Login
        </button>
      </form>

      <div id="message" class="text-center mt-4 text-sm font-medium"></div>

      <p class="text-center mt-6 text-gray-600" data-aos="fade-up" data-aos-delay="400">
        Don't have an account? 
        <a href="register.php" class="text-blue-600 hover:underline hover:text-blue-900 transition-colors duration-300 font-semibold">Register here</a>
      </p>
    </div>
  </div>

  <!-- JavaScript -->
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

      const endpoint = type === "mentor"
        ? '../api/auth/mentor_login.php'
        : '../api/auth/mentee_login.php';

      try {
        const res = await fetch(endpoint, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, password })
        });

        const data = await res.json();

        if (data.status === 'success') {
          msg.textContent = data.message || "Login successful.";
          msg.className = "text-center mt-4 text-green-600 font-semibold";
          setTimeout(() => {
            window.location.href = type === "mentor" 
              ? "../dashboard/index.php"
              : "../mentee/index.php"; // Correct mentee dashboard path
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
</body>
</html>
