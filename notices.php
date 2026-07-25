<?php
require_once '../config/db.php';
require_once '../includes/functions.php';
check_login();

// 1. Upload Material
if (isset($_POST['upload_material_btn'])) {
    check_role(['teacher']);
    $course_id = intval($_POST['course_id']);
    $title     = sanitize($_POST['title']);
    
    if (isset($_FILES['material_file']) && $_FILES['material_file']['error'] === 0) {
        $file_name = time() . '_' . basename($_FILES['material_file']['name']);
        $target_dir = "../uploads/study_materials/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        move_uploaded_file($_FILES['material_file']['tmp_name'], $target_dir . $file_name);
        $_SESSION['success'] = "Study material uploaded successfully!";
    }
    redirect('../teacher/study-materials.php');
}

// 2. Add Assignment Task
if (isset($_POST['add_assignment_btn'])) {
    check_role(['teacher']);
    $course_id = intval($_POST['course_id']);
    $title     = sanitize($_POST['title']);
    $due_date  = sanitize($_POST['due_date']);

    try {
        $stmt = $pdo->prepare("INSERT INTO assignments (course_id, title, due_date) VALUES (:cid, :title, :dd)");
        $stmt->execute(['cid' => $course_id, 'title' => $title, 'dd' => $due_date]);
        $_SESSION['success'] = "Assignment task created successfully!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    redirect('../teacher/assignments.php');
}

// 3. Delete Assignment
if (isset($_GET['delete_assignment'])) {
    check_role(['teacher']);
    $aid = intval($_GET['delete_assignment']);
    $pdo->prepare("DELETE FROM assignments WHERE assignment_id = :id")->execute(['id' => $aid]);
    $_SESSION['success'] = "Assignment deleted.";
    redirect('../teacher/assignments.php');
}

// 4. Save Attendance Register
if (isset($_POST['save_attendance_btn'])) {
    check_role(['teacher']);
    $course_id = intval($_POST['course_id']);
    $date      = sanitize($_POST['date']);
    $attendance_data = $_POST['attendance'] ?? [];

    try {
        // Clear existing log for this date/course to avoid duplication
        $del = $pdo->prepare("DELETE FROM attendance WHERE course_id = :cid AND date = :dt");
        $del->execute(['cid' => $course_id, 'dt' => $date]);

        $ins = $pdo->prepare("INSERT INTO attendance (student_id, course_id, date, status) VALUES (:sid, :cid, :dt, :status)");
        
        // Fetch all students to record both present and absent correctly
        $all_students = $pdo->query("SELECT user_id FROM users WHERE role = 'student'")->fetchAll();
        
        foreach ($all_students as $st) {
            $sid = $st['user_id'];
            $status = isset($attendance_data[$sid]) ? 'present' : 'absent';
            $ins->execute(['sid' => $sid, 'cid' => $course_id, 'dt' => $date, 'status' => $status]);
        }

        $_SESSION['success'] = "Attendance register saved successfully!";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error: " . $e->getMessage();
    }
    redirect('../teacher/attendance.php');
}

// 5. Student Assignment Submission
if (isset($_POST['student_submit_btn'])) {
    check_role(['student']);
    $assignment_id = intval($_POST['assignment_id']);
    
    if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] === 0) {
        $target_dir = "../uploads/submissions/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        move_uploaded_file($_FILES['submission_file']['tmp_name'], $target_dir . time() . '_' . $_FILES['submission_file']['name']);
        $_SESSION['success'] = "Assignment solution uploaded successfully!";
    }
    redirect('../student/submit-assignment.php');
}
?>