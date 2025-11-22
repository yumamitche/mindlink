<?php
/**
 * Analytics Page (Counselor)
 * Modern, minimalist design matching chatbot.php style
 */

require_once '../php/config.php';
require_once '../php/subscription_check.php';

if (!isset($_SESSION['counselor_id']) || $_SESSION['user_type'] !== 'counselor') {
    header("Location: counselor_login.php");
    exit();
}

$counselor_id = $_SESSION['counselor_id'];
$counselor_name = $_SESSION['counselor_name'] ?? 'Counselor';
$is_subscribed = checkCounselorSubscription($counselor_id);

// Get statistics
try {
    $conn = getDBConnection();
    
    // Total appointments
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE counselor_id = ?");
    $stmt->execute([$counselor_id]);
    $total_appointments = $stmt->fetch()['total'] ?? 0;
    
    // Total clients
    $stmt = $conn->prepare("SELECT COUNT(DISTINCT client_id) as total FROM appointments WHERE counselor_id = ?");
    $stmt->execute([$counselor_id]);
    $total_clients = $stmt->fetch()['total'] ?? 0;
    
    // Completed appointments
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE counselor_id = ? AND status = 'completed'");
    $stmt->execute([$counselor_id]);
    $completed_appointments = $stmt->fetch()['total'] ?? 0;
    
    // Pending appointments
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM appointments WHERE counselor_id = ? AND status = 'pending'");
    $stmt->execute([$counselor_id]);
    $pending_appointments = $stmt->fetch()['total'] ?? 0;
} catch (PDOException $e) {
    $total_appointments = 0;
    $total_clients = 0;
    $completed_appointments = 0;
    $pending_appointments = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - MindLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <style>
        :root {
            --primary-blue: #7FB3D3;
            --soft-green: #A8D5BA;
            --gradient: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
            --bg-light: #F5F9FC;
            --text-primary: #2C3E50;
            --text-secondary: #5A6C7D;
            --border-color: rgba(127, 179, 211, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #F5F9FC 0%, #E8F4F8 100%);
            min-height: 100vh;
            color: var(--text-primary);
        }

        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            text-decoration: none;
            letter-spacing: -0.5px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-brand:hover {
            opacity: 0.8;
        }

        /* Main Container */
        .analytics-wrapper {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Page Header */
        .page-header {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--text-secondary);
            margin: 0;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .stat-card:hover::before {
            transform: scaleX(1);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: white;
        }

        .stat-card.appointments .stat-icon {
            background: linear-gradient(135deg, #7FB3D3 0%, #5A9BC4 100%);
        }

        .stat-card.clients .stat-icon {
            background: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
        }

        .stat-card.completed .stat-icon {
            background: linear-gradient(135deg, #A8D5BA 0%, #7FB3D3 100%);
        }

        .stat-card.pending .stat-icon {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
        }

        .stat-label {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 3rem;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }

        /* Info Card */
        .info-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            text-align: center;
        }

        .info-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .info-card p {
            color: var(--text-secondary);
            line-height: 1.8;
        }

        /* Subscription Banner */
        .subscription-banner {
            background: linear-gradient(135deg, rgba(255, 165, 0, 0.1) 0%, rgba(255, 140, 0, 0.1) 100%);
            border: 2px solid #FFA500;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .analytics-wrapper {
                margin: 1rem auto;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-value {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="counselor_dashboard.php" class="navbar-brand">
                    <i class="bi bi-arrow-left me-2"></i>MindLink
                </a>
                <span class="text-muted" style="font-size: 0.9rem;">
                    <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($counselor_name); ?>
                </span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="analytics-wrapper">
        <!-- Page Header -->
        <div class="page-header" data-aos="fade-up">
            <h1><i class="bi bi-graph-up-arrow me-2"></i>Practice Analytics</h1>
            <p>Track your practice performance and insights</p>
        </div>

        <!-- Subscription Banner -->
        <?php if (!$is_subscribed): ?>
            <div class="subscription-banner" data-aos="fade-up" data-aos-delay="100">
                <?php showSubscriptionPrompt(); ?>
            </div>
        <?php endif; ?>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card appointments" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-label">Total Appointments</div>
                <div class="stat-value"><?php echo $total_appointments; ?></div>
            </div>

            <div class="stat-card clients" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-label">Total Clients</div>
                <div class="stat-value"><?php echo $total_clients; ?></div>
            </div>

            <div class="stat-card completed" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-label">Completed Sessions</div>
                <div class="stat-value"><?php echo $completed_appointments; ?></div>
            </div>

            <div class="stat-card pending" data-aos="fade-up" data-aos-delay="500">
                <div class="stat-icon">
                    <i class="bi bi-clock"></i>
                </div>
                <div class="stat-label">Pending Appointments</div>
                <div class="stat-value"><?php echo $pending_appointments; ?></div>
            </div>
        </div>

        <!-- Info Card -->
        <div class="info-card" data-aos="fade-up" data-aos-delay="600">
            <h3><i class="bi bi-info-circle me-2"></i>Additional Statistics</h3>
            <p>
                Detailed analytics and reporting features will be available in the full version.
                This includes trends, client progress tracking, and revenue reports.
            </p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    </script>
</body>
</html>

