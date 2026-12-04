<?php
session_start();
include('../includes/db_config.php');

// Fetch all events so the admin can choose which seat map to view
$events = mysqli_query($conn, "SELECT * FROM events");

$selected_event = null;
$seats = null;

if (isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];
    $selected_event = mysqli_fetch_assoc(mysqli_query($conn, "SELECT title FROM events WHERE id = $event_id"));
    $seats = mysqli_query($conn, "SELECT * FROM seats WHERE event_id = $event_id");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Seats</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .seat { width: 40px; height: 40px; margin: 5px; border-radius: 5px; display: inline-block; text-align: center; line-height: 40px; font-size: 12px; color: white; }
        .available { background-color: #28a745; }
        .booked { background-color: #dc3545; }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Seat Management</h2>
    
    <div class="card p-4 mb-4 shadow-sm">
        <form method="GET" action="manage_seats.php" class="row g-3">
            <div class="col-md-8">
                <select name="event_id" class="form-select" required>
                    <option value="">Select an Event to view Seats...</option>
                    <?php while($row = mysqli_fetch_assoc($events)): ?>
                        <option value="<?php echo $row['id']; ?>" <?php echo (isset($event_id) && $event_id == $row['id']) ? 'selected' : ''; ?>>
                            <?php echo $row['title']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">View Seat Map</button>
            </div>
        </form>
    </div>

    <?php if ($seats): ?>
        <div class="card p-4 shadow-sm text-center">
            <h4>Seat Map for: <?php echo $selected_event['title']; ?></h4>
            <div class="mb-3 mt-3">
                <span class="badge bg-success">Available</span>
                <span class="badge bg-danger">Booked</span>
            </div>
            <hr>
            <div class="seat-container">
                <?php while($seat = mysqli_fetch_assoc($seats)): ?>
                    <div class="seat <?php echo $seat['is_booked'] ? 'booked' : 'available'; ?>" title="Seat <?php echo $seat['seat_number']; ?>">
                        <?php echo $seat['seat_number']; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <div class="mt-3">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>
</body>
</html>