<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isset($_POST['register_btn'])) {
    $name     = sanitize($_POST['name']);
    $email    = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :pass, 'student')");
        $stmt->execute(['name' => $name, 'email' => $email, 'pass' => $password]);
        
        $_SESSION['success'] = "Registration successful! You can now log in.";
        redirect('login.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = "Email already registered or system error.";
        redirect('register.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - LMS Portal</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="h-full bg-slate-900 flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-slate-800 p-8 rounded-3xl border border-slate-700 shadow-2xl">
    <h2 class="text-2xl font-bold text-white mb-2">Student Registration</h2>
    <p class="text-xs text-slate-400 mb-6">Create your student account to access course modules.</p>
    
    <?php show_alert(); ?>

    <form action="" method="POST" class="space-y-4">
      <div>
        <label class="block text-xs font-semibold text-slate-300 mb-1">Full Name</label>
        <input type="text" name="name" required class="w-full px-3 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-white text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-300 mb-1">Email Address</label>
        <input type="email" name="email" required class="w-full px-3 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-white text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-300 mb-1">Password</label>
        <input type="password" name="password" required class="w-full px-3 py-2.5 bg-slate-900 border border-slate-700 rounded-xl text-white text-xs focus:ring-2 focus:ring-indigo-500 focus:outline-none">
      </div>
      <button type="submit" name="register_btn" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-lg transition-all">Register Account</button>
    </form>
    <p class="text-center text-xs text-slate-400 mt-6">Already have an account? <a href="login.php" class="text-indigo-400 font-semibold hover:underline">Sign In</a></p>
  </div>
</body>
</html>