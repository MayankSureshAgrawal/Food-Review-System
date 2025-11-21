<?php
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = $_POST['name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email    = $_POST['email'];

    // check if username already exists
    $check = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        $message = "Username already taken!";
    } else {
        $sql = "INSERT INTO users (name, username, password, email)
                VALUES ('$name', '$username', '$password', '$email')";
        if ($conn->query($sql) === TRUE) {
            // redirect to login page after successful registration
            header("Location: index.php");
            exit();
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - Food Review System</title>
     <link rel="stylesheet" href="CSS/register.css">
</head>
<body>
    <h2>User Registration</h2>

    <form method="POST" action="">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <button type="submit">Register</button>
    </form>

    <p style="color:red;"><?php echo $message; ?></p>
    <br>
    <a href="index.php">Back to Login</a>
</body>
</html>
