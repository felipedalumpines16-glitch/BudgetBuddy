<?php
require "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    foreach (getUsers() as $user) {
        if (strtolower($user["username"]) == strtolower($username) &&
            password_verify($password, $user["password"])) {
            $_SESSION["user"] = $user["id"];
            $_SESSION["name"] = $user["name"];
            header("Location: dashboard.php");
            exit;
        }
    }
    $message = "Incorrect username or password.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - BudgetBuddy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-box">
    <h1>BudgetBuddy</h1>
    <p>Your simple money tracker.</p>
    <h2>Login</h2>
    <p class="message"><?= h($message) ?></p>
    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p>No account yet? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
