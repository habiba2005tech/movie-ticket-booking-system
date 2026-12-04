<?php
session_start();
include('includes/db_config.php');

// Logic: Fetch top 10 events based on the number of bookings they have received
$query = "SELECT e.*, COUNT(b.id) as booking_count 
          FROM events e 
          LEFT JOIN bookings b ON e.id = b.event_id 
          GROUP BY e.id 
          ORDER BY booking_count DESC 
          LIMIT 10";

$result = mysqli_query($conn, $query);
$rank = 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Top Events | BITFIX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --bg-deep: #0B0B0E;
            --bg-card: #16161A;
            --neon-lime: #A3FF12;
            --neon-blue: #5B7CFF;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: var(--bg-deep); 
            color: white; 
        }

        /* Rank Number Styling */
        .rank-number {
            font-size: 5rem;
            font-weight: 900;
            line-height: 1;
            color: transparent;
            -webkit-text-stroke: 2px rgba(255,255,255,0.2);
            position: absolute;
            top: -20px;
            left: -10px;
            z-index: 1;
        }

        .top-event-card {
            background: var(--bg-card);
            border: 1px solid #222;
            border-radius: 24px;
            transition: 0.4s;
            position: relative;
            overflow: visible; /* To allow rank to peak out */
            margin-top: 30px;
        }

        .top-event-card:hover {
            border-color: var(--neon-lime);
            transform: translateY(-5px);
        }

        .top-event-card:hover .rank-number {
            -webkit-text-stroke: 2px var(--neon-lime);
        }

        .event-img-container {
            border-radius: 20px;
            overflow: hidden;
            height: 200px;
        }

        .img-fluid {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .badge-hot {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            font-size: 0.7rem;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class=" text-main navbar-brand fw-bold fs-3" href="index.php">BITFIX<span style="color:var(--neon-lime)">.</span></a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="top_events.php">Top Events</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Cities</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Upcoming</a></li>
                <li class="nav-item"><a class="nav-link text-warning" href="#">Giveaways</a></li>
            </ul>
            <div class="d-flex align-items-center">
                <i class="bi bi-search me-4 fs-5 cursor-pointer"></i>
                <i class="bi bi-heart me-4 fs-5"></i>
                <!-- <?php if($isLoggedIn): ?>
                    <a href="logout.php" class="btn btn-outline-light btn-sm rounded-pill">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-neon btn-sm">Sign In</a>
                <?php endif; ?> -->
            </div>
        </div>
    </div>
</nav>

<div class="container mt-5 pt-5">
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold">TOP <span style="color:var(--neon-lime)">10</span> EVENTS</h1>
        <p class="text-muted">The most booked and trending experiences this week.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="top-event-card p-3 mb-5 shadow-lg">
                    <span class="rank-number"><?php echo $rank++; ?></span>
                    
                    <div class="row align-items-center g-4">
                        <div class="col-md-4">
                            <div class="event-img-container">
                                <img src="assets/images/<?php echo $row['poster_image']; ?>" class="img-fluid" alt="Event">
                            </div>
                        </div>
                        <div class="col-md-5">
                            <span class="badge badge-hot mb-2 px-3 py-2 rounded-pill">
                                <i class="bi bi-fire me-1"></i> SELLING FAST
                            </span>
                            <h2 class="fw-bold mb-1 h3 text-white"><?php echo $row['title']; ?></h2>
                            <p class="text-muted small mb-3">
                                <i class="bi bi-calendar3 me-2"></i> <?php echo date('M d, Y', strtotime($row['event_date'])); ?> 
                                <span class="mx-2">|</span>
                                <i class="bi bi-geo-alt me-1"></i> Grand Arena
                            </p>
                            <p class="text-secondary small"><?php echo substr($row['description'], 0, 100); ?>...</p>
                        </div>
                        <div class="col-md-3 text-md-end border-start border-secondary d-none d-md-block">
                            <h4 class="fw-bold mb-1 text-white">$<?php echo $row['price']; ?></h4>
                            <p class="text-muted small mb-3"><?php echo $row['booking_count']; ?> people booked</p>
                            <a href="book_event.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-light rounded-pill px-4">Get Ticket</a>
                        </div>
                        
                        <div class="col-12 d-md-none text-center">
                             <a href="book_event.php?id=<?php echo $row['id']; ?>" class="btn btn-neon w-100 py-3 mt-2">Get Tickets</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

</body>
</html>