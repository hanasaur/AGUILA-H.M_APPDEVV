<?php
include "../config/db.php";

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users (username,password) VALUES ('$username','$password')");
    header("Location: login.php");
}
?>

<link rel="stylesheet" href="../assets/style.css">
<script src="../assets/script.js"></script>

<div class="card">
    <h2>Create Account</h2>
    <p>Register to continue</p>

    <form method="POST" onsubmit="return validateForm()">
        <input type="text" name="username" required placeholder="Username">
        <input type="password" name="password" required placeholder="Password">
        <button name="signup" onclick="loading(this)">Sign Up</button>
    </form>

    <p><a href="login.php">Already have an account?</a></p>
</div>