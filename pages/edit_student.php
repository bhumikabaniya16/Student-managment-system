<?php
include("../includes/auth.php");
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Invalid Student ID");
}

/* Fetch student */
$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Student not found");
}

/* Classes */
$classResult = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name");

/* Subjects */
$subjectResult = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");

/* Selected subjects */
$selectedSubjects = [];
$subQuery = mysqli_query($conn, "SELECT subject_id FROM student_subjects WHERE student_id=$id");

while ($row = mysqli_fetch_assoc($subQuery)) {
    $selectedSubjects[] = $row['subject_id'];
}
?>

<div class="container">

<h2>Edit Student</h2>

<form action="../actions/update_student.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">

    <label>Name</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>

    <label>Phone</label>
    <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required>

    <label>Class</label>
    <select name="class_id" required>
        <option value="">Select Class</option>
        <?php while($class = mysqli_fetch_assoc($classResult)) { ?>
            <option value="<?php echo $class['id']; ?>"
                <?php if($class['id'] == $student['class_id']) echo "selected"; ?>>
                <?php echo $class['class_name']; ?>
            </option>
        <?php } ?>
    </select>

    <label>Subjects</label>
    <div class="checkbox-group">
        <?php while($sub = mysqli_fetch_assoc($subjectResult)) { ?>
            <label>
                <input type="checkbox" name="subjects[]"
                    value="<?php echo $sub['id']; ?>"
                    <?php if(in_array($sub['id'], $selectedSubjects)) echo "checked"; ?>>
                <?php echo $sub['subject_name']; ?>
            </label>
        <?php } ?>
    </div>

    <button type="submit">Update Student</button>

</form>

</div>

<?php require_once "../includes/footer.php"; ?>