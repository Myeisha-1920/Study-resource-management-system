<?php
include "db_connect.php";

$id = isset($_GET['id']) ? $_GET['id'] :0;

// 1. Increase download count
$conn->query("UPDATE resources 
SET download_count = download_count + 1 
WHERE id='$id'");

// 2. Get file name from database
$result = $conn->query("SELECT file FROM resources WHERE id=$id");
$row = $result->fetch_assoc();

$file = "uploads/" . $row['file'];

// 3. Open/download file
header("Location: $file");
exit();
?>