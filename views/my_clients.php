<?php
/**
 * My Clients Page (Counselor)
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

// Get clients who have appointments with this counselor
try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT DISTINCT c.*, COUNT(a.id) as appointment_count
        FROM clients c
        JOIN appointments a ON c.id = a.client_id
        WHERE a.counselor_id = ?
        GROUP BY c.id
        ORDER BY c.name
    ");
    $stmt->execute([$counselor_id]);
    $clients = $stmt->fetchAll();
} catch (PDOException $e) {
    $clients = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Clients - MindLink</title>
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
        .clients-wrapper {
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

        /* Stats Card */
        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Clients Container */
        .clients-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .clients-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            background: var(--bg-light);
        }

        .clients-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .clients-grid {
            padding: 1.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        /* Client Card */
        .client-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .client-card::before {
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

        .client-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-blue);
        }

        .client-card:hover::before {
            transform: scaleY(1);
        }

        .client-avatar {
            width: 56px;
            height: 56px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .client-name {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }

        .client-details {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .detail-item i {
            color: var(--primary-blue);
            width: 18px;
        }

        .appointment-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--bg-light);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary-blue);
            margin-top: 0.5rem;
        }

        .concerns-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .concerns-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .concerns-text {
            font-size: 0.85rem;
            color: var(--text-secondary);
            line-height: 1.6;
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
            .clients-wrapper {
                margin: 1rem auto;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .clients-grid {
                grid-template-columns: 1fr;
                padding: 1rem;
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
    <div class="clients-wrapper">
        <!-- Page Header -->
        <div class="page-header" data-aos="fade-up">
            <h1><i class="bi bi-people me-2"></i>My Clients</h1>
            <p>View and manage all your clients</p>
        </div>

        <!-- Subscription Banner -->
        <?php if (!$is_subscribed): ?>
            <div class="subscription-banner" data-aos="fade-up" data-aos-delay="100">
                <?php showSubscriptionPrompt(); ?>
            </div>
        <?php endif; ?>

        <!-- Stats Card -->
        <?php if (!empty($clients)): ?>
            <div class="stats-card" data-aos="fade-up" data-aos-delay="200">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <div class="stat-value"><?php echo count($clients); ?></div>
                        <div style="color: var(--text-secondary); font-size: 0.9rem;">Total Clients</div>
                    </div>
                    <div class="ms-auto">
                        <i class="bi bi-people-fill" style="font-size: 3rem; color: var(--primary-blue); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Clients Container -->
        <div class="clients-container" data-aos="fade-up" data-aos-delay="300">
            <div class="clients-header">
                <h2><i class="bi bi-list-ul me-2"></i>All Clients</h2>
            </div>
            <div class="clients-grid">
                <?php if (empty($clients)): ?>
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <div class="empty-state-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3>No Clients Yet</h3>
                        <p>Clients will appear here once they book appointments with you.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($clients as $client): ?>
                        <div class="client-card" data-aos="fade-up">
                            <div class="client-avatar">
                                <?php echo strtoupper(substr($client['name'], 0, 1)); ?>
                            </div>
                            <div class="client-name">
                                <?php echo htmlspecialchars($client['name']); ?>
                            </div>
                            <div class="client-details">
                                <div class="detail-item">
                                    <i class="bi bi-envelope"></i>
                                    <span><?php echo htmlspecialchars($client['email']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <i class="bi bi-telephone"></i>
                                    <span><?php echo htmlspecialchars($client['contact']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <i class="bi bi-person"></i>
                                    <span><?php echo htmlspecialchars($client['age']); ?> years old, <?php echo htmlspecialchars($client['gender']); ?></span>
                                </div>
                            </div>
                            <div class="appointment-badge">
                                <i class="bi bi-calendar-check"></i>
                                <?php echo $client['appointment_count']; ?> appointment<?php echo $client['appointment_count'] != 1 ? 's' : ''; ?>
                            </div>
                            <?php if (!empty($client['mental_health_concerns'])): ?>
                                <div class="concerns-section">
                                    <div class="concerns-label">
                                        <i class="bi bi-heart-pulse me-1"></i>Concerns:
                                    </div>
                                    <div class="concerns-text">
                                        <?php echo htmlspecialchars(substr($client['mental_health_concerns'], 0, 120)) . (strlen($client['mental_health_concerns']) > 120 ? '...' : ''); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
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


