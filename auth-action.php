<?php
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EduPulse Learning Management System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="h-full bg-slate-900 text-white flex flex-col justify-between">
  <header class="p-6 max-w-7xl mx-auto w-full flex items-center justify-between">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white">
        <i class="fa-solid fa-graduation-cap text-lg"></i>
      </div>
      <span class="text-xl font-extrabold">EduPulse LMS</span>
    </div>
    <div class="flex items-center gap-3">
      <a href="login.php" class="px-4 py-2 text-xs font-bold text-slate-300 hover:text-white">Login</a>
      <a href="register.php" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-xl shadow-lg">Register</a>
    </div>
  </header>

  <main class="max-w-4xl mx-auto px-4 text-center space-y-6 my-auto">
    <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-white via-indigo-200 to-indigo-400">
      Centralized Academic Management System
    </h1>
    <p class="text-slate-400 text-sm sm:text-base max-w-2xl mx-auto">
      Manage courses, assignments, student attendance, and online quizzes seamlessly using a secure role-based web portal.
    </p>
    <div class="pt-4 flex items-center justify-center gap-4">
      <a href="login.php" class="px-6 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm rounded-xl shadow-xl shadow-indigo-600/30 transition-all">Get Started &rarr;</a>
    </div>
  </main>

  <footer class="p-6 text-center text-xs text-slate-500 border-t border-slate-800">
    &copy; <?= date('Y'); ?> EduPulse LMS &bull; Built with PHP & MySQL.
  </footer>
</body>
</html>