<?php
include "../config/db.php";

if (isset($_POST['save'])) {
    $conn->query("INSERT INTO students 
    (last_name, first_name, middle_initial, course, year_level)
    VALUES (
        '$_POST[last_name]',
        '$_POST[first_name]',
        '$_POST[middle_initial]',
        '$_POST[course]',
        '$_POST[year]'
    )");

    header("Location: dashboard.php");
}
?>

<link rel="stylesheet" href="../assets/style.css">
<script src="../assets/script.js"></script>

<div class="card">
    <h2>Add Student</h2>
    <p>Please complete all required fields</p>

    <form method="POST" onsubmit="return validateForm()">

        <input type="text" name="last_name" required placeholder="Last Name">
        <input type="text" name="first_name" required placeholder="First Name">
        <input type="text" name="middle_initial" maxlength="1" required placeholder="Middle Initial">

        <select name="course" required>
            <option value="">-- Select Course --</option>
            <option>BSIS</option>
            <option>BSA</option>
            <option>BSED</option>
        </select>

        <select name="year" required>
            <option value="">-- Select Year Level --</option>
            <option>FIRST YEAR</option>
            <option>SECOND YEAR</option>
            <option>THIRD YEAR</option>
            <option>FOURTH YEAR</option>
        </select>

        <button name="save" onclick="loading(this)">Save Student</button>
    </form>
</div>