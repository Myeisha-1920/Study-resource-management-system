<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect data from the form
    $title = $_POST['title'];
    $subject = $_POST['subject'];
    $type = $_POST['type'];
    $link = $_POST['link'];

    // SQL query to insert data
    // Note: Use 'SUBJECT' to match your database column name exactly
    $sql = "INSERT INTO resources (title, SUBJECT, resource_type, file_path) 
            VALUES ('$title', '$subject', '$type', '$link')";

    if (mysqli_query($conn, $sql)) {
        // If successful, redirect back to the index page to see the new card
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>