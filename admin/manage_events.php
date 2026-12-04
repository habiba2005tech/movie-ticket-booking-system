<?php
session_start();
include('../includes/db_config.php');

// Handle Deletion
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM events WHERE id=$id");
    header("Location: manage_events.php");
}

$events = mysqli_query($conn, "SELECT * FROM events");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-content-center mb-4">
        <h2>Manage Events</h2>
        <a href="admin_add_event.php" class="btn btn-primary">Add New Event</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Poster</th>
                <th>Title</th>
                <th>Price</th>
                <th>Date/Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($events)): ?>
            <tr>
                <td><img src="../assets/images/<?php echo $row['poster_image']; ?>" width="50"></td>
                <td><?php echo $row['title']; ?></td>
                <td>$<?php echo $row['price']; ?></td>
                <td><?php echo $row['event_date']; ?></td>
                <td>
                    <a href="edit_event.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info text-white">Edit</a>
                    <a href="manage_events.php?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this event?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>