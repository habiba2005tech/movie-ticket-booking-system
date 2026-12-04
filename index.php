<?php
session_start();
include('includes/db_config.php');

// Check login status
$isLoggedIn = isset($_SESSION['user_id']);

// Check admin login status
$isAdmin = isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin';

// Filter Logic
$cat_filter = isset($_GET['cat']) 
    ? mysqli_real_escape_string($conn, $_GET['cat']) 
    : '';

$search_term = isset($_GET['search']) 
    ? mysqli_real_escape_string($conn, $_GET['search']) 
    : '';

$query = "SELECT * FROM events WHERE 1=1";

if ($cat_filter) {
    $query .= " AND category = '$cat_filter'";
}

if ($search_term) {
    $query .= " AND title LIKE '%$search_term%'";
}

$query .= " ORDER BY event_date ASC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>BITFIX | Discover Events</title>

    <!-- Bootstrap -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >

    <!-- Google Font -->
    <link 
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" 
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link 
        rel="stylesheet" 
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->

<nav class="navbar navbar-expand-lg sticky-top">

    <div class="container">

        <!-- Logo -->
        <a 
            class="text-main navbar-brand fw-bold fs-3" 
            href="index.php"
        >
            BITFIX<span style="color:var(--neon-lime)">.</span>
        </a>


        <!-- Mobile Toggle Button -->
        <button 
            class="navbar-toggler" 
            type="button" 
            data-bs-toggle="collapse" 
            data-bs-target="#navbarNav"
        >
            <span class="navbar-toggler-icon"></span>
        </button>


        <!-- Navbar Content -->
        <div 
            class="collapse navbar-collapse" 
            id="navbarNav"
        >

            <!-- Main Navigation -->
            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a 
                        class="nav-link" 
                        href="top_events.php"
                    >
                        Top Events
                    </a>
                </li>

                <li class="nav-item">
                    <a 
                        class="nav-link" 
                        href="#"
                    >
                        Cities
                    </a>
                </li>

                <li class="nav-item">
                    <a 
                        class="nav-link" 
                        href="#"
                    >
                        Upcoming
                    </a>
                </li>

                <li class="nav-item">
                    <a 
                        class="nav-link text-warning" 
                        href="#"
                    >
                        Giveaways
                    </a>
                </li>

            </ul>


            <!-- Right Side -->
            <div class="d-flex align-items-center">

                <!-- Search -->
                <i 
                    class="bi bi-search me-4 fs-5 cursor-pointer"
                ></i>

                <!-- Favorite -->
                <i 
                    class="bi bi-heart me-4 fs-5"
                ></i>


                <!-- ================= ADMIN ================= -->

                <?php if ($isAdmin): ?>

                    <!-- Admin Dashboard -->
                    <a 
                        href="admin/dashboard.php"
                        class="btn btn-warning btn-sm rounded-pill me-2"
                    >
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>

                    <!-- Logout -->
                    <a 
                        href="logout.php"
                        class="btn btn-outline-light btn-sm rounded-pill"
                    >
                        Logout
                    </a>


                <!-- ================= NORMAL USER ================= -->

                <?php elseif ($isLoggedIn): ?>

                    <!-- Logout -->
                    <a 
                        href="logout.php"
                        class="btn btn-outline-light btn-sm rounded-pill"
                    >
                        Logout
                    </a>


                <!-- ================= GUEST ================= -->

                <?php else: ?>

                    <!-- Sign In -->
                    <a 
                        href="login.php"
                        class="btn btn-neon btn-sm"
                    >
                        Sign In
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</nav>


<!-- Bootstrap JS -->
<script 
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js">
</script>

</body>
</html>



