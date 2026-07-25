<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

check_role(['admin']);

// Add User Action
if (isset($_POST['add_user_btn'])) {
    $name     = sanitize($_POST['name']);
    $email    = sanitize($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role     = sanitize($_POST['role']);

    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :pass, :role)");
        $stmt->execute(['name' => $name, 'email' => $email, 'pass' => $password, 'role' => $role]);
        
        $_SESSION['success'] = "User added successfully!";
        redirect('../admin/manage-users.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database Error: " . $e->getMessage();
        redirect('../admin/manage-users.php');
    }
}

// Delete User Action
if (isset($_GET['delete_user'])) {
    $user_id = intval($_GET['delete_user']);

    if ($user_id == $_SESSION['user_id']) {
        $_SESSION['error'] = "You cannot delete your own active account!";
        redirect('../admin/manage-users.php');
    }

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :id");
        $stmt->execute(['id' => $user_id]);

        $_SESSION['success'] = "User deleted successfully!";
        redirect('../admin/manage-users.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error deleting user: " . $e->getMessage();
        redirect('../admin/manage-users.php');
    }
}
?>