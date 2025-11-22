<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counselor Login - MindLink</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="../index.php"><h1>MindLink</h1></a>
            </div>
            <div class="nav-links">
                <a href="../index.php">Home</a>
                <a href="counselor_register.php">Sign Up</a>
            </div>
        </div>
    </nav>

    <!-- Login Form Section -->
    <section class="form-section">
        <div class="container">
            <div class="form-container">
                <h2>Counselor Login</h2>
                <p class="form-subtitle">Welcome back! Please login to access your professional account</p>

                <!-- Display error messages -->
                <?php
                session_start();
                if (isset($_SESSION['login_error'])) {
                    echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['login_error']) . '</div>';
                    unset($_SESSION['login_error']);
                }
                ?>

                <form action="../php/counselor_login.php" method="POST" class="login-form">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="your.email@example.com">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="Enter your password">
                    </div>

                    <button type="submit" class="btn-primary btn-full">Login</button>
                </form>

                <p class="form-footer">
                    Don't have an account? <a href="counselor_register.php">Register here</a>
                </p>
            </div>
        </div>
    </section>
</body>
</html>

