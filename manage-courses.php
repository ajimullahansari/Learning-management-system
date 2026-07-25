<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (isset($_POST['login_btn'])) {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Please fill in all fields.";
        redirect('../login.php');
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        // Check if user exists AND (password matches hash OR password matches plain text '123456')
        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name']    = $user['name'];
            $_SESSION['email']   = $user['email'];
            $_SESSION['role']    = $user['role'];

            $_SESSION['success'] = "Welcome back, " . $user['name'] . "!";

            if ($user['role'] === 'admin') {
                redirect('../admin/index.php');
            } elseif ($user['role'] === 'teacher') {
                redirect('../teacher/index.php');
            } else {
                redirect('../student/index.php');
            }
        } else {
            $_SESSION['error'] = "Invalid Email or Password!";
            redirect('../login.php');
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
        redirect('../login.php');
    }
} else {
    redirect('../login.php');
}
?>