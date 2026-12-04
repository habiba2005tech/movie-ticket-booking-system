<?php
session_start();
include('../includes/db_config.php'); 

$message = "";

if (isset($_POST['add_event'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']); // New Line
    $price = $_POST['price'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];

    $target_dir = "../assets/images/";
    $image_name = time() . "_" . basename($_FILES["poster"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["poster"]["tmp_name"], $target_file)) {
        
        // Updated Query to include 'category'
        $sql = "INSERT INTO events (title, description, category, poster_image, price, event_date, event_time) 
                VALUES ('$title', '$desc', '$category', '$image_name', '$price', '$date', '$time')";
        
        if (mysqli_query($conn, $sql)) {
            $new_event_id = mysqli_insert_id($conn);
            $rows = ['A', 'B', 'C', 'D'];
            foreach ($rows as $row_letter) {
                for ($i = 1; $i <= 10; $i++) {
                    $seat_num = $row_letter . $i;
                    mysqli_query($conn, "INSERT INTO seats (event_id, seat_number, is_booked) VALUES ($new_event_id, '$seat_num', 0)");
                }
            }
            $message = "<div class='alert alert-success'>Event and Seats Created!</div>";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Add Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white">
                    <h4 class="mb-0">Add New Movie & Generate Seats</h4>
                </div>
                <div class="card-body p-4">
                    <?php echo $message; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Movie Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g. Avengers: Endgame" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select" required>
                                <option value="Action">Action</option>
                                <option value="Comedy">Comedy</option>
                                <option value="Horror">Horror</option>
                                <option value="Drama">Drama</option>
                                <option value="Concert">Concert</option>
                            </select>
                        </div>

                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Briefly describe the movie..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ticket Price ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Poster Image</label>
                                <input type="file" name="poster" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Event Date</label>
                                <input type="date" name="event_date" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Show Time</label>
                                <input type="time" name="event_time" class="form-control" required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="add_event" class="btn btn-primary">Create Event & Seats</button>
                            <a href="manage_events.php" class="btn btn-outline-secondary">View Event List</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>