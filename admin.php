<?php
include 'db.php';

// Fetch all registered farmers
$userQuery = "SELECT * FROM users ORDER BY reg_date DESC";
$users = mysqli_query($conn, $userQuery);

// Fetch all expert queries
$msgQuery = "SELECT * FROM messages ORDER BY sent_at DESC";
$messages = mysqli_query($conn, $msgQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | AgriSmart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .sidebar { background: #1b5e20; min-height: 100vh; color: white; padding-top: 20px; }
        .nav-link { color: rgba(255,255,255,0.8); margin: 10px 0; }
        .nav-link:hover { color: white; background: rgba(255,255,255,0.1); border-radius: 5px; }
        .stat-card { border-radius: 15px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar shadow">
            <div class="position-sticky text-center">
                <h4 class="fw-bold"><i class="fas fa-user-shield me-2"></i>Admin</h4>
                <hr>
                <ul class="nav flex-column text-start px-3">
                    <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-home me-2"></i> Overview</a></li>
                    <li class="nav-item"><a class="nav-link" href="#users"><i class="fas fa-users me-2"></i> Farmers</a></li>
                    <li class="nav-item"><a class="nav-link" href="#queries"><i class="fas fa-envelope me-2"></i> Queries</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.html"><i class="fas fa-sign-out-alt me-2"></i> Exit</a></li>
                </ul>
            </div>
        </nav>

        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
            <h2 class="mb-4">System Overview</h2>

            <div id="users" class="card stat-card mb-4">
                <div class="card-header bg-white fw-bold text-success">Registered Farmers</div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Joined Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($users)): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo $row['fullname']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo date('d M Y', strtotime($row['reg_date'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="queries" class="card stat-card">
                <div class="card-header bg-white fw-bold text-primary">Expert Queries</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Farmer</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($msg = mysqli_fetch_assoc($messages)): ?>
                                <tr>
                                    <td><strong><?php echo $msg['farmer_name']; ?></strong><br><small><?php echo $msg['email']; ?></small></td>
                                    <td><span class="badge bg-info text-dark"><?php echo $msg['subject']; ?></span></td>
                                    <td><?php echo $msg['message']; ?></td>
                                    <td><?php echo date('h:i A', strtotime($msg['sent_at'])); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>