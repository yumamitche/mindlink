<?php
/**
 * LGU/Institution Registration Page
 * For Local Government Units, NGOs, and other institutions to register and provide subsidies
 */

session_start();

require_once '../php/config.php';
require_once '../php/admin_helper.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $organization_name = trim($_POST['organization_name'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $contact_person = trim($_POST['contact_person'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contact_number = trim($_POST['contact_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($organization_name) || empty($city) || empty($province) || empty($contact_person) || empty($email) || empty($contact_number) || empty($password)) {
        $error_message = 'Please fill in all required fields.';
        $_SESSION['register_error'] = $error_message;
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
        $_SESSION['register_error'] = $error_message;
    } elseif (strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters long.';
        $_SESSION['register_error'] = $error_message;
    } else {
        try {
            $conn = getDBConnection();
            
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM lgu_organizations WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error_message = 'Email already registered. Please use a different email.';
                $_SESSION['register_error'] = $error_message;
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert LGU organization
                $stmt = $conn->prepare("INSERT INTO lgu_organizations (organization_name, city, province, contact_person, email, contact_number, password, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
                $stmt->execute([$organization_name, $city, $province, $contact_person, $email, $contact_number, $hashed_password]);
                
                $institution_id = $conn->lastInsertId();
                
                // Log institution registration
                logInstitutionRegistration($institution_id, $organization_name);
                
                $success_message = 'Institution registration submitted successfully! Your account will be reviewed and activated within 2-3 business days.';
                $_SESSION['register_success'] = $success_message;
                header("Location: lgu_register.php");
                exit();
            }
        } catch (PDOException $e) {
            $error_message = 'Registration failed. Please try again.';
            $_SESSION['register_error'] = $error_message;
            error_log("LGU Registration Error: " . $e->getMessage());
        }
    }
}

// Get messages from session
if (isset($_SESSION['register_error'])) {
    $error_message = $_SESSION['register_error'];
    unset($_SESSION['register_error']);
}
if (isset($_SESSION['register_success'])) {
    $success_message = $_SESSION['register_success'];
    unset($_SESSION['register_success']);
    $show_success = true;
} else {
    $show_success = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institution Registration - MindLink</title>
    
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
            max-width: 700px;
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
            background: linear-gradient(90deg, #FFA500 0%, #FF8C00 100%);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        
        .register-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 30px rgba(255, 165, 0, 0.3);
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
            border-color: #FFA500;
            background: white;
            box-shadow: 0 0 0 4px rgba(255, 165, 0, 0.1);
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
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 165, 0, 0.3);
            margin-top: 0.5rem;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 165, 0, 0.4);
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
            color: #FFA500;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .register-footer a:hover {
            color: #FF8C00;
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
        
        .alert-info {
            background: #EBF8FF;
            border: 2px solid #BEE3F8;
            color: #2C5282;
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
            color: #FFA500;
        }
        
        .section-divider {
            margin: 2rem 0;
            border: none;
            border-top: 1px solid #E0E8ED;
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
                        <i class="bi bi-building"></i>
                    </div>
                    <h2>Institution Registration</h2>
                    <p>Register your organization to provide mental health subsidies</p>
                </div>

                <!-- Display error messages -->
                <?php if ($error_message): ?>
                    <div class="alert alert-error">
                        <i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <h5 class="fw-bold mb-3" style="color: #2C3E50;">Organization Information</h5>
                    
                    <div class="form-group">
                        <label for="organization_name">Organization Name <span class="required">*</span></label>
                        <input type="text" class="form-control" id="organization_name" name="organization_name" required
                               value="<?php echo htmlspecialchars($_POST['organization_name'] ?? ''); ?>"
                               placeholder="e.g., City of Manila Health Office">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city">City/Municipality <span class="required">*</span></label>
                            <input type="text" class="form-control" id="city" name="city" required
                                   value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>"
                                   placeholder="Enter city">
                        </div>
                        <div class="form-group">
                            <label for="province">Province <span class="required">*</span></label>
                            <input type="text" class="form-control" id="province" name="province" required
                                   value="<?php echo htmlspecialchars($_POST['province'] ?? ''); ?>"
                                   placeholder="Enter province">
                        </div>
                    </div>

                    <hr class="section-divider">

                    <h5 class="fw-bold mb-3" style="color: #2C3E50;">Contact Information</h5>

                    <div class="form-group">
                        <label for="contact_person">Contact Person Name <span class="required">*</span></label>
                        <input type="text" class="form-control" id="contact_person" name="contact_person" required
                               value="<?php echo htmlspecialchars($_POST['contact_person'] ?? ''); ?>"
                               placeholder="Enter contact person name">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email Address <span class="required">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                   placeholder="your.email@example.com">
                        </div>
                        <div class="form-group">
                            <label for="contact_number">Contact Number <span class="required">*</span></label>
                            <input type="tel" class="form-control" id="contact_number" name="contact_number" required
                                   placeholder="e.g., +63 912 345 6789"
                                   value="<?php echo htmlspecialchars($_POST['contact_number'] ?? ''); ?>">
                        </div>
                    </div>

                    <hr class="section-divider">

                    <h5 class="fw-bold mb-3" style="color: #2C3E50;">Account Security</h5>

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

                    <div class="alert-info">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Note:</strong> Your registration will be reviewed by our team. You will receive an email notification once your account is activated (usually within 2-3 business days).
                    </div>

                    <button type="submit" class="btn-register">
                        <i class="bi bi-building me-2"></i>Submit Registration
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
            title: 'Registration Submitted!',
            text: <?php echo json_encode($success_message); ?>,
            confirmButtonColor: '#FFA500',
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