<section id="heroSlider" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        
        <div class="carousel-item active hero-banner" style="background-image: linear-gradient(to right, rgba(0,0,0,0.9) 20%, transparent), url('https://images.unsplash.com/photo-1470225620780-dba8ba36b745?auto=format&fit=crop&w=1600&q=80');">
            <div class="container d-flex align-items-center" style="height: 80vh;">
                <div class="col-lg-7">
                    <span class="badge bg-danger mb-3 px-3 py-2 rounded-pill">LIVE NOW</span>
                    <h1 class="hero-title text-uppercase">Electric <br><span style="color:var(--neon-blue)">Sky</span> Festival</h1>
                    <p class="lead mb-4 text-white">Join the world's most immersive neon festival. 3 Days of pure energy and live performances.</p>
                    <div class="d-flex gap-3">
                        <button  class="btn btn-neon px-5 py-3 fs-5"><a class="nav-link" href="top_events.php">GET TICKETS</button>
                        <button class="btn btn-outline-light rounded-pill px-4"><i class="bi bi-heart me-2"></i>SAVE</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-item hero-banner" style="background-image: linear-gradient(to right, rgba(0,0,0,0.9) 20%, transparent), url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80');">
            <div class="container d-flex align-items-center" style="height: 80vh;">
                <div class="col-lg-7">
                    <span class="badge bg-primary mb-3 px-3 py-2 rounded-pill">TRENDING</span>
                    <h1 class="hero-title text-uppercase">Midnight <br><span style="color:var(--neon-purple)">Jazz</span> Nights</h1>
                    <p class="lead mb-4 text-white">Experience the smooth soul of the city with world-class jazz artists under the stars.</p>
                    <div class="d-flex gap-3">
                        <button class="btn btn-neon px-5 py-3 fs-5">BOOK NOW</button>
                        <button class="btn btn-outline-light rounded-pill px-4"><i class="bi bi-heart me-2"></i>SAVE</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="carousel-item hero-banner" style="background-image: linear-gradient(to right, rgba(0,0,0,0.9) 20%, transparent), url('https://images.unsplash.com/photo-1501281668745-f7f57925c3b4?auto=format&fit=crop&w=1600&q=80');">
            <div class="container d-flex align-items-center" style="height: 80vh;">
                <div class="col-lg-7">
                    <span class="badge bg-success mb-3 px-3 py-2 rounded-pill">UPCOMING</span>
                    <h1 class="hero-title text-uppercase">Tech <br><span style="color:var(--neon-lime)">Vision</span> 2025</h1>
                    <p class="lead mb-4 text-white">The biggest tech conference of the year is coming. Secure your early bird seats today.</p>
                    <div class="d-flex gap-3">
                        <button class="btn btn-neon px-5 py-3 fs-5">SECURE SEAT</button>
                        <button class="btn btn-outline-light rounded-pill px-4"><i class="bi bi-heart me-2"></i>SAVE</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
</section>

<div class="container mt-5">
    <div class="category-scroll">
        <?php 
        $cats = ['Music', 'Concerts', 'Theatre', 'Sports', 'Tech', 'Workshops', 'Festivals'];
        foreach($cats as $c): ?>
            <a href="index.php?cat=<?php echo $c; ?>" class="category-item"><?php echo $c; ?></a>
        <?php endforeach; ?>
    </div>
</div>

<div class="container mt-5">
    <h3 class="fw-bold mb-4">Trending Near You</h3>
    <div class="row">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card event-card shadow-lg">
                    <!-- <img src="assets/images/<?php echo $row['poster_image']; ?>" class="event-img card-img-top"> -->
                    <a href="event_details.php?id=<?php echo $row['id']; ?>" class="text-decoration-none">
                            <div class="event-img-container">
                                <img src="assets/images/<?php echo $row['poster_image']; ?>" class="event-img card-img-top">
                            </div>
                        </a>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small"><?php echo strtoupper($row['category']); ?></span>
                            <?php if($row['price'] == 0): ?>
                                <span class="badge badge-giveaway">FREE ACCESS</span>
                            <?php endif; ?>
                        </div>
                        <h4 class="text-main fw-bold mb-1"><?php echo $row['title']; ?></h4>
                        <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i> Grand Arena, CA</p>
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <span class="price-tag">$<?php echo $row['price']; ?></span>
                            <a href="book_event.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-light rounded-pill px-4">Book Event</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<footer class="footer-section mt-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6">
                <a class="navbar-brand fw-bold fs-3 mb-3 d-block" href="index.php">BITFIX<span style="color:var(--neon-lime)">.</span></a>
                <p class="text-muted pe-lg-5">The ultimate destination for discovering and booking the most exclusive events, concerts, and nightlife experiences near you.</p>
                <div class="social-links d-flex gap-3 mt-4">
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-spotify"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4 text-white">Explore</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="index.php">Browse Events</a></li>
                    <li><a href="#">Top Trending</a></li>
                    <li><a href="#">Cities</a></li>
                    <li><a href="#">Giveaways</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6">
                <h5 class="fw-bold mb-4 text-white">Support</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="#">Help Center</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Refund Policy</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h5 class="fw-bold mb-4 text-white">Get Event Alerts</h5>
                <p class="text-muted small">Stay in the loop. Receive weekly updates on the hottest events.</p>
                <form class="newsletter-form mt-3">
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Email address">
                        <button class="btn btn-neon px-3" type="button">Subscribe</button>
                    </div>
                </form>
            </div>
        </div>

        <hr class="my-5 border-secondary opacity-25">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-0 text-muted small">&copy; 2025 BITFIX Entertainment. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                <img src="https://img.icons8.com/color/48/visa.png" width="30" alt="Visa">
                <img src="https://img.icons8.com/color/48/mastercard.png" width="30" alt="Mastercard" class="ms-2">
                <img src="https://img.icons8.com/color/48/paypal.png" width="30" alt="Paypal" class="ms-2">
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>