<?php
session_start();
include('includes/db_config.php');

$error = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Find user by email
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {

            // Store login information
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            // Check if user is admin
            if ($user['role'] === 'admin') {

                // Admin login → go to homepage
                header("Location: index.php");
                exit();

            } else {

                // Normal user login → go to homepage
                header("Location: index.php");
                exit();
            }

        } else {

            $error = "Invalid password.";
        }

    } else {

        $error = "No user found with this email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | TicketPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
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
            height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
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

<div class="login-card shadow-lg">
    <h2 class="fw-bold mb-2">Welcome Back<span style="color:var(--neon-lime)">.</span></h2>
    <p class="text-muted mb-4">Log in to your account</p>

    <?php if($error): ?>
        <div class="alert alert-danger py-2 small"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="small mb-1">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
        </div>
        <div class="mb-4">
            <label class="small mb-1">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" name="login" class="btn btn-neon mb-3">Continue</button>
    </form>
    
    <div class="text-center">
        <span class="small text-muted">Don't have an account?</span>
        <a href="register.php" class="link-muted ms-1">Sign Up</a>
    </div>
</div>

</body>
</html>