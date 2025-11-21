<?php
session_start();
include 'db_connect.php';

$dish_name = $_GET['dish_name'] ?? '';
$dish_name = mysqli_real_escape_string($conn, $dish_name);

$sql = "SELECT hotel_name, rating, review_summary 
        FROM hotel_reviews 
        WHERE dish_name = '$dish_name' 
        ORDER BY rating DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($dish_name); ?> Reviews</title>
    <link rel="stylesheet" type="text/css" href="CSS/dish.css">
    <script src="JS/rating.js"></script>

</head>
<body>
    <!-- Header (same as home.php style) -->
    <header>
        <div class="logo">FoodHub</div>
        <nav>
            <a href="home.php">Home</a>
            <a href="admin_login.php">Admin</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <div class="container">
        <h2><?php echo htmlspecialchars($dish_name); ?> - Hotels & Reviews</h2>
        <hr>

        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='review-card'>";
                echo "<h3>" . htmlspecialchars($row['hotel_name']) . "</h3>";
                echo "<div class='rating-stars' data-value='" . $row['rating'] . "'></div>";
                echo "<p>" . htmlspecialchars($row['review_summary']) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No reviews yet for this dish.</p>";
        }
        ?>
    </div>
</body>
</html>
