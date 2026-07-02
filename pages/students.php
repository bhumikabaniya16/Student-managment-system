<?php
include("../includes/auth.php");
require_once "../config/database.php";
require_once "../includes/header.php";
require_once "../includes/navbar.php";

/* ===== PAGINATION SETTINGS ===== */
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

/* ===== SEARCH ===== */
$search = $_GET['search'] ?? '';

$where = "";

if (!empty($search)) {
    $where = "WHERE s.name LIKE '%$search%' 
              OR s.email LIKE '%$search%' 
              OR s.phone LIKE '%$search%'";
}

/* ===== MAIN QUERY ===== */
$query = "
SELECT 
    s.id,
    s.name,
    s.email,
    s.phone,
    c.class_name,
    GROUP_CONCAT(DISTINCT sub.subject_name SEPARATOR ', ') AS subjects
FROM students s
LEFT JOIN classes c ON s.class_id = c.id
LEFT JOIN student_subjects ss ON s.id = ss.student_id
LEFT JOIN subjects sub ON ss.subject_id = sub.id
$where
GROUP BY s.id
ORDER BY s.created_at DESC
LIMIT $limit OFFSET $offset
";

$result = mysqli_query($conn, $query);

/* ===== TOTAL RECORDS ===== */
$totalQuery = "SELECT COUNT(*) as total FROM students s $where";
$totalResult = mysqli_query($conn, $totalQuery);
$totalRow = mysqli_fetch_assoc($totalResult);

$totalPages = ceil($totalRow['total'] / $limit);
?>

<div class="container">

<h2>Students List</h2>

<!-- SEARCH BOX -->
<form method="GET" style="margin-bottom:15px;">
    <input type="text" name="search" placeholder="Search student..."
        value="<?php echo $search; ?>"
        style="padding:8px; width:250px;">

    <button type="submit" style="padding:8px 12px;">Search</button>
</form>

<!-- TABLE -->
<table class="table">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Class</th>
    <th>Subjects</th>
    <th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td><?php echo $row['phone']; ?></td>
    <td><?php echo $row['class_name']; ?></td>
    <td><?php echo !empty($row['subjects']) ? $row['subjects'] : 'N/A'; ?></td>

    <td>
        <a href="edit_student.php?id=<?php echo $row['id']; ?>">Edit</a>
        |
        <a href="../actions/delete_student.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure?')">
            Delete
        </a>
    </td>
</tr>

<?php } ?>

</table>

<!-- PAGINATION -->
<div style="margin-top:20px; text-align:center;">

<?php for ($i = 1; $i <= $totalPages; $i++) { ?>

    <a href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>"
       style="padding:6px 10px; margin:2px; background:#007bff; color:white; text-decoration:none; border-radius:4px;">
        <?php echo $i; ?>
    </a>

<?php } ?>

</div>

</div>

<?php require_once "../includes/footer.php"; ?>