<?php
session_start();
include('includes/db_config.php');

// Check login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$query = "SELECT 
            b.id AS booking_id,
            b.event_id,
            e.title,
            e.event_date,
            e.event_time,
            e.price,
            s.seat_number
          FROM bookings b
          JOIN events e ON b.event_id = e.id
          JOIN seats s ON b.seat_id = s.id
          WHERE b.user_id = $user_id
          ORDER BY b.id DESC";

$result = mysqli_query($conn, $query);


// Group bookings by event
$bookings = [];

while ($row = mysqli_fetch_assoc($result)) {

    $event_id = $row['event_id'];

    if (!isset($bookings[$event_id])) {

        $bookings[$event_id] = [
            'title' => $row['title'],
            'event_date' => $row['event_date'],
            'event_time' => $row['event_time'],
            'price' => $row['price'],
            'seats' => [],
            'booking_ids' => []
        ];
    }

    $bookings[$event_id]['seats'][] = $row['seat_number'];

    $bookings[$event_id]['booking_ids'][] = $row['booking_id'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>My Bookings</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>


<body class="bg-light">


<div class="container mt-5 mb-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            Your Tickets
        </h2>

        <a href="index.php" class="btn btn-primary">
            Book More
        </a>

    </div>


    <?php if (empty($bookings)): ?>

        <div class="card shadow-sm border-0">

            <div class="card-body text-center py-5">

                <h4>No bookings yet</h4>

                <p class="text-muted">
                    You haven't booked any tickets yet.
                </p>

                <a href="index.php" class="btn btn-primary">
                    Browse Events
                </a>

            </div>

        </div>


    <?php else: ?>


        <div class="row">

            <?php foreach ($bookings as $booking): ?>

                <?php

                $ticket_count = count($booking['seats']);

                $total_price =
                    $ticket_count * $booking['price'];

                ?>

                <div class="col-md-6 mb-4">

                    <div class="card border-start border-primary border-5 shadow-sm h-100">

                        <div class="card-body">


                            <!-- EVENT TITLE -->

                            <h4 class="mb-2">

                                <?php
                                echo htmlspecialchars(
                                    $booking['title']
                                );
                                ?>

                            </h4>


                            <!-- DATE & TIME -->

                            <p class="text-muted mb-3">

                                <strong>Date:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $booking['event_date']
                                );
                                ?>

                                <br>

                                <strong>Time:</strong>

                                <?php
                                echo htmlspecialchars(
                                    $booking['event_time']
                                );
                                ?>

                            </p>


                            <hr>


                            <!-- SEATS -->

                            <div class="mb-3">

                                <strong>
                                    Selected Seats:
                                </strong>

                                <div class="mt-2">

                                    <?php foreach ($booking['seats'] as $seat): ?>

                                        <span class="badge bg-primary me-1 mb-1">

                                            <?php
                                            echo htmlspecialchars($seat);
                                            ?>

                                        </span>

                                    <?php endforeach; ?>

                                </div>

                            </div>


                            <!-- TICKET COUNT -->

                            <p class="mb-2">

                                <strong>
                                    Total Tickets:
                                </strong>

                                <?php echo $ticket_count; ?>

                            </p>


                            <!-- TOTAL PRICE -->

                            <p class="mb-3">

                                <strong>
                                    Total Price:
                                </strong>

                                $<?php
                                echo number_format(
                                    $total_price,
                                    2
                                );
                                ?>

                            </p>


                            <!-- BOOKING IDs -->

                            <small class="text-muted">

                                Booking ID:

                                <?php
                                echo implode(
                                    ', #',
                                    $booking['booking_ids']
                                );
                                ?>

                            </small>


                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


    <?php endif; ?>


</div>


</body>
</html>