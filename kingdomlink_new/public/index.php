<?php
// Start session early for any PHP usage below
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>KingdomLink — Purpose-Driven Mentorship</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
  <link href="https://unpkg.com/swiper@8/swiper-bundle.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <style>
    body {
      font-family: 'Outfit', sans-serif;
      overflow-x: hidden;
    }
    .hero {
      background: url('images/hero.jpg') center center / cover no-repeat fixed;
    }
    .glass {
      background: rgba(219, 234, 254, 0.2);
      border: 1px solid rgba(59, 130, 246, 0.2);
      backdrop-filter: blur(16px);
      transition: all 0.3s ease;
    }
    
    /* New color scheme */
    :root {
      --primary-blue: #1e40af; /* Deeper royal blue - represents royalty/kingdom */
      --secondary-blue: #3b82f6; /* Bright blue - represents faith/trust */
      --accent-gold: #f59e0b; /* Warmer gold - represents divine presence */
      --accent-purple: #7c3aed; /* Royal purple - represents spiritual authority */
      --accent-olive: #4b5563; /* Olive - represents peace */
      --text-dark: #1f2937;
      --text-light: #f3f4f6;
    }
    
    /* Keyframe Animations */
    @keyframes float {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-10px); }
      100% { transform: translateY(0px); }
    }
    
    @keyframes shine {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }
    
    .bg-size-200 {
      background-size: 200% auto;
    }
    .glass:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .glow-text {
      text-shadow: 0 0 10px rgba(255,255,255,0.7);
    }
    .tilt-hover {
      transform-style: preserve-3d;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .tilt-hover:hover {
      transform: translateY(-6px) rotateX(3deg) rotateY(-3deg);
      box-shadow: 0 20px 35px rgba(0,0,0,0.12);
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
    .float {
      animation: float 3s ease-in-out infinite;
    }
    .shine {
      animation: shine 2s infinite;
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
      background: linear-gradient(45deg, #1e40af, #7c3aed);
      transition: all 0.3s ease;
      box-shadow: 0 4px 6px rgba(124, 58, 237, 0.3);
      position: relative;
      overflow: hidden;
    }
    .gradient-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: all 0.6s ease;
    }
    .gradient-btn:active {
      transform: translateY(0);
      filter: brightness(0.98);
    }
    .gradient-btn:hover {
      background: linear-gradient(45deg, #7c3aed, #1e40af);
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(124, 58, 237, 0.4);
    }
    .gradient-btn:hover::before {
      left: 100%;
    }
    
    /* Hamburger Menu Styles */
    .hamburger-line {
      transform-origin: center;
      transition: all 0.3s ease-in-out;
    }
    #menu-toggle.active .hamburger-line {
      background-color: #fbbf24; /* change to warm accent when active */
    }
    
    /* Hamburger animation states */
    #menu-toggle.active .hamburger-line:nth-child(1) {
      transform: translateY(8px) rotate(45deg);
    }
    #menu-toggle.active .hamburger-line:nth-child(2) {
      opacity: 0;
    }
    #menu-toggle.active .hamburger-line:nth-child(3) {
      transform: translateY(-8px) rotate(-45deg);
    }

    /* Custom utility classes to replace non-Tailwind bg-accent-* used below */
    .bg-accent-gold\/20 { background-color: rgba(245, 158, 11, 0.20); }
    .bg-accent-purple\/10 { background-color: rgba(124, 58, 237, 0.10); }
    .bg-primary-blue\/15 { background-color: rgba(30, 64, 175, 0.15); }

    /* Mobile menu entrance animation */
    @keyframes fadeSlideIn {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }
    #mobile-menu.open .menu-link {
      animation: fadeSlideIn 0.45s cubic-bezier(.2,.7,.3,1) both;
    }
    /* subtle animated gradient brand text */
    .brand-gradient {
      background-image: linear-gradient(90deg, #1e40af, #7c3aed, #1e40af);
      background-size: 200% auto;
      -webkit-background-clip: text; background-clip: text; color: transparent;
      animation: shine 7s linear infinite;
    }
  </style>
</head>
<body class="bg-white text-gray-900 scroll-smooth">

<!-- NAVIGATION -->
<header class="fixed top-0 left-0 right-0 z-50 bg-white/90 shadow-md backdrop-blur animate__animated animate__fadeInDown">
  <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
    <h1 class="text-2xl font-extrabold text-blue-900 float">👑 <span class="brand-gradient">KingdomLink</span></h1>
    
    <!-- Desktop Navigation -->
    <nav class="hidden md:flex space-x-4 text-sm font-medium">
      <a href="#mission" class="hover:text-blue-800 transition-all duration-300 hover:scale-110">Mission</a>
      <a href="#scripture" class="hover:text-blue-800 transition-all duration-300 hover:scale-110">Scripture</a>
      <a href="#features" class="hover:text-blue-800 transition-all duration-300 hover:scale-110">Why Us</a>
      <a href="#testimonies" class="hover:text-blue-800 transition-all duration-300 hover:scale-110">Stories</a>
      <a href="../auth/login.php" class="gradient-btn text-white px-4 py-2 rounded shadow-md">Login</a>
      <a href="../auth/register.php" class="border-2 border-blue-800 text-blue-800 px-4 py-2 rounded hover:bg-blue-100 transition-all duration-300 hover:shadow-lg">Join</a>
    </nav>
    
    <!-- Hamburger Menu Button -->
    <button id="menu-toggle" class="md:hidden flex flex-col justify-center items-center space-y-1.5 z-50 focus:outline-none">
      <span class="hamburger-line w-6 h-0.5 bg-blue-900 transition-all duration-300"></span>
      <span class="hamburger-line w-6 h-0.5 bg-blue-900 transition-all duration-300"></span>
      <span class="hamburger-line w-6 h-0.5 bg-blue-900 transition-all duration-300"></span>
    </button>
    
    <!-- Mobile Navigation -->
    <div id="mobile-menu" class="fixed inset-0 bg-gradient-to-br from-blue-900/95 via-purple-900/95 to-blue-800/95 backdrop-blur-lg flex flex-col items-center justify-center space-y-5 text-lg font-medium transform translate-x-full opacity-0 pointer-events-none transition-all duration-300 ease-in-out z-40 overflow-y-auto py-16">
      <div class="absolute top-6 right-6 flex items-center space-x-4">
        <span class="text-yellow-400 text-3xl float">👑</span>
        <button class="close-icon text-white hover:text-yellow-400 transition-all duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <div class="w-full max-w-md px-6 py-4 flex flex-col items-center">
        <a href="#mission" class="menu-link w-full text-center text-white hover:text-yellow-400 transition-all duration-300 hover:scale-110 py-3">Mission</a>
        <a href="#scripture" class="menu-link w-full text-center text-white hover:text-yellow-400 transition-all duration-300 hover:scale-110 py-3">Scripture</a>
        <a href="#features" class="menu-link w-full text-center text-white hover:text-yellow-400 transition-all duration-300 hover:scale-110 py-3">Why Us</a>
        <a href="#testimonies" class="menu-link w-full text-center text-white hover:text-yellow-400 transition-all duration-300 hover:scale-110 py-3">Stories</a>
        <a href="#contact" class="menu-link w-full text-center text-white hover:text-yellow-400 transition-all duration-300 hover:scale-110 py-3">Contact</a>
        <div class="flex flex-col space-y-4 mt-6 w-full max-w-xs">
          <a href="../auth/login.php" class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white px-6 py-3 rounded-lg shadow-lg text-center animate__animated animate__fadeInUp animate__delay-5s hover:shadow-xl hover:translate-y-1 transition-all duration-300">Login</a>
          <a href="../auth/register.php" class="border-2 border-white text-white px-6 py-3 rounded-lg hover:bg-white/10 transition-all duration-300 hover:shadow-lg text-center animate__animated animate__fadeInUp animate__delay-6s">Join</a>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- HERO -->
<section class="hero min-h-screen flex items-center justify-center text-white overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-blue-900/80 to-purple-900/80"></div>
  <!-- Animated background elements -->
  <div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-20 left-10 w-20 h-20 bg-accent-gold/20 rounded-full float"></div>
    <div class="absolute top-40 right-20 w-32 h-32 bg-accent-purple/10 rounded-full float" style="animation-delay: 1s"></div>
    <div class="absolute bottom-20 left-1/4 w-24 h-24 bg-primary-blue/15 rounded-full float" style="animation-delay: 1.5s"></div>
    <div class="absolute top-1/3 right-1/3 w-16 h-16 bg-yellow-400/10 rounded-full float" style="animation-delay: 0.5s"></div>
  </div>
  <div class="relative z-10 max-w-5xl mx-auto px-6 py-32 text-center">
    <h1 class="text-5xl md:text-7xl font-bold mb-6 glow-text animate__animated animate__fadeIn animate__delay-1s">Purpose-Driven <span class="bg-clip-text text-transparent bg-gradient-to-r from-accent-gold via-yellow-300 to-accent-gold bg-size-200 shine">Mentorship</span></h1>
    <p class="text-xl md:text-2xl mb-10 max-w-3xl mx-auto animate__animated animate__fadeIn animate__delay-2s">Connecting mentors and mentees through faith-based guidance for spiritual and personal growth.</p>
    <div class="flex flex-wrap justify-center gap-4 animate__animated animate__fadeInUp animate__delay-3s">
      <a href="../auth/register.php?role=mentor" class="gradient-btn text-white px-8 py-3 rounded-lg text-lg font-medium transform transition-all duration-300 hover:scale-105 shadow-lg">Become a Mentor</a>
      <a href="../auth/register.php?role=mentee" class="bg-white hover:bg-gray-100 text-blue-900 px-8 py-3 rounded-lg text-lg font-medium transform transition-all duration-300 hover:scale-105 hover:shadow-lg">Find a Mentor</a>
    </div>
  </div>
</section>

<!-- SCRIPTURE ROTATION -->
<section id="scripture" class="bg-gradient-to-br from-blue-900 via-purple-900 to-blue-800 text-white py-16 px-6 relative overflow-hidden">
  <div class="absolute top-0 left-0 w-full h-full bg-pattern opacity-10"></div>
    <div class="absolute top-0 right-0 text-9xl opacity-5 text-yellow-400 float" aria-hidden="true">✝</div>
    <div class="absolute bottom-0 left-0 text-9xl opacity-5 text-yellow-400 float" style="animation-delay: 1.5s" aria-hidden="true">✝</div>
  <div class="max-w-4xl mx-auto text-center relative z-10" data-aos="fade-up" data-aos-duration="1000">
    <span class="inline-block bg-gradient-to-r from-accent-gold to-yellow-500 bg-size-200 shine text-blue-900 px-4 py-1 rounded-full text-sm font-bold mb-4 animate__animated animate__fadeIn shadow-md">DAILY INSPIRATION</span>
    <h3 class="text-3xl font-bold mb-6 glow-text">Scripture for Today</h3>
    <div class="w-24 h-1 bg-gradient-to-r from-accent-purple to-primary-blue mx-auto mb-8 rounded-full"></div>
    <div id="scripture-rotator" class="text-2xl italic transition-opacity duration-1000 transform transition-all duration-700 hover:scale-105 bg-gradient-to-br from-blue-900/40 to-purple-900/40 p-8 rounded-lg shadow-lg backdrop-blur-sm border border-white/10 float" style="animation-delay: 0.5s">
      "Iron sharpens iron, so one person sharpens another." — <span class="bg-clip-text text-transparent bg-gradient-to-r from-accent-gold via-yellow-300 to-accent-gold bg-size-200 shine font-semibold">Proverbs 27:17</span>
    </div>
    <div class="mt-8 flex justify-center space-x-4">
      <button id="prev-scripture" class="bg-blue-800/50 hover:bg-blue-700 text-white p-2 rounded-full transition-all duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
      <button id="next-scripture" class="bg-blue-800/50 hover:bg-blue-700 text-white p-2 rounded-full transition-all duration-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>
    </div>
  </div>
</section>

<script>
  // Scripture rotation functionality
  document.addEventListener('DOMContentLoaded', function() {
    const scriptures = [
      { text: "Iron sharpens iron, so one person sharpens another.", reference: "Proverbs 27:17" },
      { text: "For I know the plans I have for you, declares the Lord, plans to prosper you and not to harm you, plans to give you hope and a future.", reference: "Jeremiah 29:11" },
      { text: "Trust in the Lord with all your heart and lean not on your own understanding.", reference: "Proverbs 3:5" },
      { text: "I can do all things through Christ who strengthens me.", reference: "Philippians 4:13" },
      { text: "Be strong and courageous. Do not be afraid; do not be discouraged, for the Lord your God will be with you wherever you go.", reference: "Joshua 1:9" }
    ];
    
    let currentScriptureIndex = 0;
    const scriptureRotator = document.getElementById('scripture-rotator');
    const prevButton = document.getElementById('prev-scripture');
    const nextButton = document.getElementById('next-scripture');
    
    function updateScripture() {
      // Fade out
      scriptureRotator.style.opacity = 0;
      
      setTimeout(() => {
        // Update content
        scriptureRotator.innerHTML = `"${scriptures[currentScriptureIndex].text}" — <span class="text-yellow-400 font-semibold">${scriptures[currentScriptureIndex].reference}</span>`;
        
        // Fade in
        scriptureRotator.style.opacity = 1;
      }, 500);
    }
    
    prevButton.addEventListener('click', function() {
      currentScriptureIndex = (currentScriptureIndex - 1 + scriptures.length) % scriptures.length;
      updateScripture();
    });
    
    nextButton.addEventListener('click', function() {
      currentScriptureIndex = (currentScriptureIndex + 1) % scriptures.length;
      updateScripture();
    });
    
    // Auto rotate every 10 seconds
    setInterval(() => {
      currentScriptureIndex = (currentScriptureIndex + 1) % scriptures.length;
      updateScripture();
    }, 10000);
    
    // Initialize AOS (Animate On Scroll)
    AOS.init({
      duration: 800,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  });

  // Note: Removed a duplicate scripture rotator to prevent conflicts
</script>

<!-- WHY KINGDOMLINK SECTION -->
<section id="features" class="py-20 px-6 bg-white text-center">
  <div class="max-w-6xl mx-auto">
    <h3 class="text-3xl font-bold text-blue-800 mb-12" data-aos="fade-up">Why KingdomLink?</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="glass p-6 rounded-lg shadow-lg tilt-hover" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
        <img src="images/mentorship.png" class="mx-auto w-16 mb-4 transform transition-all duration-500 hover:scale-110" />
        <h4 class="text-lg font-semibold text-blue-900 mb-2">True Mentorship</h4>
        <p class="text-gray-700">Mentorship rooted in scripture, not ego. We match passion with purpose.</p>
      </div>
      <div class="glass p-6 rounded-lg shadow-lg tilt-hover" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
        <img src="images/discipleship.png" class="mx-auto w-16 mb-4 transform transition-all duration-500 hover:scale-110" />
        <h4 class="text-lg font-semibold text-blue-900 mb-2">Discipleship Culture</h4>
        <p class="text-gray-700">Go beyond teaching — we train disciple-makers in every walk of life.</p>
      </div>
      <div class="glass p-6 rounded-lg shadow-lg tilt-hover" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
        <img src="images/community.png" class="mx-auto w-16 mb-4 transform transition-all duration-500 hover:scale-110" />
        <h4 class="text-lg font-semibold text-blue-900 mb-2">Kingdom Community</h4>
        <p class="text-gray-700">Be part of a growing movement across churches, nations, and callings.</p>
      </div>
    </div>
  </div>
</section>
<!-- STATS SECTION -->
<section class="py-20 bg-blue-50 text-center text-gray-800">
  <div class="max-w-4xl mx-auto">
    <h3 class="text-3xl font-bold mb-12 text-blue-800" data-aos="fade-up">God is Moving</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-xl font-semibold">
      <div class="p-6 bg-white rounded-xl shadow-md transform transition-all duration-500 hover:shadow-xl hover:-translate-y-2 tilt-hover" data-aos="zoom-in" data-aos-delay="100">
        <div class="text-5xl text-blue-900 pulse" id="mentors">0</div>
        <p class="mt-2">Mentors Activated</p>
      </div>
      <div class="p-6 bg-white rounded-xl shadow-md transform transition-all duration-500 hover:shadow-xl hover:-translate-y-2 tilt-hover" data-aos="zoom-in" data-aos-delay="200">
        <div class="text-5xl text-blue-900 pulse" id="mentees">0</div>
        <p class="mt-2">Mentees Raised</p>
      </div>
      <div class="p-6 bg-white rounded-xl shadow-md transform transition-all duration-500 hover:shadow-xl hover:-translate-y-2 tilt-hover" data-aos="zoom-in" data-aos-delay="300">
        <div class="text-5xl text-blue-900 pulse" id="groups">0</div>
        <p class="mt-2">Groups Formed</p>
      </div>
    </div>
  </div>
</section>

<script>
  const animateCount = (id, target, duration = 3000) => {
    const el = document.getElementById(id);
    let start = 0, step = Math.ceil(target / (duration / 60));
    const counter = setInterval(() => {
      start += step;
      if (start >= target) {
        el.textContent = target;
        clearInterval(counter);
      } else {
        el.textContent = start;
      }
    }, 60);
  };
  window.addEventListener('load', () => {
    animateCount("mentors", 540);
    animateCount("mentees", 1200);
    animateCount("groups", 210);
  });
</script>

<!-- TESTIMONIALS SLIDER -->
<section id="testimonies" class="bg-white py-20 px-6">
  <div class="max-w-6xl mx-auto text-center">
    <h3 class="text-3xl font-bold text-purple-900 mb-8" data-aos="fade-up">Stories from the Kingdom</h3>
    <div class="swiper mySwiper max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="200">
      <div class="swiper-wrapper">
        <div class="swiper-slide glass p-6 rounded-lg shadow transform transition-all duration-500 hover:scale-105 tilt-hover">
          <div class="text-yellow-400 text-2xl mb-4">★★★★★</div>
          <p class="text-gray-700">"KingdomLink changed my life. I found purpose and a mentor who walks with God."</p>
          <p class="mt-2 font-bold text-purple-800">— Ruth A.</p>
        </div>
        <div class="swiper-slide glass p-6 rounded-lg shadow transform transition-all duration-500 hover:scale-105 tilt-hover">
          <div class="text-yellow-400 text-2xl mb-4">★★★★★</div>
          <p class="text-gray-700">"From mentee to mentor — it's not just growth, it's transformation."</p>
          <p class="mt-2 font-bold text-blue-800">— David K.</p>
        </div>
        <div class="swiper-slide glass p-6 rounded-lg shadow transform transition-all duration-500 hover:scale-105 tilt-hover">
          <div class="text-yellow-400 text-2xl mb-4">★★★★★</div>
          <p class="text-gray-700">"We've launched 5 groups through this ministry. Glory to God!"</p>
          <p class="mt-2 font-bold text-blue-800">— Pastor Chima</p>
        </div>
      </div>
      <div class="swiper-pagination mt-4"></div>
    </div>
  </div>
</section>

<script>
  const swiper = new Swiper('.mySwiper', {
    loop: true,
    autoplay: {
      delay: 6000,
    },
    pagination: {
      el: '.swiper-pagination',
      clickable: true,
    }
  });
</script>

<!-- NEWSLETTER SECTION -->
<section class="bg-blue-900 text-white py-20 px-6">
  <div class="max-w-2xl mx-auto text-center">
    <h3 class="text-3xl font-bold mb-4">Stay in the Flow of Purpose</h3>
    <p class="mb-6 text-white/80">Get updates, mentorship tips, and scriptures directly in your inbox.</p>
    <form class="flex flex-col md:flex-row items-center justify-center gap-4">
      <input type="email" placeholder="Enter your email" class="px-4 py-3 w-full md:w-2/3 rounded focus:outline-none text-gray-800" required>
      <button type="submit" class="bg-yellow-400 text-black font-semibold px-6 py-3 rounded hover:bg-yellow-300">Subscribe</button>
    </form>
  </div>
</section>

<!-- CALL TO ACTION -->
<section class="bg-gradient-to-r from-blue-800 to-blue-600 text-white py-16 text-center">
  <div class="max-w-5xl mx-auto px-6 text-center" data-aos="fade-up" data-aos-duration="1000">
    <h3 class="text-3xl font-bold mb-4 animate__animated animate__fadeIn">Join the Kingdom Army Today</h3>
    <p class="text-white/80 mb-6">Whether you're a mentor, mentee, or ministry leader — your purpose is needed.</p>
    <div class="animate__animated animate__pulse animate__infinite animate__slow">
      <a href="../auth/register.php" class="gradient-btn text-white px-6 py-3 font-semibold rounded transform transition-all duration-300 hover:scale-110 hover:shadow-lg">Create Your KingdomLink Account</a>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-gray-900 text-white py-10">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-3 gap-10">
      <div data-aos="fade-right" data-aos-duration="800">
        <h3 class="text-xl font-bold mb-4 text-blue-400">👑 KingdomLink</h3>
        <p class="text-gray-400">Connecting mentors and mentees through faith-based guidance for spiritual and personal growth.</p>
        <div class="mt-4 flex space-x-4">
          <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300"><i class="fab fa-twitter"></i></a>
          <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
      
      <div data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
        <h3 class="text-lg font-bold mb-4 text-purple-400">Quick Links</h3>
        <ul class="space-y-2 text-gray-400">
          <li><a href="#mission" class="hover:text-white transition-colors duration-300 flex items-center"><span class="mr-2">→</span> Our Mission</a></li>
          <li><a href="#features" class="hover:text-white transition-colors duration-300 flex items-center"><span class="mr-2">→</span> Features</a></li>
          <li><a href="#testimonies" class="hover:text-white transition-colors duration-300 flex items-center"><span class="mr-2">→</span> Testimonies</a></li>
          <li><a href="../auth/login.php" class="hover:text-white transition-colors duration-300 flex items-center"><span class="mr-2">→</span> Login</a></li>
        </ul>
      </div>
      
      <div data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
        <h3 class="text-lg font-bold mb-4 text-purple-400">Contact</h3>
        <ul class="space-y-2 text-gray-400">
          <li class="flex items-center"><span class="mr-2">✉️</span> Email: info@kingdomlink.org</li>
          <li class="flex items-center"><span class="mr-2">📞</span> Phone: (555) 123-4567</li>
          <li class="flex items-center"><span class="mr-2">📍</span> Address: 123 Faith Street, Spirit City</li>
        </ul>
      </div>
    </div>
    
    <div class="border-t border-gray-800 mt-10 pt-6 text-center text-gray-500" data-aos="fade-up" data-aos-duration="800">
      <p>&copy; <?= date('Y') ?> KingdomLink. All rights reserved.</p>
    </div>
  </div>
</footer>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

<!-- Hamburger Menu JavaScript -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeIcon = document.querySelector('.close-icon');
    const body = document.body;
    let isOpen = false;

    function resetAnimations() {
      const animatedElements = mobileMenu.querySelectorAll('.animate__animated');
      animatedElements.forEach(el => {
        el.classList.remove('animate__animated', 'animate__fadeInRight', 'animate__fadeInUp');
        void el.offsetWidth; // Trigger reflow
        el.classList.add('animate__animated');
        if (
          el.classList.contains('animate__delay-1s') ||
          el.classList.contains('animate__delay-2s') ||
          el.classList.contains('animate__delay-3s') ||
          el.classList.contains('animate__delay-4s') ||
          el.classList.contains('animate__delay-5s') ||
          el.classList.contains('animate__delay-6s')
        ) {
          el.classList.add('animate__fadeInRight');
        } else if (el.parentElement && el.parentElement.classList.contains('flex-col')) {
          el.classList.add('animate__fadeInUp');
        } else {
          el.classList.add('animate__fadeInRight');
        }
      });
    }

    function toggleMenu() {
      isOpen = !isOpen;
      mobileMenu.classList.toggle('translate-x-full', !isOpen);
      mobileMenu.classList.toggle('translate-x-0', isOpen);
      mobileMenu.classList.toggle('opacity-0', !isOpen);
      mobileMenu.classList.toggle('opacity-100', isOpen);
      mobileMenu.classList.toggle('pointer-events-none', !isOpen);
      mobileMenu.classList.toggle('pointer-events-auto', isOpen);
      mobileMenu.classList.toggle('open', isOpen);
      menuToggle && menuToggle.classList.toggle('active', isOpen);
      body.classList.toggle('overflow-hidden', isOpen);
      if (isOpen) {
        body.classList.add('bg-gray-900/20', 'transition-all', 'duration-300');
        resetAnimations();
      } else {
        body.classList.remove('bg-gray-900/20', 'transition-all', 'duration-300');
      }
    }

    if (menuToggle) menuToggle.addEventListener('click', toggleMenu);
    if (closeIcon) closeIcon.addEventListener('click', toggleMenu);

    // staggered animation delays for links
    const links = Array.from(mobileMenu.querySelectorAll('a'));
    links.forEach((link, i) => {
      link.style.animationDelay = `${i * 80}ms`;
    });

    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => { if (isOpen) toggleMenu(); });
    });

    document.addEventListener('click', function (event) {
      if (isOpen && !mobileMenu.contains(event.target) && !menuToggle.contains(event.target)) {
        toggleMenu();
      }
    });

    document.addEventListener('keydown', function (event) {
      if (isOpen && event.key === 'Escape') {
        toggleMenu();
      }
    });
  });
</script>

<!-- MENTEE LIST (HIDDEN BY DEFAULT) -->
<div id="menteesList" class="hidden">
  <h2 class="text-2xl font-bold mb-4">My Mentees</h2>
  <ul class="space-y-2">
    <?php
      // Safely render mentees only if session and DB are available
      try {
        if (!empty($_SESSION['user']['id']) && isset($pdo) && $pdo instanceof PDO) {
          $mentorId = $_SESSION['user']['id'];
          $stmt = $pdo->prepare(
            "SELECT m.id, m.name, m.email
             FROM mentees m
             JOIN mentor_mentee mm ON mm.mentee_id = m.id
             WHERE mm.mentor_id = ?"
          );
          $stmt->execute([$mentorId]);
          foreach ($stmt as $mentee) {
            echo '<li class="bg-white dark:bg-gray-800 p-3 rounded shadow flex justify-between items-center">';
            echo '<span>' . htmlspecialchars($mentee['name']) . ' <span class="text-gray-500 text-xs">(' . htmlspecialchars($mentee['email']) . ')</span></span>';
            echo '</li>';
          }
        }
      } catch (Throwable $e) {
        // Silently ignore in public page; optionally log elsewhere
      }
    ?>
  </ul>
</div>

</body>
</html>
