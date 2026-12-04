<?php
session_start();
include('includes/db_config.php');

$message = "";

if (isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // 1. Check if passwords match
    if ($password !== $confirm_password) {
        $message = "<div class='alert alert-danger py-2 small'>Passwords do not match.</div>";
    } else {
        // 2. Check if email already exists
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if (mysqli_num_rows($check_email) > 0) {
            $message = "<div class='alert alert-danger py-2 small'>Email already registered.</div>";
        } else {
            // 3. Hash password and Insert
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (full_name, email, password, role) VALUES ('$full_name', '$email', '$hashed_password', 'user')";
            
            if (mysqli_query($conn, $sql)) {
                $message = "<div class='alert alert-success py-2 small'>Registration successful! <a href='login.php' class='text-dark fw-bold'>Login here</a></div>";
            } else {
                $message = "<div class='alert alert-danger py-2 small'>Error: " . mysqli_error($conn) . "</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join TicketPro | Premium Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            --bg-deep: #0B0B0E;
            --neon-lime: #A3FF12;
            --glass-bg: rgba(255, 255, 255, 0.05);
        }
        body {
            background-color: var(--bg-deep);
            font-family: 'Inter', sans-serif;
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }
        .register-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            margin: auto;
        }
        .form-control {
            background: rgba(0,0,0,0.3);
            border: 1px solid #333;
            color: white;
            border-radius: 12px;
            padding: 12px;
        }
        .form-control:focus {
            background: rgba(0,0,0,0.5);
            border-color: var(--neon-lime);
            box-shadow: 0 0 10px rgba(163, 255, 18, 0.2);
            color: white;
        }
        .btn-neon {
            background: var(--neon-lime);
            color: black;
            font-weight: 700;
            border-radius: 12px;
            padding: 12px;
            width: 100%;
            border: none;
            transition: 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-neon:hover {
            box-shadow: 0 0 20px var(--neon-lime);
            transform: translateY(-2px);
        }
        .link-muted { color: #888; text-decoration: none; font-size: 0.9rem; }
        .link-muted:hover { color: var(--neon-lime); }
    </style>
</head>
<body>

<div class="register-card shadow-lg">
    <h2 class="fw-bold mb-1">Create Account<span style="color:var(--neon-lime)">.</span></h2>
    <p class="text-muted mb-4 small">Join the community of event seekers.</p>

    <?php echo $message; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="small mb-1 text-light">Full Name</label>
            <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
        </div>
        <div class="mb-3">
            <label class="small mb-1 text-light">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
        </div>
        
            <div class="col-md-12 mb-4">
                <label class="small mb-1 text-light">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div class="col-md-12 mb-4">
                <label class="small mb-1 text-light">Confirm</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
            </div>
        
        <button type="submit" name="register" class="btn btn-neon mb-3">Create Account</button>
    </form>
    
    <div class="text-center">
        <span class="small text-muted">Already have an account?</span>
        <a href="login.php" class="link-muted ms-1">Login</a>
    </div>
</div>

</body>
</html>