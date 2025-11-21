<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

include 'db_connect.php';

// Handle form submit
$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dish_name = $_POST['dish_name'];
    $hotel_name = $_POST['hotel_name'];
    $rating = $_POST['rating'];
    $review_summary = $_POST['review_summary'];

    $sql = "INSERT INTO hotel_reviews (dish_name, hotel_name, rating, review_summary) 
            VALUES ('$dish_name', '$hotel_name', '$rating', '$review_summary')";

    if ($conn->query($sql) === TRUE) {
        $message = "✅ Review added successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
        <link rel="stylesheet" href="CSS/admin_dashboard.css">
</head>
<body>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?> (Admin)</h2>
    <a href="logout.php">Logout</a>
    <hr>

    <h3>Add Review</h3>
    <?php if ($message) echo "<p><b>$message</b></p>"; ?>

    <form method="POST">
        <label>Dish Name:</label><br>
        <input type="text" name="dish_name" required><br><br>

        <label>Hotel Name:</label><br>
        <input type="text" name="hotel_name" required><br><br>

        <label>Rating (1–5):</label><br>
        <input type="number" name="rating" min="1" max="5" required><br><br>

        <label>Review Summary:</label><br>
        <textarea name="review_summary" rows="3" cols="40" required></textarea><br><br>

        <button type="submit">Add Review</button><br>
        
        <a href="admin_review.php">Change Review</a>

    </form>
</body>
</html>
