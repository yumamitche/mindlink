<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Registration - MindLink</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #F5F9FC 0%, #E8F4F8 100%);
            min-height: 100vh;
        }
        
        .register-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }
        
        .register-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            padding: 3rem;
            max-width: 600px;
            width: 100%;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }
        
        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #7FB3D3 0%, #A8D5BA 100%);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .register-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(127, 179, 211, 0.3);
        }
        
        .register-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .register-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #2C3E50;
            margin-bottom: 0.5rem;
        }
        
        .register-header p {
            color: #7F8C8D;
            font-size: 0.95rem;
            margin: 0;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            font-weight: 600;
            color: #2C3E50;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .form-group .required {
            color: #E74C3C;
        }
        
        .form-control, .form-select {
            padding: 0.875rem 1.25rem;
            border: 2px solid #E0E8ED;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: #FAFBFC;
            font-size: 0.95rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #7FB3D3;
            background: white;
            box-shadow: 0 0 0 4px rgba(127, 179, 211, 0.1);
            outline: none;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
        
        .btn-register {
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
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(127, 179, 211, 0.4);
            color: white;
        }
        
        .register-footer {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #E0E8ED;
        }
        
        .register-footer p {
            color: #7F8C8D;
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }
        
        .register-footer a {
            color: #7FB3D3;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .register-footer a:hover {
            color: #A8D5BA;
            text-decoration: underline;
        }
        
        .alert-error {
            background: #FFF5F5;
            border: 2px solid #FED7D7;
            color: #C53030;
            padding: 0.875rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
        }
        
        .navbar-brand h1 {
            background: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }
        
        .nav-links a {
            color: #2C3E50;
            text-decoration: none;
            font-weight: 600;
            margin-left: 1.5rem;
            transition: color 0.3s ease;
        }
        
        .nav-links a:hover {
            color: #7FB3D3;
        }
        
        @media (max-width: 768px) {
            .register-card {
                padding: 2rem 1.5rem;
            }
            
            .register-header h2 {
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="../index.php" style="text-decoration: none;"><h1>MindLink</h1></a>
            </div>
            <div class="nav-links">
                <a href="../index.php">Home</a>
                <a href="../index.php#login" id="loginLink">Login</a>
            </div>
        </div>
    </nav>

    <!-- Registration Form Section -->
    <section class="register-section">
        <div class="container">
            <div class="register-card">
                <div class="register-header">
                    <div class="register-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h2>Client Registration</h2>
                    <p>Create your account to access MindLink's mental health support services</p>
                </div>

                <!-- Display error messages -->
                <?php
                if (isset($_SESSION['register_error'])) {
                    echo '<div class="alert alert-error"><i class="bi bi-exclamation-triangle me-2"></i>' . htmlspecialchars($_SESSION['register_error']) . '</div>';
                    unset($_SESSION['register_error']);
                }
                // Success message will be shown via SweetAlert
                $show_success = false;
                if (isset($_SESSION['register_success'])) {
                    $show_success = true;
                    $success_message = $_SESSION['register_success'];
                    unset($_SESSION['register_success']);
                }
                ?>

                <form action="../php/client_register.php" method="POST">
                    <div class="form-group">
                        <label for="name">Full Name <span class="required">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="Enter your full name">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="age">Age <span class="required">*</span></label>
                            <input type="number" class="form-control" id="age" name="age" required min="13" max="120" placeholder="Your age">
                        </div>

                        <div class="form-group">
                            <label for="gender">Gender <span class="required">*</span></label>
                            <select class="form-select" id="gender" name="gender" required>
                                <option value="">Select gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                                <option value="Prefer not to say">Prefer not to say</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="contact">Contact Number <span class="required">*</span></label>
                        <input type="tel" class="form-control" id="contact" name="contact" required placeholder="e.g., +63 912 345 6789">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="your.email@example.com">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password">Password <span class="required">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="6" placeholder="Minimum 6 characters">
                        </div>

                        <div class="form-group">
                            <label for="confirm_password">Confirm Password <span class="required">*</span></label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6" placeholder="Re-enter password">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="mental_health_concerns">Mental Health Concerns (Optional)</label>
                        <textarea class="form-control" id="mental_health_concerns" name="mental_health_concerns" rows="4" placeholder="Share any concerns you'd like us to know about (optional)"></textarea>
                    </div>

                    <button type="submit" class="btn-register">
                        <i class="bi bi-person-plus me-2"></i>Create Account
                    </button>
                </form>

                <div class="register-footer">
                    <p>Already have an account?</p>
                    <a href="../index.php#login" id="footerLoginLink">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login here
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if ($show_success): ?>
        // Show success message using SweetAlert
        Swal.fire({
            icon: 'success',
            title: 'Registration Successful!',
            text: <?php echo json_encode($success_message); ?>,
            confirmButtonColor: '#7FB3D3',
            confirmButtonText: 'Go to Login',
            allowOutsideClick: false
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../index.php#login';
            }
        });
        <?php endif; ?>
        
        // Handle login link clicks - redirect to homepage with login modal trigger
        document.getElementById('loginLink').addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = '../index.php#login';
        });
        
        document.getElementById('footerLoginLink').addEventListener('click', function(e) {
            e.preventDefault();
            window.location.href = '../index.php#login';
        });
    </script>
</body>
</html>

