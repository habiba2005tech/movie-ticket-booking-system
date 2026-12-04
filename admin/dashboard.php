<?php
session_start();
include('../includes/db_config.php');

// Fetch simple counts for the dashboard
$user_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM users"));
$event_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM events"));
$seat_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM seats"));
$booking_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM bookings"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .sidebar { height: 100vh; background: #212529; color: white; padding-top: 20px; }
        .sidebar a { color: white; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover { background: #343a40; }
        .card-box { border-radius: 10px; color: white; padding: 20px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 sidebar">
            <h4 class="text-center">Admin Panel</h4>
            <hr>
            <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="manage_events.php"><i class="bi bi-film"></i> Manage Events</a>
            <a href="manage_users.php"><i class="bi bi-people"></i> Users</a>
            <a href="manage_seats.php"><i class="bi bi-grid-3x3-gap"></i> Seat Management</a>
            <a href="view_bookings.php"><i class="bi bi-ticket-perforated"></i> Bookings</a>
            <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-left"></i> Logout</a>
        </nav>

        <main class="col-md-10 py-4">
            <h2>Welcome, Admin</h2>
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card-box bg-primary">
                        <h3><?php echo $user_count; ?></h3>
                        <p>Total Users</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box bg-success">
                        <h3><?php echo $event_count; ?></h3>
                        <p>Active Events</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card-box bg-info">
                        <h3><?php echo $seat_count; ?></h3>
                        <p>Active Seats</p>
                    </div>
                </div>
                <div class="col-md-3">
                        <a href="view_bookings.php" style="text-decoration: none;">
                            <div class="card-box bg-warning text-dark">
                                <h3><?php echo $booking_count; ?></h3>
                                <p>Total Bookings</p>
                            </div>
                        </a>
                    </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>