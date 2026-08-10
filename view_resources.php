<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// 1. Database Connection
$conn = mysqli_connect("localhost", "root", "", "study_resource_db");
// ... rest of your code
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Search Logic
$search_filter = "";
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $search_filter = " WHERE title LIKE '%$search%' OR subject LIKE '%$search%'";
}

$query = "SELECT * FROM resources" . $search_filter;
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Study Resources Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding: 50px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h2 { color: #333; }
    </style>
</head>
<body>
<?php include ('navbar.php');?>
<div class="container">
    <h2 class="mb-4">Study Resources Management</h2>
    
    <div class="d-flex justify-content-between mb-3">
        <a href="add_resource.php" class="btn btn-primary">+ Upload New Resource</a>
        <form method="GET" class="d-flex w-50">
            <input type="text" name="search" class="form-control me-2" placeholder="Search resources..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
            <button type="submit" class="btn btn-outline-primary">Search</button>
        </form>
    </div>
    <?php 
if (isset($_GET['search']) && !empty($_GET['search'])) {
    if (mysqli_num_rows($result) == 0) {
        $searchTerm = htmlspecialchars($_GET['search']);
        $googleLink = "https://www.google.com/search?q=" . urlencode($searchTerm) . "+notes+pdf";
        
        echo "<div class='alert mt-4 p-4 text-center' style='border-radius: 15px; background: #e3f2fd; border: 1px solid #00e5ff;'>";
        echo "<h5 style='color: #ff4081;'><i class='fas fa-robot'></i> AI Suggestion</h5>";
        echo "<p>No local results for <b>'$searchTerm'</b>. Use AI to find it online?</p>";
        echo "<a href='$googleLink' target='_blank' class='btn text-white' style='background: #00e5ff; border-radius: 10px;'>Search Online for $searchTerm</a>";
        echo "</div>";
    }
}
?>

    <table class="table table-hover table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Subject</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
        if ($result && mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $sub = isset($row['subject']) ? $row['subject'] : (isset($row['SUBJECT']) ? $row['SUBJECT'] : 'N/A');
                
                echo "<tr>
                    <td>" . $row['id'] . "</td>
                    <td>" . $row['title'] . "</td>
                    <td>" . $sub . "</td>
                    <td>
                        <a href='uploads/" . $row['file_name'] . "' target='_blank' class='btn btn-info btn-sm text-white'>View</a>
                        <a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        <hr>
                        <form action='submit_review.php' method='POST' style='display:inline;'>
                            <input type='hidden' name='resource_id' value='" . $row['id'] . "'>
                            <select name='rating' required style='font-size:12px; border-radius:4px;'>
                                <option value='5'>5⭐</option>
                                <option value='4'>4⭐</option>
                                <option value='3'>3⭐</option>
                                <option value='2'>2⭐</option>
                                <option value='1'>1⭐</option>
                            </select>
                            <input type='text' name='comment' placeholder='Review' style='width:70px; font-size:12px;' required>
                            <button type='submit' style='background:#ff00ff; color:white; border:none; padding:2px 5px; font-size:10px; cursor:pointer; border-radius:3px;'>Submit</button>
                        </form>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='4' class='text-muted'>No resources found.</td></tr>";
        }
        ?>
    </tbody>
</table>
</div>
</body>
</html>