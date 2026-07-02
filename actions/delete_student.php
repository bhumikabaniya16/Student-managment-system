<?php
session_start();
require_once "../config/database.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid ID");
}

mysqli_begin_transaction($conn);

try {

    // delete mapping first
    mysqli_query($conn, "DELETE FROM student_subjects WHERE student_id=$id");

    // delete student
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");

    mysqli_commit($conn);

    header("Location: ../pages/students.php");
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);
    die("Delete failed");
}