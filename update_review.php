<?php
include 'db_connect.php';

$review_summary = mysqli_real_escape_string($conn, $_GET['review_summary']);
$result = $conn->query("SELECT * FROM hotel_reviews WHERE review_summary='$review_summary'");
$review = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dish_name = mysqli_real_escape_string($conn, $_POST['dish_name']);
    $hotel_name = mysqli_real_escape_string($conn, $_POST['hotel_name']);
    $rating = intval($_POST['rating']);
    $new_summary = mysqli_real_escape_string($conn, $_POST['review_summary']);

    $sql = "UPDATE hotel_reviews 
            SET dish_name='$dish_name', hotel_name='$hotel_name', rating=$rating, review_summary='$new_summary'
            WHERE review_summary='$review_summary'";

    if ($conn->query($sql)) {
        header("Location: admin_dashboard.php?msg=Review+Updated");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Review</title>
</head>
<body>
    <h2>Update Review</h2>
    <form method="post">
        <label>Dish Name:</label><br>
        <input type="text" name="dish_name" value="<?= htmlspecialchars($review['dish_name']) ?>" required><br><br>

        <label>Hotel Name:</label><br>
        <input type="text" name="hotel_name" value="<?= htmlspecialchars($review['hotel_name']) ?>" required><br><br>

        <label>Rating:</label><br>
        <input type="number" name="rating" min="1" max="5" value="<?= $review['rating'] ?>" required><br><br>

        <label>Review Summary:</label><br>
        <textarea name="review_summary" required><?= htmlspecialchars($review['review_summary']) ?></textarea><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
