<?php
session_start();
if (isset($_SESSION['user'])) {
  header("Location: ../dashboard/index.php");
  exit;
}

// Customizable background images
$general_bg = "../public/images/general_bg.jpg";
$left_bg = "../public/images/left_side_bg.jpg";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Register • KingdomLink</title>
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
    
    /* New color scheme */
    :root {
      --primary-blue: #1e3a8a;
      --secondary-blue: #3b82f6;
      --accent-gold: #d97706;
      --accent-olive: #4b5563;
      --text-dark: #1f2937;
      --text-light: #f3f4f6;
    }
    .glass:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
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
      box-shadow: 0 4px 6px rgba(59, 130, 246, 0.25);
    }
    .gradient-btn:hover {
      background: linear-gradient(45deg, #3b82f6, #1e3a8a);
      transform: translateY(-2px);
      box-shadow: 0 6px 8px rgba(59, 130, 246, 0.3);
    }
    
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
  </style>
</head>
<body class="min-h-screen flex items-center justify-center px-6 py-10">

  <div class="w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 shadow-2xl rounded-xl overflow-hidden bg-white bg-opacity-10 glass animate__animated animate__fadeIn">

    <!-- Left side -->
    <div class="hidden md:flex items-center justify-center bg-cover bg-center animate__animated animate__slideInLeft" style="background-image: url('<?= $left_bg ?>')">
      <div class="text-white p-10 bg-blue-900 bg-opacity-70 w-full h-full flex flex-col items-center justify-center">
        <h1 class="text-4xl font-extrabold mb-4 text-center fade-in">Join KingdomLink</h1>
        <p class="text-center text-lg slide-in-left">Connect. Grow. Lead. Step into purpose as a mentor or mentee.</p>
        <div class="mt-8 space-y-4" data-aos="fade-up" data-aos-delay="300">
          <div class="flex items-center transform transition-all duration-300 hover:translate-x-2">
            <span class="mr-2 text-amber-400">✓</span>
            <span>Find a mentor who shares your values</span>
          </div>
          <div class="flex items-center transform transition-all duration-300 hover:translate-x-2">
            <span class="mr-2 text-amber-400">✓</span>
            <span>Grow in your spiritual journey</span>
          </div>
          <div class="flex items-center transform transition-all duration-300 hover:translate-x-2">
            <span class="mr-2 text-amber-400">✓</span>
            <span>Join a community of believers</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Right form side -->
    <div class="p-10 bg-white bg-opacity-90 backdrop-blur-md animate__animated animate__slideInRight">
      <h2 class="text-3xl font-bold text-blue-900 mb-6 text-center bounce-in">Create Account</h2>

      <form id="registerForm" class="space-y-5" data-aos="fade-up" data-aos-delay="200">
        <div>
          <label for="name" class="block text-gray-700 font-medium">Full Name</label>
          <input type="text" id="name" required placeholder="Your Name"
            class="w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg form-input bg-blue-50" />
        </div>
        <div>
          <label for="email" class="block text-gray-700 font-medium">Email</label>
          <input type="email" id="email" required placeholder="you@domain.com"
            class="w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg form-input bg-blue-50" />
        </div>
        <div>
          <label for="password" class="block text-gray-700 font-medium">Password</label>
          <input type="password" id="password" required placeholder="••••••••"
            class="w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg form-input bg-blue-50" />
        </div>
        <div>
          <label for="role" class="block text-gray-700 font-medium">Register as</label>
          <select id="role" required
            class="w-full mt-1 px-4 py-3 border border-gray-300 rounded-lg bg-blue-50 form-input">
            <option value="">Choose Role</option>
            <option value="mentor">Mentor</option>
            <option value="mentee">Mentee</option>
          </select>
        </div>
        <button type="submit"
          class="w-full py-3 gradient-btn text-white font-semibold rounded-lg transform transition-all duration-300 hover:scale-105 shadow-lg">
          Register
        </button>
      </form>

      <div id="message" class="text-center mt-4 text-sm font-medium"></div>

      <p class="text-center mt-6 text-gray-600" data-aos="fade-up" data-aos-delay="300">
        Already have an account? 
        <a href="login.php" class="text-blue-600 hover:underline hover:text-blue-900 transition-colors duration-300 font-semibold">Sign in</a>
      </p>
    </div>
  </div>

  <!-- JavaScript -->
  <script>
    const form = document.getElementById('registerForm');
    const msg = document.getElementById('message');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      msg.textContent = "Registering...";
      msg.className = "text-center mt-4 text-sm text-gray-500";

      try {
        const res = await fetch('../api/auth/register.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            name: document.getElementById('name').value.trim(),
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value.trim(),
            role: document.getElementById('role').value
          })
        });

        const data = await res.json();

        if (data.status === 'success') {
          msg.textContent = data.message || "Registration successful.";
          msg.className = "text-center mt-4 text-green-600 font-semibold";
          setTimeout(() => {
            window.location.href = "login.php";
          }, 1500);
        } else {
          msg.textContent = data.message || "Registration failed.";
          msg.className = "text-center mt-4 text-red-600 font-semibold";
        }
      } catch (err) {
        msg.textContent = "Something went wrong. Please try again.";
        msg.className = "text-center mt-4 text-red-600 font-semibold";
      }
    });
  </script>
</body>
</html>
