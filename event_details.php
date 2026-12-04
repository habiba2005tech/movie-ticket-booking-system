<?php
session_start();
include('includes/db_config.php');

if(!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = "SELECT * FROM events WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$event = mysqli_fetch_assoc($result);

if(!$event) {
    die("Event not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $event['title']; ?> | BITFIX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root { --bg-deep: #0B0B0E; --neon-lime: #A3FF12; }
        body { background-color: var(--bg-deep); color: white; font-family: 'Inter', sans-serif; }
        
        /* Cinematic Backdrop */
        .event-header {
            position: relative;
            height: 60vh;
            background: linear-gradient(to bottom, rgba(11,11,14,0.4), var(--bg-deep)), 
                        url('assets/images/<?php echo $event['poster_image']; ?>');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            padding-bottom: 50px;
        }

        .details-card {
            background: #16161A;
            border: 1px solid #222;
            border-radius: 24px;
            padding: 30px;
            margin-top: -100px;
            position: relative;
            z-index: 10;
        }

        .info-pill {
            background: rgba(255,255,255,0.05);
            border-radius: 50px;
            padding: 10px 20px;
            margin-bottom: 15px;
            display: inline-block;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class=" text-light navbar-brand fw-bold fs-3" href="index.php">BITFIX<span style="color:var(--neon-lime)">.</span></a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item "><a class="nav-link text-light" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link text-light" href="top_events.php">Top Events</a></li>
                <li class="nav-item"><a class="nav-link text-light" href="#">Cities</a></li>
                <li class="nav-item"><a class="nav-link text-light" href="#">Upcoming</a></li>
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

<section class="event-header">
    <div class="container">
        <span class="badge bg-danger px-3 py-2 rounded-pill mb-3"><?php echo strtoupper($event['category']); ?></span>
        <h1 class="display-1 fw-bold text-uppercase"><?php echo $event['title']; ?></h1>
    </div>
</section>

<div class="container mb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="details-card shadow-lg">
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="info-pill w-100">
                            <i class="bi bi-calendar-event text-info me-2"></i>
                            <?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-pill w-100">
                            <i class="bi bi-clock text-warning me-2"></i> 08:00 PM
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-pill w-100">
                            <i class="bi bi-geo-alt text-danger me-2"></i> Grand Arena
                        </div>
                    </div>
                </div>

                <h4 class="fw-bold mb-3">About the Event</h4>
                <p class="text-white-50 leading-relaxed" style="font-size: 1.1rem;">
                    <?php echo $event['description']; ?>
                </p>
                
                <hr class="border-secondary my-4">
                
                <h4 class="fw-bold mb-3">Location Details</h4>
                <div class="rounded-4 overflow-hidden" style="height: 200px; background: #222;">
                    <div class="d-flex align-items-center justify-content-center h-100 text-white-50">
                        <i class="bi bi-map me-2"></i> Interactive Map Loading...
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="details-card sticky-top shadow-lg" style="top: 100px;">
                <h5 class="text-muted mb-1">Price starting at</h5>
                <h2 class="fw-bold mb-4" style="color: var(--neon-lime)">$<?php echo $event['price']; ?></h2>
                
                <ul class="list-unstyled mb-4">
                    <li class="mb-2 small"><i class="bi bi-check2-circle text-success me-2"></i> Instant Confirmation</li>
                    <li class="mb-2 small"><i class="bi bi-check2-circle text-success me-2"></i> Choice of Seats</li>
                    <li class="mb-2 small"><i class="bi bi-check2-circle text-success me-2"></i> Mobile Ticket Entry</li>
                </ul>

                <a href="book_event.php?id=<?php echo $event['id']; ?>" class="btn btn-primary w-100 py-3 rounded-pill fw-bold mb-3" style="background: var(--neon-lime); color: black; border: none;">
                    BOOK TICKETS NOW
                </a>
                
                <button class="btn btn-outline-light w-100 py-3 rounded-pill fw-bold">
                    <i class="bi bi-share me-2"></i> SHARE EVENT
                </button>
            </div>
        </div>
    </div>
</div>

</body>
</html>