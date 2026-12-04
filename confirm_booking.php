<?php
session_start();
include('includes/db_config.php');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['book_now'])) {

    $user_id = (int)$_SESSION['user_id'];
    $event_id = (int)$_POST['event_id'];

    // Get selected seats
    $seat_ids = isset($_POST['seat_ids']) ? $_POST['seat_ids'] : [];

    // Make sure at least one seat is selected
    if (empty($seat_ids)) {
        echo "<script>
                alert('Please select at least one seat.');
                window.history.back();
              </script>";
        exit();
    }

    // Convert all seat IDs to integers
    $seat_ids = array_map('intval', $seat_ids);

    // Remove duplicate seat IDs
    $seat_ids = array_unique($seat_ids);


    // Start transaction
    mysqli_begin_transaction($conn);

    try {

        foreach ($seat_ids as $seat_id) {

            // Check if seat exists, belongs to this event,
            // and is still available
            $check_seat = mysqli_query(
                $conn,
                "SELECT id FROM seats
                 WHERE id = $seat_id
                 AND event_id = $event_id
                 AND is_booked = 0
                 FOR UPDATE"
            );

            if (mysqli_num_rows($check_seat) == 0) {

                throw new Exception(
                    "One of the selected seats is no longer available."
                );
            }


            // Mark seat as booked
            $update_seat = mysqli_query(
                $conn,
                "UPDATE seats
                 SET is_booked = 1
                 WHERE id = $seat_id
                 AND event_id = $event_id
                 AND is_booked = 0"
            );

            if (!$update_seat) {
                throw new Exception(
                    "Could not update seat."
                );
            }


            // Create booking record
            $insert_booking = mysqli_query(
                $conn,
                "INSERT INTO bookings
                (user_id, event_id, seat_id)
                VALUES
                ($user_id, $event_id, $seat_id)"
            );

            if (!$insert_booking) {
                throw new Exception(
                    "Could not create booking."
                );
            }
        }


        // Everything successful
        mysqli_commit($conn);

        echo "<script>
                alert('Booking Successful! You booked " . count($seat_ids) . " seat(s).');
                window.location.href='my_bookings.php';
              </script>";

    } catch (Exception $e) {

        // Something failed → undo everything
        mysqli_rollback($conn);

        echo "<script>
                alert('" . addslashes($e->getMessage()) . "');
                window.history.back();
              </script>";
    }
}
?>