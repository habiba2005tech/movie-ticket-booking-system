<?php
session_start();
include('../includes/db_config.php');

// Simple Security: Redirect if not admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all bookings with User and Event details
$query = "SELECT b.id as booking_id, u.full_name, u.email, e.title, s.seat_number, b.booking_date 
          FROM bookings b
          JOIN users u ON b.user_id = u.id
          JOIN events e ON b.event_id = e.id
          JOIN seats s ON b.seat_id = s.id
          ORDER BY b.booking_date DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - View Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="">
    <style>
        body { background-color: #0B0B0E; color: white; font-family: 'Inter', sans-serif; }
        .table { color: white; border-color: #333; }
        .table-dark { --bs-table-bg: #16161A; }
        .card { background: #16161A; border: 1px solid #333; border-radius: 15px; }
        .neon-text { color: #A3FF12; font-weight: 700; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Recent <span class="neon-text">Bookings</span></h2>
        <a href="dashboard.php" class="btn btn-outline-light btn-sm rounded-pill">Back to Dashboard</a>
    </div>

    <div class="card p-4 shadow-lg">
        <div class="table-responsive">
            <table class="table table-hover table-dark align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Event</th>
                        <th>Seat</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>#<?php echo $row['booking_id']; ?></td>
                            <td>
                                <div class="fw-bold"><?php echo $row['full_name']; ?></div>
                                <small class="text-white-50"><?php echo $row['email']; ?></small>
                            </td>
                            <td><?php echo $row['title']; ?></td>
                            <td><span class="badge bg-primary"><?php echo $row['seat_number']; ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4">No bookings found yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>