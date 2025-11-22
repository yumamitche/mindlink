<?php
/**
 * Client Dashboard
 * Protected page - requires client login
 * Modern, stylish, and minimalist design
 */

session_start();
require_once '../php/config.php';

// Check if client is logged in
if (!isset($_SESSION['client_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: client_login.php");
    exit();
}

$client_name = $_SESSION['client_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MindLink</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        :root {
            --primary-blue: #7FB3D3;
            --light-blue: #B8D4E3;
            --soft-green: #A8D5BA;
            --light-green: #C8E6D5;
            --gradient: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
        }
        
        body {
            background: linear-gradient(135deg, #F5F9FC 0%, #E8F4F8 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Navbar Styles */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px) saturate(180%);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
            padding: 1.25rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar-brand h1 {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
        }
        
        .nav-user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .btn-logout {
            background: transparent;
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
        }
        
        /* Hero Section */
        .dashboard-hero {
            padding: 4rem 0 3rem;
            text-align: center;
            position: relative;
        }
        
        .dashboard-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(127, 179, 211, 0.15) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 3rem 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.5);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .dashboard-hero h1 {
            font-size: 3rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }
        
        .dashboard-hero p {
            color: #5A6C7D;
            font-size: 1.25rem;
            font-weight: 400;
            margin: 0;
            line-height: 1.6;
        }
        
        /* Feature Cards */
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.4s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            border-color: var(--primary-blue);
        }
        
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        
        .feature-icon {
            width: 56px;
            height: 56px;
            background: transparent;
            border: 2px solid var(--primary-blue);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--primary-blue);
            transition: all 0.3s ease;
        }
        
        .feature-card:hover .feature-icon {
            background: var(--gradient);
            border-color: transparent;
            color: white;
            transform: translateY(-2px);
        }
        
        .feature-card.special .feature-icon {
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }
        
        .feature-card.special:hover .feature-icon {
            background: var(--gradient);
            border-color: transparent;
            color: white;
        }
        
        .feature-card.warning .feature-icon {
            border-color: #FFA500;
            color: #FFA500;
        }
        
        .feature-card.warning:hover .feature-icon {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            border-color: transparent;
            color: white;
        }
        
        .feature-card h3 {
            font-size: 1.35rem;
            font-weight: 700;
            color: #2C3E50;
            margin-bottom: 0.75rem;
        }
        
        .feature-card p {
            color: #7F8C8D;
            font-size: 0.95rem;
            line-height: 1.6;
            flex-grow: 1;
            margin-bottom: 1.5rem;
        }
        
        .btn-feature {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(127, 179, 211, 0.3);
        }
        
        .btn-feature:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(127, 179, 211, 0.4);
            color: white;
        }
        
        .feature-card.special {
            background: linear-gradient(135deg, rgba(127, 179, 211, 0.05) 0%, rgba(168, 213, 186, 0.05) 100%);
            border: 2px solid var(--primary-blue);
        }
        
        .feature-card.special .feature-icon {
            background: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
        }
        
        .feature-card.warning {
            background: linear-gradient(135deg, rgba(255, 165, 0, 0.05) 0%, rgba(255, 140, 0, 0.05) 100%);
            border: 2px solid #FFA500;
        }
        
        .feature-card.warning .feature-icon {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
        }
        
        .feature-card.warning .btn-feature {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            box-shadow: 0 4px 15px rgba(255, 165, 0, 0.3);
        }
        
        .feature-card.warning .btn-feature:hover {
            box-shadow: 0 6px 20px rgba(255, 165, 0, 0.4);
        }
        
        @media (max-width: 768px) {
            .dashboard-hero {
                padding: 3rem 0 2rem;
            }
            
            .hero-content {
                padding: 2rem 1.5rem;
            }
            
            .dashboard-hero h1 {
                font-size: 2.25rem;
            }
            
            .dashboard-hero p {
                font-size: 1.1rem;
            }
            
            .feature-card {
                padding: 1.5rem;
            }
            
            .feature-icon {
                width: 60px;
                height: 60px;
                font-size: 1.75rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center w-100">
                <div class="navbar-brand">
                    <a href="../index.php" style="text-decoration: none;">
                        <h1>MindLink</h1>
                    </a>
                </div>
                <div class="nav-user-info">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($client_name, 0, 1)); ?>
                    </div>
                    <div class="d-none d-md-block">
                        <div style="font-weight: 600; color: #2C3E50;"><?php echo htmlspecialchars($client_name); ?></div>
                        <small style="color: #7F8C8D;">Client</small>
                    </div>
                    <button onclick="confirmLogout()" class="btn btn-logout">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container">
        <!-- Hero Section -->
        <div class="dashboard-hero" data-aos="fade-up">
            <div class="hero-content">
                <h1>Welcome back, <?php echo htmlspecialchars(explode(' ', $client_name)[0]); ?>! 👋</h1>
                <p>Your mental health journey continues here</p>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-chat-left-text"></i>
                    </div>
                    <h3>24/7 Chatbot</h3>
                    <p>Get instant support from our AI chatbot anytime you need someone to talk to.</p>
                    <a href="chatbot.php" class="btn-feature">
                        <i class="bi bi-arrow-right-circle"></i>Chat Now
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <h3>Self-Help Tools</h3>
                    <p>Access guided exercises, meditation, and resources for your wellness journey.</p>
                    <a href="self_help_tools.php" class="btn-feature">
                        <i class="bi bi-arrow-right-circle"></i>Explore Tools
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <h3>Progress Tracking</h3>
                    <p>View your mental health journey, track improvements, and see your growth over time.</p>
                    <a href="progress_tracking.php" class="btn-feature">
                        <i class="bi bi-arrow-right-circle"></i>View Progress
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-calendar-plus"></i>
                    </div>
                    <h3>Book Appointment</h3>
                    <p>Schedule a session with a licensed counselor who understands your needs.</p>
                    <a href="book_appointment.php" class="btn-feature">
                        <i class="bi bi-arrow-right-circle"></i>Book Now
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="bi bi-person"></i>
                    </div>
                    <h3>My Profile</h3>
                    <p>Manage your account settings, preferences, and personal information.</p>
                    <a href="client_profile.php" class="btn-feature">
                        <i class="bi bi-arrow-right-circle"></i>Edit Profile
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
                <div class="feature-card special">
                    <div class="feature-icon">
                        <i class="bi bi-camera-video"></i>
                    </div>
                    <h3>Virtual Counseling</h3>
                    <p>Connect with your counselor in real-time through our secure virtual counseling platform.</p>
                    <a href="virtual_counseling.php" class="btn-feature">
                        <i class="bi bi-arrow-right-circle"></i>Start Session
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="700">
                <div class="feature-card warning">
                    <div class="feature-icon">
                        <i class="bi bi-building"></i>
                    </div>
                    <h3>LGU Subsidy Program</h3>
                    <p>Apply for financial assistance for mental health services through your Local Government Unit.</p>
                    <a href="lgu_application.php" class="btn-feature">
                        <i class="bi bi-arrow-right-circle"></i>Apply for Subsidy
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS (Animate On Scroll) -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
        
        /**
         * Logout Confirmation Function
         * Shows a confirmation dialog before logging out
         */
        function confirmLogout() {
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to logout from your account?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#7FB3D3',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '../php/logout.php';
                }
            });
        }
    </script>
</body>
</html>
