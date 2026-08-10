<?php
include('db_connect.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // SQL to delete a record
    $sql = "DELETE FROM resources WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        // Success: Go back to the list
        header("Location: view_resources.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
}
?>