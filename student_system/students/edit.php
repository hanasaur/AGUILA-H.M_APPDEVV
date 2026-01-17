<?php
include "../config/db.php";
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $conn->query("UPDATE students SET
        last_name='$_POST[last_name]',
        first_name='$_POST[first_name]',
        middle_initial='$_POST[middle_initial]',
        course='$_POST[course]',
        year_level='$_POST[year]'
    WHERE id=$id");

    header("Location: dashboard.php");
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="card">
    <h2>Edit Student</h2>

    <form method="POST" onsubmit="return validateForm()">

    <input name="last_name" value="<?= $data['last_name'] ?>" required>
    <input name="first_name" value="<?= $data['first_name'] ?>" required>
    <input name="middle_initial" maxlength="1" value="<?= $data['middle_initial'] ?>" required>

    <select name="course" required>
        <option><?= $data['course'] ?></option>
        <option>BSIS</option>
        <option>BSA</option>
        <option>BSED</option>
    </select>

    <select name="year" required>
        <option><?= $data['year_level'] ?></option>
        <option>FIRST YEAR</option>
        <option>SECOND YEAR</option>
        <option>THIRD YEAR</option>
        <option>FOURTH YEAR</option>
    </select>

    <button name="update">Update Student</button>
</form>
</div>