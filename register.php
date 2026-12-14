<?php
require "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name == "" || $username == "" || $password == "") {
        $message = "Please fill in all fields.";
    } else {
        $users = getUsers();
        $found = false;

        foreach ($users as $user) {
            if (strtolower($user["username"]) == strtolower($username)) {
                $found = true;
            }
        }

        if ($found) {
            $message = "Username already exists.";
        } else {
            $users[] = [
                "id" => uniqid("U"),
                "name" => $name,
                "username" => $username,
                "password" => password_hash($password, PASSWORD_DEFAULT)
            ];
            file_put_contents("data/users.json", json_encode($users, JSON_PRETTY_PRINT));
            header("Location: login.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - BudgetBuddy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="auth-box">
    <h1>BudgetBuddy</h1>
    <p>Your simple money tracker.</p>
    <h2>Create Account</h2>
    <p class="message"><?= h($message) ?></p>
    <form method="POST">
        <label>Full Name</label>
        <input type="text" name="name" required>
        <label>Username</label>
        <input type="text" name="username" required>
        <label>Password</label>
        <input type="password" name="password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>
