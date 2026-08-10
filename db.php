<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "study_resource_db";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Ensure UTF-8 support for special characters
mysqli_set_charset($conn, "utf8mb4");
?>