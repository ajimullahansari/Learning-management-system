<?php
require_once 'includes/functions.php';

// Agar user already logged in hai toh dashboard par redirect karein
if (isset($_SESSION['user_id'])) {
    redirect($_SESSION['role'] . '/index.php');
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - EduPulse LMS Portal</title>
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- FontAwesome Icons CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Custom Stylesheets -->
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/auth.css">
</head>
<body class="h-full bg-slate-900 flex items-center justify-center p-4 sm:p-6 lg:p-8 relative overflow-hidden">

  <!-- Background Glow FX -->
  <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-600/25 rounded-full blur-3xl pointer-events-none"></div>
  <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-violet-600/25 rounded-full blur-3xl pointer-events-none"></div>

  <!-- Main Split Card -->
  <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-12 rounded-3xl overflow-hidden shadow-2xl border border-slate-700/60 z-10 glass-dark">
    
    <!-- Left Hero Banner (Desktop View) -->
    <div class="hidden lg:flex lg:col-span-5 bg-gradient-to-br from-indigo-600 via-indigo-700 to-violet-800 p-8 flex-col justify-between relative overflow-hidden">
      <div class="z-10">
        <div class="w-12 h-12 rounded-2xl bg-white/20 backdrop-blur-md flex items-center justify-center text-white mb-6 shadow-inner">
          <i class="fa-solid fa-graduation-cap text-2xl"></i>
        </div>
        <h2 class="text-3xl font-extrabold text-white leading-tight mb-3">EduPulse LMS</h2>
        <p class="text-indigo-100 text-xs leading-relaxed">Centralized academic portal for course materials, assignments, attendance tracking, and evaluations.</p>
      </div>

      <div class="z-10 border-t border-white/20 pt-4 mt-8">
        <p class="text-[11px] text-indigo-200/80 font-medium">Role-Based Access Control &bull; PHP & MySQL Engine</p>
      </div>
    </div>

    <!-- Right Login Form Panel -->
    <div class="lg:col-span-7 p-6 sm:p-10 flex flex-col justify-center bg-slate-900/90">
      
      <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-1">Welcome Back 👋</h1>
        <p class="text-xs text-slate-400">Enter your credentials to access your academic dashboard.</p>
      </div>

      <!-- Flash Alert Message Display -->
      <?php show_alert(); ?>

      <!-- Form Submits to actions/auth-action.php -->
      <form action="actions/auth-action.php" method="POST" class="space-y-4">
        
        <!-- Email Input -->
        <div>
          <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Email Address</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
              <i class="fa-regular fa-envelope text-sm"></i>
            </div>
            <input type="email" name="email" required placeholder="admin@lms.com" 
              class="w-full pl-10 pr-4 py-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white placeholder-slate-500 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
          </div>
        </div>

        <!-- Password Input -->
        <div>
          <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Password</label>
          <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500">
              <i class="fa-solid fa-lock text-sm"></i>
            </div>
            <input type="password" name="password" required placeholder="••••••••" 
              class="w-full pl-10 pr-4 py-3 bg-slate-800/90 border border-slate-700 rounded-xl text-white placeholder-slate-500 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
          </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" name="login_btn" 
          class="w-full py-3.5 px-4 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-indigo-600/30 transition-all duration-200 flex items-center justify-center gap-2 mt-2">
          <span>Sign In to Portal</span>
          <i class="fa-solid fa-arrow-right text-xs"></i>
        </button>

      </form>

      <!-- Testing Credentials Box -->
      <div class="mt-8 p-4 rounded-2xl bg-slate-800/60 border border-slate-700/80 text-[11px] text-slate-400">
        <p class="font-bold text-slate-300 mb-2">Demo Login Credentials:</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
          <div><strong class="text-indigo-400">Admin:</strong> admin@lms.com</div>
          <div><strong class="text-indigo-400">Teacher:</strong> teacher@lms.com</div>
          <div><strong class="text-indigo-400">Student:</strong> student@lms.com</div>
        </div>
      </div>

      <div class="mt-6 text-center text-xs text-slate-400">
        Don't have a student account? <a href="register.php" class="text-indigo-400 font-bold hover:underline">Register Here</a>
      </div>

    </div>

  </div>

  <script src="assets/js/main.js"></script>
</body>
</html>