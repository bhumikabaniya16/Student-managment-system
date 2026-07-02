<?php
include("../includes/auth.php");
require_once "../config/database.php";

$classResult = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name");
$subjectResult = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name");

require_once "../includes/header.php";
require_once "../includes/navbar.php";
?>
<div class="container">

    <h2>Add Student</h2>

    <form action="../actions/save_student.php" method="POST">

        <div class="form-group">
            <label>Student Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" required>
        </div>

        <div class="form-group">
            <label>Gender</label>

            <input type="radio" name="gender" value="Male" required> Male

            <input type="radio" name="gender" value="Female"> Female
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="dob" required>
        </div>

        <div class="form-group">
            <label>Class</label>

            <select name="class_id" required>

                <option value="">Select Class</option>

                <?php while($class = mysqli_fetch_assoc($classResult)){ ?>

                    <option value="<?php echo $class['id']; ?>">
                        <?php echo $class['class_name']; ?>
                    </option>

                <?php } ?>

            </select>

        </div>

        <div class="form-group">

            <label>Subjects</label>

            <?php while($subject = mysqli_fetch_assoc($subjectResult)){ ?>

                <div>

                    <input
                        type="checkbox"
                        name="subjects[]"
                        value="<?php echo $subject['id']; ?>">

                    <?php echo $subject['subject_name']; ?>

                </div>

            <?php } ?>

        </div>

        <div class="form-group">

            <label>Address</label>

            <textarea
                name="address"
                rows="4"
                required></textarea>

        </div>

        <button type="submit">
            Save Student
        </button>

    </form>

</div>

<?php
require_once "../includes/footer.php";
?>

