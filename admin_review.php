<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit;
}

include 'db_connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Manage Reviews</title>
    <link rel="stylesheet" href="CSS/admin_dashboard.css">
    <style>
        .review-card {
            margin: 15px 0;
            padding: 15px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        .review-card b {
            color: #ff7043;
        }
        .review-card a {
            text-decoration: none;
            margin-right: 10px;
            font-weight: bold;
        }
        .review-card a:hover {
            color: red;
        }
    </style>
</head>
<body>
    <h2>Manage Reviews</h2>
    <a href="admin_dashboard.php">⬅ Back to Dashboard</a> | 
    <a href="logout.php">Logout</a>
    <hr>

    <?php
    $result = $conn->query("SELECT * FROM hotel_reviews ORDER BY dish_name ASC");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='review-card'>";
            echo "<b>Dish:</b> " . htmlspecialchars($row['dish_name']) . "<br>";
            echo "<b>Hotel:</b> " . htmlspecialchars($row['hotel_name']) . "<br>";
            echo "<b>Rating:</b> " . $row['rating'] . "/5<br>";
            echo "<b>Review:</b> " . htmlspecialchars($row['review_summary']) . "<br><br>";

            echo "<a href='update_review.php?review_summary=" . urlencode($row['review_summary']) . "'>✏ Update</a> 
                  <a href='delete_review.php?review_summary=" . urlencode($row['review_summary']) . "' onclick=\"return confirm('Are you sure you want to delete this review?')\">🗑 Delete</a>";
            echo "</div>";
        }
    } else {
        echo "<p>No reviews yet.</p>";
    }
    ?>
</body>
</html>
