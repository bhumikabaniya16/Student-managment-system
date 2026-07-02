<?php
session_start();
require_once "../config/database.php";

$id = $_POST['id'];

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$class_id = $_POST['class_id'];
$subjects = $_POST['subjects'] ?? [];

mysqli_begin_transaction($conn);

try {

    // update student
    $stmt = mysqli_prepare($conn, "
        UPDATE students 
        SET name=?, email=?, phone=?, class_id=?
        WHERE id=?
    ");

    mysqli_stmt_bind_param($stmt, "sssii", $name, $email, $phone, $class_id, $id);
    mysqli_stmt_execute($stmt);

    // remove old subjects
    mysqli_query($conn, "DELETE FROM student_subjects WHERE student_id=$id");

    // insert new subjects
    if (!empty($subjects)) {
        $stmt2 = mysqli_prepare($conn, "
            INSERT INTO student_subjects (student_id, subject_id)
            VALUES (?, ?)
        ");

        foreach ($subjects as $sub_id) {
            mysqli_stmt_bind_param($stmt2, "ii", $id, $sub_id);
            mysqli_stmt_execute($stmt2);
        }
    }

    mysqli_commit($conn);

    header("Location: ../pages/students.php");
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Update failed");
}