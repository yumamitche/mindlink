<?php
/**
 * Admin Dashboard
 * System monitoring and management dashboard
 */

require_once '../php/config.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: client_login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? 'Admin';

// Get statistics
try {
    $conn = getDBConnection();
    
    // Total counts
    $stats = [];
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM clients");
    $stats['total_clients'] = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM counselors");
    $stats['total_counselors'] = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM lgu_organizations");
    $stats['total_institutions'] = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM appointments");
    $stats['total_appointments'] = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM lgu_applications");
    $stats['total_subsidy_applications'] = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM activity_logs");
    $stats['total_logs'] = $stmt->fetch()['count'] ?? 0;
    
    // Recent registrations (last 7 days)
    $stmt = $conn->query("SELECT COUNT(*) as count FROM clients WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stats['recent_clients'] = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM counselors WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stats['recent_counselors'] = $stmt->fetch()['count'] ?? 0;
    
    $stmt = $conn->query("SELECT COUNT(*) as count FROM lgu_organizations WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stats['recent_institutions'] = $stmt->fetch()['count'] ?? 0;
    
    // Get recent activity logs
    $stmt = $conn->prepare("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 50");
    $stmt->execute();
    $recent_logs = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $stats = [
        'total_clients' => 0,
        'total_counselors' => 0,
        'total_institutions' => 0,
        'total_appointments' => 0,
        'total_subsidy_applications' => 0,
        'total_logs' => 0,
        'recent_clients' => 0,
        'recent_counselors' => 0,
        'recent_institutions' => 0
    ];
    $recent_logs = [];
    error_log("Admin Dashboard Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - MindLink</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #2C3E50;
            --sidebar-hover: #34495E;
        }
        
        body {
            overflow-x: hidden;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            color: white;
            padding: 0;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            transition: all 0.3s ease;
        }
        
        /* Custom Scrollbar for Sidebar */
        .sidebar::-webkit-scrollbar {
            width: 8px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #7FB3D3 0%, #A8D5BA 100%);
            border-radius: 10px;
            border: 2px solid var(--sidebar-bg);
        }
        
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #6FA3C3 0%, #98C5AA 100%);
        }
        
        /* Firefox Scrollbar */
        .sidebar {
            scrollbar-width: thin;
            scrollbar-color: #7FB3D3 rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            padding: 1.5rem;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .sidebar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu-item {
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        
        .sidebar-menu-link {
            display: flex;
            align-items: center;
            padding: 1rem 1.5rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu-link:hover,
        .sidebar-menu-link.active {
            background: var(--sidebar-hover);
            color: white;
            padding-left: 2rem;
        }
        
        .sidebar-menu-link i {
            width: 24px;
            margin-right: 0.75rem;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
            min-height: 100vh;
            background: #F5F9FC;
        }
        
        .top-bar {
            background: white;
            padding: 1.25rem 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #7FB3D3;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .top-bar h4 {
            color: #2C3E50;
            font-weight: 700;
            margin: 0;
        }
        
        .top-bar .text-muted {
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid;
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .stat-card.primary { border-left-color: #7FB3D3; }
        .stat-card.success { border-left-color: #A8D5BA; }
        .stat-card.warning { border-left-color: #FFA500; }
        .stat-card.info { border-left-color: #17a2b8; }
        .stat-card.danger { border-left-color: #dc3545; }
        
        .logs-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            max-height: 600px;
            overflow-y: auto;
        }
        
        .log-item {
            padding: 1rem;
            border-bottom: 1px solid #E0E8ED;
            transition: background 0.2s ease;
        }
        
        .log-item:hover {
            background: #F5F9FC;
        }
        
        .log-item:last-child {
            border-bottom: none;
        }
        
        .log-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <div class="sidebar-header">
            <a href="../index.php" class="sidebar-brand">
                <i class="bi bi-shield-check me-2"></i>MindLink Admin
            </a>
        </div>
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="admin_dashboard.php" class="sidebar-menu-link active">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="admin_clients.php" class="sidebar-menu-link">
                    <i class="bi bi-people"></i>
                    <span>Clients</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="admin_counselors.php" class="sidebar-menu-link">
                    <i class="bi bi-briefcase"></i>
                    <span>Counselors</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="admin_institutions.php" class="sidebar-menu-link">
                    <i class="bi bi-building"></i>
                    <span>Institutions</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="admin_appointments.php" class="sidebar-menu-link">
                    <i class="bi bi-calendar-check"></i>
                    <span>Appointments</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="admin_subsidies.php" class="sidebar-menu-link">
                    <i class="bi bi-cash-stack"></i>
                    <span>Subsidy Applications</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="admin_logs.php" class="sidebar-menu-link">
                    <i class="bi bi-journal-text"></i>
                    <span>Activity Logs</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="admin_reports.php" class="sidebar-menu-link">
                    <i class="bi bi-graph-up"></i>
                    <span>Reports & Analytics</span>
                </a>
            </li>
            <li class="sidebar-menu-item" style="margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1);">
                <a href="#" onclick="confirmLogout()" class="sidebar-menu-link">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar / Header -->
        <div class="top-bar">
            <div class="d-flex align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold">Admin Dashboard</h4>
                    <p class="text-muted small mb-0">Welcome back, <?php echo htmlspecialchars($admin_name); ?>!</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary">
                    <i class="bi bi-shield-check me-1"></i>Administrator
                </span>
                <button class="btn btn-outline-secondary btn-sm" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="stat-card primary">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-people-fill text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0"><?php echo number_format($stats['total_clients']); ?></h3>
                            <p class="text-muted small mb-0">Total Clients</p>
                            <span class="badge bg-primary mt-1">+<?php echo $stats['recent_clients']; ?> this week</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card success">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-briefcase-fill text-success" style="font-size: 2.5rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0"><?php echo number_format($stats['total_counselors']); ?></h3>
                            <p class="text-muted small mb-0">Total Counselors</p>
                            <span class="badge bg-success mt-1">+<?php echo $stats['recent_counselors']; ?> this week</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card warning">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-building-fill text-warning" style="font-size: 2.5rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0"><?php echo number_format($stats['total_institutions']); ?></h3>
                            <p class="text-muted small mb-0">Institutions</p>
                            <span class="badge bg-warning mt-1">+<?php echo $stats['recent_institutions']; ?> this week</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="stat-card info">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-calendar-check-fill text-info" style="font-size: 2.5rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0"><?php echo number_format($stats['total_appointments']); ?></h3>
                            <p class="text-muted small mb-0">Appointments</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="stat-card danger">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-file-earmark-text-fill text-danger" style="font-size: 2.5rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0"><?php echo number_format($stats['total_subsidy_applications']); ?></h3>
                            <p class="text-muted small mb-0">Subsidy Applications</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="stat-card primary">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="bi bi-journal-text text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="mb-0"><?php echo number_format($stats['total_logs']); ?></h3>
                            <p class="text-muted small mb-0">Activity Logs</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Logs -->
        <div class="logs-container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-clock-history me-2"></i>Recent Activity Logs
                </h5>
                <a href="admin_logs.php" class="btn btn-sm btn-outline-primary">View All Logs</a>
            </div>
            
            <?php if (empty($recent_logs)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">No activity logs yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($recent_logs as $log): ?>
                    <div class="log-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    <span class="log-badge bg-<?php 
                                        echo $log['user_type'] === 'admin' ? 'danger' : 
                                            ($log['user_type'] === 'counselor' ? 'success' : 
                                            ($log['user_type'] === 'lgu' ? 'warning' : 'primary')); 
                                    ?> text-white me-2">
                                        <?php echo strtoupper($log['user_type']); ?>
                                    </span>
                                    <strong><?php echo htmlspecialchars($log['action']); ?></strong>
                                </div>
                                <p class="text-muted small mb-1"><?php echo htmlspecialchars($log['description']); ?></p>
                                <div class="d-flex gap-3 text-muted" style="font-size: 0.75rem;">
                                    <span><i class="bi bi-clock me-1"></i><?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?></span>
                                    <?php if ($log['ip_address']): ?>
                                        <span><i class="bi bi-globe me-1"></i><?php echo htmlspecialchars($log['ip_address']); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
        
        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: 'Are you sure you want to logout?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, logout',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '../php/logout.php';
                }
            });
        }
    </script>
</body>
</html>

