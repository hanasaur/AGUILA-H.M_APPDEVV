<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
}

$students = $conn->query("SELECT * FROM students");
?>

<link rel="stylesheet" href="../assets/style.css">
<script src="../assets/script.js"></script>

<div class="card wide" style="width:700px;">
    <h2>Student Records</h2>
    <p>Welcome, <?= $_SESSION['user'] ?></p>

    <a href="add.php">➕ Add Student</a> |
    <a href="../auth/logout.php">Logout</a>

    <table>
        <tr>
            <th>Student Name</th>
            <th>Course</th>
            <th>Year Level</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $students->fetch_assoc()) { ?>
        <tr>
            <td>
                <?= $row['last_name'] ?>,
                <?= $row['first_name'] ?>
                <?= $row['middle_initial'] ?>.
            </td>
            <td><?= $row['course'] ?></td>
            <td><?= $row['year_level'] ?></td>
            <td class="actions">
                <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>