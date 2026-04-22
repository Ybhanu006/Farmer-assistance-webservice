<?php
session_start();
if (!isset($_SESSION['user_name'])) {
    header("Location: login.html");
    exit();
}
include 'db.php';
$email = $_SESSION['user_email']; // Assuming you stored this in auth.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | AgriSmart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .profile-header { background: #2e7d32; color: white; padding: 60px 0; }
        .user-avatar { width: 100px; height: 100px; background: white; color: #2e7d32; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin-bottom: 15px; }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.html">AgriSmart</a>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
        </div>
    </nav>

    <div class="profile-header text-center">
        <div class="container">
            <div class="user-avatar mx-auto shadow"><i class="fas fa-user"></i></div>
            <h2 class="fw-bold"><?php echo $_SESSION['user_name']; ?></h2>
            <p class="mb-0">Member since <?php echo date('Y'); ?></p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3 mb-4">
                    <h5 class="fw-bold mb-3">Account Settings</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="fas fa-key me-2"></i> Change Password</li>
                        <li class="list-group-item"><i class="fas fa-bell me-2"></i> Notification Settings</li>
                        <li class="list-group-item text-danger"><i class="fas fa-trash me-2"></i> Delete Account</li>
                    </ul>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-4">My Farm Activity</h5>
                    <p class="text-muted text-center py-5">You haven't added any crop logs yet. Your experts will reply to your queries via email.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>