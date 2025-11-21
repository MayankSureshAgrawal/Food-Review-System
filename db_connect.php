<?php
$host = "localhost";
$user = "root";   // default user in XAMPP
$pass = "";       // default password in XAMPP is empty
$db   = "food_review"; // name of your database

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
