<?php
session_start();
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../pages/add_student.php");
    exit();
}

$name     = trim($_POST['name']);
$email    = trim($_POST['email']);
$phone    = trim($_POST['phone']);
$class_id = $_POST['class_id'];
$subjects = $_POST['subjects'] ?? [];

mysqli_begin_transaction($conn);

try {

    /* INSERT STUDENT */
    $stmt = mysqli_prepare($conn, "
        INSERT INTO students (name, email, phone, class_id)
        VALUES (?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param($stmt, "sssi", $name, $email, $phone, $class_id);
    mysqli_stmt_execute($stmt);

    $student_id = mysqli_insert_id($conn);

    /* INSERT SUBJECTS */
    if (!empty($subjects)) {

        $stmt2 = mysqli_prepare($conn, "
            INSERT INTO student_subjects (student_id, subject_id)
            VALUES (?, ?)
        ");

        foreach ($subjects as $sub_id) {
            mysqli_stmt_bind_param($stmt2, "ii", $student_id, $sub_id);
            mysqli_stmt_execute($stmt2);
        }
    }

    mysqli_commit($conn);

    header("Location: ../pages/students.php");
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Error: " . $e->getMessage());
}