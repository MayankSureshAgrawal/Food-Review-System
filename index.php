<?php
session_start();
include 'db_connect.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // check if user exists
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $_SESSION['username'] = $username;
        header('location:home.php'); // redirect after successful login
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Food Review System</title>
    <link rel="stylesheet" href="CSS/index.css">
    <script src="JS/script.js"></script>
</head>
<body>
    <h1>Tasty Bite</h1>
    <h2>User Login</h2>

    <form method="POST" action="">
        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <p style="color:red;"><?php echo $error; ?></p>

    <br>
    <a href="register.php">Register as User</a><br>
    <a href="admin_login.php">Login as Admin</a>
</body>
</html>
