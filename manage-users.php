<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

check_role(['admin']);

// Add Course Action
if (isset($_POST['add_course_btn'])) {
    $course_name = sanitize($_POST['course_name']);
    $teacher_id  = !empty($_POST['teacher_id']) ? intval($_POST['teacher_id']) : null;
    $description = sanitize($_POST['description']);

    try {
        $stmt = $pdo->prepare("INSERT INTO courses (course_name, teacher_id, description) VALUES (:cname, :tid, :desc)");
        $stmt->execute(['cname' => $course_name, 'tid' => $teacher_id, 'desc' => $description]);

        $_SESSION['success'] = "Course created successfully!";
        redirect('../admin/manage-courses.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
        redirect('../admin/manage-courses.php');
    }
}

// Delete Course Action
if (isset($_GET['delete_course'])) {
    $course_id = intval($_GET['delete_course']);

    try {
        $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = :id");
        $stmt->execute(['id' => $course_id]);

        $_SESSION['success'] = "Course deleted successfully!";
        redirect('../admin/manage-courses.php');
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
        redirect('../admin/manage-courses.php');
    }
}
?>