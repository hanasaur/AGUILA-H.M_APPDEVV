<?php
session_start();
include "../config/db.php";

if (isset($_POST['login'])) {
    $res = $conn->query("SELECT * FROM users WHERE username='$_POST[username]'");
    $user = $res->fetch_assoc();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user'] = $user['username'];
        header("Location: ../students/dashboard.php");
    }
}
?>

<link rel="stylesheet" href="../assets/style.css">
<script src="../assets/script.js"></script>

<div class="card">
    <h2>Welcome Back</h2>
    <p>Login to your account</p>

    <form method="POST" onsubmit="return validateForm()">
        <input type="text" name="username" required placeholder="Username">
        <input type="password" name="password" required placeholder="Password">
        <button name="login" onclick="loading(this)">Login</button>
    </form>

    <p><a href="signup.php">Create an account</a></p>
</div>