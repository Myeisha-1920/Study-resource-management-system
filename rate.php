<?php
include "db_connect.php";

$id = $_GET['id'];
$rating = $_GET['rating'];

$sql = "UPDATE resources SET rating=$rating WHERE id=$id";
$conn->query($sql);

header("Location: view_resources.php");
?>