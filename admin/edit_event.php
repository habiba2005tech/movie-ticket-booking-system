<?php
session_start();
include('../includes/db_config.php');

$message = "";

// 1. Fetch existing data
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM events WHERE id = $id");
    $event = mysqli_fetch_assoc($result);
}

// 2. Handle Update
if (isset($_POST['update_event'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']); // New
    $price = $_POST['price'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];

    if (!empty($_FILES["poster"]["name"])) {
        $image_name = time() . "_" . basename($_FILES["poster"]["name"]);
        move_uploaded_file($_FILES["poster"]["tmp_name"], "../assets/images/" . $image_name);
        
        $sql = "UPDATE events SET title='$title', description='$desc', category='$category', 
                price='$price', poster_image='$image_name', event_date='$date', event_time='$time' WHERE id=$id";
    } else {
        $sql = "UPDATE events SET title='$title', description='$desc', category='$category', 
                price='$price', event_date='$date', event_time='$time' WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: manage_events.php?msg=updated");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow border-0">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">Edit Event: <?php echo $event['title']; ?></h4>
                </div>
                <div class="card-body p-4">
                    <?php echo $message; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Movie Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo $event['title']; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo $event['description']; ?></textarea>
                        </div>
                        <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category" class="form-select" required>
                                    <?php 
                                    $options = ["Action", "Comedy", "Horror", "Drama", "Concert"];
                                    foreach($options as $opt) {
                                        $selected = ($event['category'] == $opt) ? "selected" : "";
                                        echo "<option value='$opt' $selected>$opt</option>";
                                    }
                                    ?>
                                </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ticket Price ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $event['price']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Poster (Leave blank to keep current)</label>
                                <input type="file" name="poster" class="form-control">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Event Date</label>
                                <input type="date" name="event_date" class="form-control" value="<?php echo $event['event_date']; ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Show Time</label>
                                <input type="time" name="event_time" class="form-control" value="<?php echo $event['event_time']; ?>" required>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="update_event" class="btn btn-info text-white">Update Event</button>
                            <a href="manage_events.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>