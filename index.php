<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindLink - Smart Mental Health Support Platform</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --primary-blue: #7FB3D3;
            --light-blue: #B8D4E3;
            --soft-green: #A8D5BA;
            --light-green: #C8E6D5;
            --gradient: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
        }
        
        /* Hero Section */
        .hero-section {
            background: var(--gradient);
            min-height: 90vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }
        
        /* Feature Cards */
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            height: 100%;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
            border-color: var(--primary-blue);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }
        
        
        /* Stats Section */
        .stats-section {
            background: var(--gradient);
            color: white;
            padding: 4rem 0;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
        
        /* Navbar - Ultra Minimalist & Clean Design */
        .navbar {
            backdrop-filter: blur(30px) saturate(200%);
            -webkit-backdrop-filter: blur(30px) saturate(200%);
            background: rgba(255, 255, 255, 0.85) !important;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            transition: all 0.3s ease;
            position: relative;
            border-bottom: 1px solid rgba(127, 179, 211, 0.08);
        }
        
        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            padding: 0.75rem 0;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2C3E50;
            letter-spacing: -0.5px;
            transition: all 0.2s ease;
            text-decoration: none;
            position: relative;
        }
        
        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-blue);
            transition: width 0.3s ease;
        }
        
        .navbar-brand:hover {
            color: var(--primary-blue);
        }
        
        .navbar-brand:hover::after {
            width: 100%;
        }
        
        .navbar-nav {
            gap: 0.5rem;
            align-items: center;
        }
        
        .navbar-nav .nav-link {
            color: #4A5568;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
            letter-spacing: 0.01em;
        }
        
        .navbar-nav .nav-link:not(.btn):hover {
            color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.06);
        }
        
        .navbar-nav .nav-link.btn {
            padding: 0.65rem 1.5rem;
            margin-left: 0.5rem;
            font-size: 0.9rem;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            transition: all 0.2s ease;
        }
        
        .navbar-nav .nav-link.btn.btn-outline-gradient {
            border: 1.5px solid var(--primary-blue);
            color: var(--primary-blue);
            background: transparent;
            padding: 0.65rem 1.5rem;
        }
        
        .navbar-nav .nav-link.btn.btn-outline-gradient:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.25);
        }
        
        .navbar-nav .nav-link.btn.btn-gradient {
            background: var(--gradient);
            color: white;
            box-shadow: 0 2px 8px rgba(127, 179, 211, 0.2);
        }
        
        .navbar-nav .nav-link.btn.btn-gradient:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
            color: white;
        }
        
        .navbar-toggler {
            border: 1.5px solid rgba(127, 179, 211, 0.15);
            border-radius: 6px;
            padding: 0.4rem 0.6rem;
            transition: all 0.2s ease;
        }
        
        .navbar-toggler:hover {
            border-color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.04);
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 2px rgba(127, 179, 211, 0.15);
            outline: none;
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2844, 62, 80, 0.7%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        @media (max-width: 991px) {
            .navbar-nav {
                margin-top: 1rem;
                gap: 0.25rem;
                padding: 0.75rem;
                background: rgba(255, 255, 255, 0.98);
                border-radius: 12px;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
            }
            
            .navbar-nav .nav-link {
                padding: 0.75rem 1rem;
            }
            
            .navbar-nav .nav-link.btn {
                margin-left: 0;
                width: 100%;
                text-align: center;
            }
        }
        
        /* Button Enhancements */
        .btn-gradient {
            background: var(--gradient);
            border: none;
            color: white;
            padding: 0.875rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(127, 179, 211, 0.3);
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(127, 179, 211, 0.4);
            color: white;
        }
        
        .btn-outline-gradient {
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            background: transparent;
            padding: 0.875rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-gradient:hover {
            background: var(--primary-blue);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Section Spacing */
        .section-padding {
            padding: 5rem 0;
        }
        
        /* Footer */
        .footer {
            background: #2C3E50;
            color: white;
            padding: 3rem 0 1.5rem;
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#home">MindLink</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#lgu">Institution Support</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-gradient" href="views/screening.php" style="margin-right: 0.5rem;">
                            <i class="bi bi-clipboard-check me-2"></i>Free Screening
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-gradient" href="#" data-bs-toggle="modal" data-bs-target="#clientLoginModal">
                            <i class="bi bi-person me-2"></i>Login
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="hero-content">
                        <h1 class="hero-title">Your Journey to Better Mental Health Starts Here</h1>
                        <p class="hero-subtitle">MindLink connects you with innovative tools and professional support for your mental wellness journey. Accessible, affordable, and available 24/7.</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="views/client_register.php" class="btn btn-gradient btn-lg">
                                <i class="bi bi-person-plus me-2"></i>Get Started as Client
                            </a>
                            <a href="views/counselor_register.php" class="btn btn-outline-light btn-lg">
                                <i class="bi bi-briefcase me-2"></i>Join as Counselor
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center" data-aos="fade-left">
                    <div class="p-5">
                        <i class="bi bi-heart-pulse-fill" style="font-size: 15rem; color: rgba(255,255,255,0.3);"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <div class="stat-number">10K+</div>
                        <div>Active Users</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div>Licensed Counselors</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <div class="stat-number">50K+</div>
                        <div>Sessions Completed</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div>Support Available</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="section-padding">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-4 fw-bold mb-3">Why Choose MindLink?</h2>
                <p class="lead text-muted">Comprehensive mental health support at your fingertips</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-robot text-white"></i>
                        </div>
                        <h4 class="fw-bold mb-3">AI-Powered Screening</h4>
                        <p class="text-muted">Get instant, personalized mental health assessments using advanced AI technology to help identify areas that may need attention.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-chat-dots text-white"></i>
                        </div>
                        <h4 class="fw-bold mb-3">24/7 Chatbot Support</h4>
                        <p class="text-muted">Access round-the-clock emotional support and guidance through our intelligent chatbot, available whenever you need it.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-heart text-white"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Guided Self-Help Tools</h4>
                        <p class="text-muted">Explore evidence-based self-help resources, exercises, and techniques designed to support your mental wellness journey.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up text-white"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Progress Tracking</h4>
                        <p class="text-muted">Monitor your mental health journey with detailed progress reports and insights to celebrate your achievements.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-calendar-check text-white"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Smart Online Booking</h4>
                        <p class="text-muted">Easily schedule appointments with licensed counselors through our intuitive booking system that fits your schedule.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-camera-video text-white"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Virtual Counseling</h4>
                        <p class="text-muted">Connect with counselors through secure video sessions from the comfort of your home, ensuring privacy and convenience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Institution Sponsorship Section -->
    <section id="lgu" class="section-padding" style="background: linear-gradient(135deg, #FFF9F0 0%, #F0F8FF 100%);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <div class="text-center mb-4">
                        <span class="badge bg-warning text-dark px-3 py-2 mb-3" style="font-size: 0.9rem; font-weight: 600;">
                            <i class="bi bi-building me-2"></i>Institution Subsidy Program
                        </span>
                        <h2 class="display-5 fw-bold mb-3">Partner with Us for Mental Health Support</h2>
                        <p class="lead text-muted">Open to LGUs, NGOs, and any institutions willing to provide mental health subsidies to people in need.</p>
                    </div>

                    <div class="card border-0 shadow-sm mb-4" style="background: white;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-star-fill text-warning me-2"></i>Who Can Join?
                            </h5>
                            <ul class="list-unstyled mb-4">
                                <li class="mb-3 d-flex align-items-start">
                                    <i class="bi bi-building-fill text-primary me-3 mt-1" style="font-size: 1.2rem;"></i>
                                    <div>
                                        <strong>Local Government Units (LGUs)</strong>
                                        <p class="text-muted small mb-0">Cities, municipalities, and barangays</p>
                                    </div>
                                </li>
                                <li class="mb-3 d-flex align-items-start">
                                    <i class="bi bi-people-fill text-success me-3 mt-1" style="font-size: 1.2rem;"></i>
                                    <div>
                                        <strong>Non-Government Organizations (NGOs)</strong>
                                        <p class="text-muted small mb-0">Charitable and social welfare organizations</p>
                                    </div>
                                </li>
                                <li class="d-flex align-items-start">
                                    <i class="bi bi-briefcase-fill text-info me-3 mt-1" style="font-size: 1.2rem;"></i>
                                    <div>
                                        <strong>Other Institutions</strong>
                                        <p class="text-muted small mb-0">Corporations, foundations, and community groups</p>
                                    </div>
                                </li>
                            </ul>

                            <hr class="my-4">

                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-gift-fill text-warning me-2"></i>Program Benefits
                            </h5>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Subsidize mental health services for your beneficiaries</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Manage applications through our dashboard</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Track program analytics and impact</li>
                                <li class="mb-0"><i class="bi bi-check-circle-fill text-success me-2"></i>Secure fund management system</li>
                            </ul>
                        </div>
                    </div>

                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="p-3 bg-white rounded shadow-sm">
                                <i class="bi bi-shield-check text-primary" style="font-size: 2rem;"></i>
                                <h6 class="fw-bold mt-2 mb-1 small">Verified</h6>
                                <p class="text-muted small mb-0">Secure</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-white rounded shadow-sm">
                                <i class="bi bi-graph-up text-success" style="font-size: 2rem;"></i>
                                <h6 class="fw-bold mt-2 mb-1 small">Analytics</h6>
                                <p class="text-muted small mb-0">Track</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-white rounded shadow-sm">
                                <i class="bi bi-heart-pulse text-danger" style="font-size: 2rem;"></i>
                                <h6 class="fw-bold mt-2 mb-1 small">Impact</h6>
                                <p class="text-muted small mb-0">Measure</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-left">
                    <div class="card border-0 shadow-lg" style="background: white; border-left: 5px solid #FFA500;">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                                    <i class="bi bi-building text-white" style="font-size: 2.5rem;"></i>
                                </div>
                                <h3 class="fw-bold mb-2">Institution Portal</h3>
                                <p class="text-muted">Register your organization to start providing mental health subsidies to people in need</p>
                            </div>

                            <div class="d-grid gap-3">
                                <a href="views/lgu_register.php" class="btn btn-warning btn-lg">
                                    <i class="bi bi-person-plus me-2"></i>Register Your Institution
                                </a>
                            </div>

                            <hr class="my-4">

                            <div class="text-center">
                                <p class="text-muted small mb-2">Already registered?</p>
                                <p class="small mb-0">
                                    <i class="bi bi-info-circle me-1"></i>
                                    After registration, your account will be reviewed and activated within 2-3 business days.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding" style="background: var(--gradient);">
        <div class="container text-center text-white">
            <div data-aos="zoom-in">
                <h2 class="display-4 fw-bold mb-3">Ready to Begin Your Journey?</h2>
                <p class="lead mb-4">Join thousands of users who are taking control of their mental health with MindLink.</p>
                <a href="views/client_register.php" class="btn btn-light btn-lg px-5">
                    <i class="bi bi-rocket-takeoff me-2"></i>Start Your Journey Today
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row mb-4">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3">MindLink</h5>
                    <p class="text-muted">Your trusted partner in mental health and wellness. Accessible, affordable, and available 24/7.</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#features" class="text-muted text-decoration-none">Features</a></li>
                        <li><a href="#lgu" class="text-muted text-decoration-none">Institution Support</a></li>
                        <li><a href="views/client_register.php" class="text-muted text-decoration-none">Client Registration</a></li>
                        <li><a href="views/counselor_register.php" class="text-muted text-decoration-none">Counselor Registration</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5 class="fw-bold mb-3">Contact</h5>
                    <p class="text-muted">
                        <i class="bi bi-envelope me-2"></i>support@mindlink.ph<br>
                        <i class="bi bi-telephone me-2"></i>+63 (02) 1234-5678
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-muted">
                <p class="mb-0">&copy; 2025 MindLink. All rights reserved. | Your mental health matters.</p>
            </div>
        </div>
    </footer>

    <!-- Client Login Modal -->
    <div class="modal fade" id="clientLoginModal" tabindex="-1" aria-labelledby="clientLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content login-modal-content">
                <div class="modal-header border-0 p-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <div class="login-header text-center">
                        <div class="login-icon mx-auto">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <h2 class="fw-bold">Login</h2>
                        <p class="text-muted">Welcome back! Please login to access your account</p>
                    </div>

                    <!-- Display error messages -->
                    <div id="loginErrorAlert" class="alert alert-danger d-none" role="alert"></div>

                    <form id="clientLoginForm" action="php/client_login.php" method="POST">
                        <div class="form-group">
                            <label for="modalEmail" class="form-label fw-semibold">
                                <i class="bi bi-envelope me-2"></i>Email Address
                            </label>
                            <input type="email" class="form-control form-control-lg" id="modalEmail" name="email" required placeholder="your.email@example.com">
                        </div>

                        <div class="form-group">
                            <label for="modalPassword" class="form-label fw-semibold">
                                <i class="bi bi-lock me-2"></i>Password
                            </label>
                            <input type="password" class="form-control form-control-lg" id="modalPassword" name="password" required placeholder="Enter your password">
                        </div>

                        <button type="submit" class="btn btn-gradient w-100 btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </button>
                    </form>

                    <div class="text-center login-footer">
                        <p class="text-muted small">
                            Don't have an account?
                        </p>
                        <div class="d-flex gap-2 justify-content-center flex-wrap">
                            <a href="views/client_register.php" class="text-decoration-none fw-semibold small">Register as Client</a>
                            <span class="text-muted">|</span>
                            <a href="views/counselor_register.php" class="text-decoration-none fw-semibold small">Register as Counselor</a>
                            <span class="text-muted">|</span>
                            <a href="views/lgu_register.php" class="text-decoration-none fw-semibold small">Register as Institution</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Login Modal Styles */
        .login-modal-content {
            border-radius: 24px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
        }
        
        .login-modal-content .modal-body {
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding: 2.5rem 1.5rem 1.5rem;
        }
        
        .login-modal-content .modal-body::-webkit-scrollbar {
            display: none;
        }
        
        /* Close Button Styling */
        .login-modal-content .modal-header {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            padding: 0;
            z-index: 10;
            border: none;
        }
        
        .login-modal-content .btn-close {
            background: none !important;
            background-image: none !important;
            opacity: 1;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: rgba(0, 0, 0, 0.05) !important;
            transition: all 0.3s ease;
            position: relative;
            padding: 0;
            margin: 0;
            border: none;
        }
        
        .login-modal-content .btn-close::before,
        .login-modal-content .btn-close::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 18px;
            height: 2px;
            background-color: #7F8C8D;
            border-radius: 2px;
            transform-origin: center;
            transition: all 0.3s ease;
        }
        
        .login-modal-content .btn-close::before {
            transform: translate(-50%, -50%) rotate(45deg);
        }
        
        .login-modal-content .btn-close::after {
            transform: translate(-50%, -50%) rotate(-45deg);
        }
        
        .login-modal-content .btn-close:hover {
            background-color: rgba(127, 179, 211, 0.15) !important;
            transform: rotate(90deg);
        }
        
        .login-modal-content .btn-close:hover::before,
        .login-modal-content .btn-close:hover::after {
            background-color: #7FB3D3;
        }
        
        .login-modal-content .btn-close:focus {
            box-shadow: 0 0 0 4px rgba(127, 179, 211, 0.2);
            outline: none;
        }
        
        .login-modal-content .btn-close:active {
            transform: rotate(90deg) scale(0.95);
        }
        
        .login-modal-content::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #7FB3D3 0%, #A8D5BA 50%, #7FB3D3 100%);
        }
        
        .login-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(127, 179, 211, 0.3);
        }
        
        .login-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .modal.fade .modal-dialog {
            transition: transform 0.4s ease-out, opacity 0.4s ease-out;
            transform: translateX(100%);
            opacity: 0;
        }
        
        .modal.show .modal-dialog {
            transform: translateX(0);
            opacity: 1;
        }
        
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.5);
            transition: opacity 0.3s ease;
        }
        
        .modal-backdrop.fade {
            opacity: 0;
        }
        
        .modal-backdrop.show {
            opacity: 1;
        }
        
        .form-control-lg {
            padding: 0.875rem 1.25rem;
            border: 2px solid #E0E8ED;
            border-radius: 12px;
            transition: all 0.3s ease;
            background: #FAFBFC;
        }
        
        .form-control-lg:focus {
            border-color: #7FB3D3;
            background: white;
            box-shadow: 0 0 0 4px rgba(127, 179, 211, 0.1);
        }
        
        .login-header {
            animation: fadeInUp 0.5s ease-out;
            margin-bottom: 2rem;
        }
        
        .login-header .login-icon {
            margin-bottom: 1rem;
        }
        
        .login-header h2 {
            margin-bottom: 0.5rem;
            font-size: 1.75rem;
        }
        
        .login-header p {
            margin-bottom: 0;
            font-size: 0.9rem;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-group {
            animation: fadeInUp 0.5s ease-out;
            margin-bottom: 1.25rem;
        }
        
        .form-group:nth-child(1) {
            animation-delay: 0.1s;
        }
        
        .form-group:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .btn-gradient {
            animation: fadeInUp 0.5s ease-out 0.3s both;
            margin-bottom: 0;
        }
        
        .login-footer {
            margin-top: 1.5rem;
            padding-top: 1.25rem;
            border-top: 1px solid #E5E7EB;
        }
        
        .login-footer p {
            margin-bottom: 0.75rem;
        }
        
        #loginErrorAlert {
            margin-bottom: 1.25rem;
        }
        
        @media (max-width: 576px) {
            .modal-dialog {
                margin: 0;
                max-width: 100%;
            }
            
            .login-modal-content {
                border-radius: 24px 24px 0 0;
            }
            
            .modal.fade .modal-dialog {
                transform: translateY(100%);
            }
            
            .modal.show .modal-dialog {
                transform: translateY(0);
            }
        }
    </style>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href.startsWith('#')) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                }
            });
        });
        
        // Navbar scroll effect
        let lastScroll = 0;
        const navbar = document.querySelector('.navbar');
        
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });
        
        // Auto-open login modal when URL has #login hash
        window.addEventListener('DOMContentLoaded', function() {
            if (window.location.hash === '#login') {
                const loginModal = new bootstrap.Modal(document.getElementById('clientLoginModal'));
                loginModal.show();
                // Remove hash from URL after opening modal
                history.replaceState(null, null, ' ');
            }
        });
        
        // Also check on hash change (for navigation from other pages)
        window.addEventListener('hashchange', function() {
            if (window.location.hash === '#login') {
                const loginModal = new bootstrap.Modal(document.getElementById('clientLoginModal'));
                loginModal.show();
                history.replaceState(null, null, ' ');
            }
        });
        
        // Handle login form submission
        document.getElementById('clientLoginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const errorAlert = document.getElementById('loginErrorAlert');
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            
            // Hide previous errors and show loading state
            errorAlert.classList.add('d-none');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Logging in...';
            
            // Submit form via AJAX
            fetch('php/client_login.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(response => {
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                }
                // If not JSON, try to parse as text
                return response.text().then(text => {
                    // Try to parse as JSON if possible
                    try {
                        return JSON.parse(text);
                    } catch {
                        return { error: 'Invalid response from server' };
                    }
                });
            })
            .then(data => {
                if (data.success && data.redirect) {
                    // Successful login - redirect based on user type
                    window.location.href = data.redirect;
                } else if (data.error) {
                    // Show error message
                    errorAlert.textContent = data.error;
                    errorAlert.classList.remove('d-none');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                } else {
                    // Unknown response
                    errorAlert.textContent = 'Invalid email or password.';
                    errorAlert.classList.remove('d-none');
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                errorAlert.textContent = error.message || 'An error occurred. Please try again.';
                errorAlert.classList.remove('d-none');
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalBtnText;
            });
        });
        
        // Reset form when modal is closed
        document.getElementById('clientLoginModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('clientLoginForm').reset();
            document.getElementById('loginErrorAlert').classList.add('d-none');
        });
    </script>
</body>
</html>
