<?php
include("../includes/auth.php");
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

// Count students
$studentResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
$studentCount = mysqli_fetch_assoc($studentResult);

// Count classes
$classResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM classes");
$classCount = mysqli_fetch_assoc($classResult);

// Count subjects
$subjectResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM subjects");
$subjectCount = mysqli_fetch_assoc($subjectResult);
?>

<div class="container">

    <h1>Welcome, <?php echo $_SESSION['username']; ?></h1>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Students</h3>
            <h1><?php echo $studentCount['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total Classes</h3>
            <h1><?php echo $classCount['total']; ?></h1>
        </div>

        <div class="card">
            <h3>Total Subjects</h3>
            <h1><?php echo $subjectCount['total']; ?></h1>
        </div>

    </div>

</div>

<?php
require_once "../includes/footer.php";
?>