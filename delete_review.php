<?php
include 'db_connect.php';

if (isset($_GET['review_summary'])) {
    $review_summary = mysqli_real_escape_string($conn, $_GET['review_summary']);
    $sql = "DELETE FROM hotel_reviews WHERE review_summary='$review_summary'";

    if ($conn->query($sql)) {
        header("Location: admin_dashboard.php?msg=Review+Deleted");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
