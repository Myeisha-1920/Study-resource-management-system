<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
include('db_connect.php'); // Your existing code starts here
if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    
    // Path where files will be stored
    $target_dir = "uploads/";
    $file_name = basename($_FILES["file"]["name"]);
    $target_file = $target_dir . $file_name;

    // Moving the file to the 'uploads' folder
    if (move_uploaded_file($_FILES["file"]["tmp_name"], $target_file)) {
        // Inserting data into the database
        $sql = "INSERT INTO resources (title, subject, file_name) VALUES ('$title', '$subject', '$file_name')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Resource and File Uploaded Successfully!'); window.location='view_resources.php';</script>";
        }
    } else {
        echo "Error: Could not upload file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Resource</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container card p-4 shadow-sm" style="max-width: 500px;">
        <h2 class="mb-4">Upload New Resource</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Resource Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Subject</label>
                <input type="text" name="subject" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Select File (PDF/Image)</label>
                <input type="file" name="file" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100">Upload Now</button>
            <a href="view_resources.php" class="btn btn-secondary w-100 mt-2">Back to List</a>
        </form>
    </div>
</body>
</html>