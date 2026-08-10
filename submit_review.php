<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "your_database_name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $resource_id = $_POST['resource_id'];
    $rating = $_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    $sql = "INSERT INTO reviews (resource_id, rating, comment) VALUES ('$resource_id', '$rating', '$comment')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Review submitted successfully!'); window.location.href='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>