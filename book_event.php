<?php
session_start();
include('includes/db_config.php');

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Get Event Details
if (isset($_GET['id'])) {
    $event_id = (int)$_GET['id'];

    $event_query = mysqli_query($conn, "SELECT * FROM events WHERE id = $event_id");

    if (mysqli_num_rows($event_query) == 0) {
        header("Location: index.php");
        exit();
    }

    $event = mysqli_fetch_assoc($event_query);

    // Fetch seats for this event
    $seats_query = mysqli_query(
        $conn,
        "SELECT * FROM seats WHERE event_id = $event_id ORDER BY id ASC"
    );

} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>
        Book - <?php echo htmlspecialchars($event['title']); ?>
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .screen {
            height: 10px;
            width: 100%;
            background: #ccc;
            margin-bottom: 50px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            text-align: center;
            color: #777;
            font-size: 12px;
        }

        .seat-btn {
            width: 55px;
            margin: 5px;
            font-size: 12px;
        }

        .seat-btn:hover {
            transform: scale(1.05);
        }

        .selected-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="row">

        <!-- EVENT INFORMATION -->
        <div class="col-md-4">

            <div class="card shadow border-0">

                <img
                    src="assets/images/<?php echo htmlspecialchars($event['poster_image']); ?>"
                    class="card-img-top"
                >

                <div class="card-body">

                    <h3>
                        <?php echo htmlspecialchars($event['title']); ?>
                    </h3>

                    <p class="text-muted">
                        <?php echo htmlspecialchars($event['description']); ?>
                    </p>

                    <hr>

                    <h5>
                        Price:
                        $<?php echo number_format($event['price'], 2); ?>
                        / seat
                    </h5>

                </div>

            </div>

        </div>


        <!-- SEAT SELECTION -->
        <div class="col-md-8">

            <div class="card shadow border-0 p-4">

                <h4 class="text-center mb-4">
                    Select Your Seats
                </h4>

                <div class="screen">
                    SCREEN THIS WAY
                </div>


                <form action="confirm_booking.php" method="POST" id="bookingForm">

                    <input
                        type="hidden"
                        name="event_id"
                        value="<?php echo $event_id; ?>"
                    >


                    <!-- SEATS -->

                    <div class="d-flex flex-wrap justify-content-center">

                        <?php while($seat = mysqli_fetch_assoc($seats_query)): ?>

                            <?php if($seat['is_booked']): ?>

                                <!-- BOOKED SEAT -->

                                <button
                                    type="button"
                                    class="btn btn-danger seat-btn"
                                    disabled
                                >
                                    <?php echo htmlspecialchars($seat['seat_number']); ?>
                                </button>

                            <?php else: ?>

                                <!-- AVAILABLE SEAT -->

                                <input
                                    type="checkbox"
                                    class="btn-check seat-checkbox"
                                    name="seat_ids[]"
                                    id="seat_<?php echo $seat['id']; ?>"
                                    value="<?php echo $seat['id']; ?>"
                                    autocomplete="off"
                                >

                                <label
                                    class="btn btn-outline-success seat-btn"
                                    for="seat_<?php echo $seat['id']; ?>"
                                >
                                    <?php echo htmlspecialchars($seat['seat_number']); ?>
                                </label>

                            <?php endif; ?>

                        <?php endwhile; ?>

                    </div>


                    <!-- SELECTED SEAT INFORMATION -->

                    <div class="selected-info mt-4 text-center">

                        <h5>
                            Selected Seats:
                            <span id="seatCount">0</span>
                        </h5>

                        <h5>
                            Total Price:
                            $<span id="totalPrice">0.00</span>
                        </h5>

                    </div>


                    <!-- CONFIRM BUTTON -->

                    <div class="mt-4 text-center">

                        <button
                            type="submit"
                            name="book_now"
                            class="btn btn-primary btn-lg px-5"
                            id="confirmButton"
                            disabled
                        >
                            Confirm Booking
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<script>

    const seatCheckboxes =
        document.querySelectorAll('.seat-checkbox');

    const seatCount =
        document.getElementById('seatCount');

    const totalPrice =
        document.getElementById('totalPrice');

    const confirmButton =
        document.getElementById('confirmButton');

    const price =
        <?php echo (float)$event['price']; ?>;


    function updateBookingInfo() {

        const selectedSeats =
            document.querySelectorAll(
                '.seat-checkbox:checked'
            );

        const count =
            selectedSeats.length;

        const total =
            count * price;


        // Update seat count

        seatCount.textContent = count;


        // Update total price

        totalPrice.textContent =
            total.toFixed(2);


        // Enable / disable button

        if (count > 0) {

            confirmButton.disabled = false;

        } else {

            confirmButton.disabled = true;

        }

    }


    // Listen for seat selection

    seatCheckboxes.forEach(function(seat) {

        seat.addEventListener(
            'change',
            updateBookingInfo
        );

    });

</script>

</body>
</html>