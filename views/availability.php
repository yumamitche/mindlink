<?php
/**
 * Availability Management Page (Counselor)
 * Modern, minimalist design matching chatbot.php style
 */

require_once '../php/config.php';

if (!isset($_SESSION['counselor_id']) || $_SESSION['user_type'] !== 'counselor') {
    header("Location: counselor_login.php");
    exit();
}

$counselor_id = $_SESSION['counselor_id'];
$counselor_name = $_SESSION['counselor_name'] ?? 'Counselor';

// Get current availability
try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM counselor_availability WHERE counselor_id = ? ORDER BY day_of_week, start_time");
    $stmt->execute([$counselor_id]);
    $availability = $stmt->fetchAll();
} catch (PDOException $e) {
    $availability = [];
}

$days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Availability - MindLink</title>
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
        .availability-wrapper {
            max-width: 1000px;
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

        /* Container */
        .availability-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Availability List */
        .availability-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .availability-item {
            background: var(--bg-light);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .availability-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--gradient);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .availability-item:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-blue);
        }

        .availability-item:hover::before {
            transform: scaleY(1);
        }

        .day-name {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .time-range {
            color: var(--text-secondary);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            background: var(--bg-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--primary-blue);
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-secondary);
        }

        /* Info Card */
        .info-card {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid var(--border-color);
        }

        .info-card p {
            color: var(--text-secondary);
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .availability-wrapper {
                margin: 1rem auto;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .availability-container {
                padding: 1.5rem;
            }

            .availability-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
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
    <div class="availability-wrapper">
        <!-- Page Header -->
        <div class="page-header" data-aos="fade-up">
            <h1><i class="bi bi-clock me-2"></i>Manage Availability</h1>
            <p>Set your working hours and availability schedule</p>
        </div>

        <!-- Availability Container -->
        <div class="availability-container" data-aos="fade-up" data-aos-delay="100">
            <h3 class="section-title">
                <i class="bi bi-calendar-week"></i>Current Availability Schedule
            </h3>
            
            <?php if (empty($availability)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <h3>No Availability Set</h3>
                    <p>Use the form below to add your working hours.</p>
                </div>
            <?php else: ?>
                <div class="availability-list">
                    <?php foreach ($availability as $slot): ?>
                        <div class="availability-item" data-aos="fade-up">
                            <div class="day-name">
                                <i class="bi bi-calendar-day"></i>
                                <?php echo $days[$slot['day_of_week']]; ?>
                            </div>
                            <div class="time-range">
                                <i class="bi bi-clock"></i>
                                <?php echo date('g:i A', strtotime($slot['start_time'])); ?> - 
                                <?php echo date('g:i A', strtotime($slot['end_time'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Add Availability Info -->
        <div class="availability-container" data-aos="fade-up" data-aos-delay="200">
            <h3 class="section-title">
                <i class="bi bi-plus-circle"></i>Add Availability
            </h3>
            <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
                Availability management feature will be available in the full version.
                You'll be able to set your working hours for each day of the week.
            </p>
            <div class="info-card">
                <p><i class="bi bi-info-circle me-2"></i>Full availability management coming soon!</p>
            </div>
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

