<?php
/**
 * Client Login Page
 * Start session at the very beginning before any output
 */
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Login - MindLink</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #E8F4F8 0%, #F0F8FF 50%, #E8F4F8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        
        .login-wrapper {
            width: 100%;
            max-width: 450px;
            animation: slideInFromLeft 0.6s ease-out;
        }
        
        @keyframes slideInFromLeft {
            0% {
                opacity: 0;
                transform: translateX(-50px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .login-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 3rem;
            position: relative;
            overflow: hidden;
            animation: fadeInScale 0.8s ease-out 0.2s both;
        }
        
        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.95);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #7FB3D3 0%, #A8D5BA 50%, #7FB3D3 100%);
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
            animation: fadeInUp 0.6s ease-out 0.3s both;
        }
        
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(127, 179, 211, 0.3);
            animation: iconBounce 0.8s ease-out 0.5s both;
        }
        
        @keyframes iconBounce {
            0% {
                opacity: 0;
                transform: scale(0.5) rotate(-10deg);
            }
            50% {
                transform: scale(1.1) rotate(5deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }
        
        .login-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .login-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #2C3E50;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }
        
        .login-header p {
            color: #7F8C8D;
            font-size: 0.95rem;
            margin: 0;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.6s ease-out both;
        }
        
        .form-group:nth-child(1) {
            animation-delay: 0.6s;
        }
        
        .form-group:nth-child(2) {
            animation-delay: 0.7s;
        }
        
        .form-group label {
            display: block;
            font-weight: 600;
            color: #2C3E50;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 2px solid #E0E8ED;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #FAFBFC;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #7FB3D3;
            background: white;
            box-shadow: 0 0 0 4px rgba(127, 179, 211, 0.1);
        }
        
        .form-control::placeholder {
            color: #BDC3C7;
        }
        
        .btn-login {
            width: 100%;
            padding: 0.875rem;
            background: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(127, 179, 211, 0.3);
            margin-top: 0.5rem;
            animation: fadeInUp 0.6s ease-out 0.8s both;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(127, 179, 211, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .alert-error {
            background: #FFF5F5;
            border: 2px solid #FED7D7;
            color: #C53030;
            padding: 0.875rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            animation: shake 0.5s ease-out 0.2s both;
        }
        
        @keyframes shake {
            0%, 100% {
                transform: translateX(0);
            }
            10%, 30%, 50%, 70%, 90% {
                transform: translateX(-5px);
            }
            20%, 40%, 60%, 80% {
                transform: translateX(5px);
            }
        }
        
        .alert-error::before {
            content: '⚠️';
            font-size: 1.2rem;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #E0E8ED;
            animation: fadeIn 0.6s ease-out 1s both;
        }
        
        .login-footer p {
            color: #7F8C8D;
            font-size: 0.9rem;
            margin: 0;
        }
        
        .login-footer a {
            color: #7FB3D3;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .login-footer a:hover {
            color: #5A9BC4;
        }
        
        .back-link {
            position: absolute;
            top: 2rem;
            left: 2rem;
            color: #7F8C8D;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            transition: color 0.3s ease;
            animation: fadeIn 0.6s ease-out 0.4s both;
        }
        
        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }
        
        .back-link:hover {
            color: #2C3E50;
        }
        
        @media (max-width: 576px) {
            .login-card {
                padding: 2rem 1.5rem;
            }
            
            .login-header h1 {
                font-size: 1.75rem;
            }
            
            .back-link {
                top: 1rem;
                left: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <a href="../index.php" class="back-link">
            <i class="bi bi-arrow-left"></i>
            <span>Back to Home</span>
        </a>
        
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="bi bi-person-circle"></i>
                </div>
                <h1>Client Login</h1>
                <p>Welcome back! Please login to access your account</p>
            </div>

            <!-- Display error messages -->
            <?php
            if (isset($_SESSION['login_error'])) {
                echo '<div class="alert-error">' . htmlspecialchars($_SESSION['login_error']) . '</div>';
                unset($_SESSION['login_error']);
            }
            ?>

            <form action="../php/client_login.php" method="POST">
                <div class="form-group">
                    <label for="email">
                        <i class="bi bi-envelope me-2"></i>Email Address
                    </label>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="your.email@example.com">
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="bi bi-lock me-2"></i>Password
                    </label>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Enter your password">
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Login
                </button>
            </form>

            <div class="login-footer">
                <p>
                    Don't have an account? <a href="client_register.php">Register here</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

