<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
...
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Study Resource System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #fce4ec 0%, #e3f2fd 100%); /* Pink to Blue gradient */
            height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }
        .dashboard-card {
            background: white;
            border: none;
            border-radius: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .dashboard-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        .icon-box {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 30px;
        }
        .bg-pink { background-color: #ff4081; color: white; }
        .bg-blue { background-color: #00e5ff; color: white; }
        .welcome-text {
            color: #444;
            font-weight: 700;
            margin-bottom: 40px;
        }
    </style>
    <link rel="manifest" href="manifest.json">
</head>
<body>

<div class="container text-center">
    <h1 class="welcome-text">Study Resource Management System</h1>
    <p class="text-muted mb-5">Manage your materials efficiently</p>

    <div class="row justify-content-center g-4">
        <div class="col-md-4">
            <a href="add_resource.php" class="card dashboard-card p-4 h-100">
                <div class="d-flex flex-column align-items-center">
                    <div class="icon-box bg-pink">
                        <i class="fas fa-upload"></i>
                    </div>
                    <h4>Upload Resource</h4>
                    <p class="text-muted">Add new PDFs, Images or Documents</p>
                </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="view_resources.php" class="card dashboard-card p-4 h-100">
                <div class="d-flex flex-column align-items-center">
                    <div class="icon-box bg-blue">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <h4>View Resources</h4>
                    <p class="text-muted">Search, view and manage uploads</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="view_resources.php" class="card dashboard-card p-4 h-100">
                <div class="d-flex flex-column align-items-center">
                    <div class="icon-box bg-pink">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Ratings & Reviews</h4>
                    <p class="text-muted">Rate and check feedback on study materials</p>
                </div>
            </a>
        </div>
    </div>
    
    <div class="mt-5 text-muted">
        <small>&copy; 2026 Study Resource Portal</small>
    </div>
</div>

</body>
</html>