<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// XSS Protection Sanitization Function
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Redirect Helper
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Login Session Verification
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        redirect('/lms-system/login.php');
    }
}

// Role Authorization Guard
function check_role($allowed_roles = []) {
    check_login();
    if (!in_array($_SESSION['role'], $allowed_roles)) {
        redirect('/lms-system/login.php?error=unauthorized');
    }
}

// Global Dynamic Alert Renderer
function show_alert() {
    if (isset($_SESSION['success'])) {
        echo '<div role="alert" class="mb-4 p-4 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-emerald-600"></i> <span>' . $_SESSION['success'] . '</span></div>
                <button onclick="this.parentElement.remove()" class="text-emerald-500 font-bold hover:text-emerald-800">&times;</button>
              </div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div role="alert" class="mb-4 p-4 text-sm text-rose-800 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation text-rose-600"></i> <span>' . $_SESSION['error'] . '</span></div>
                <button onclick="this.parentElement.remove()" class="text-rose-500 font-bold hover:text-rose-800">&times;</button>
              </div>';
        unset($_SESSION['error']);
    }
}
?>