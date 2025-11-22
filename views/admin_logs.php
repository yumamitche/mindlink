<?php
/**
 * Admin Activity Logs Page
 * View all system activity logs
 */

require_once '../php/config.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: client_login.php");
    exit();
}

// Get filter parameters
$filter_type = $_GET['user_type'] ?? 'all';
$filter_action = $_GET['action'] ?? '';
$date_from = $_GET['date_from'] ?? '';
$date_to = $_GET['date_to'] ?? '';

// Build query
try {
    $conn = getDBConnection();
    
    $query = "SELECT * FROM activity_logs WHERE 1=1";
    $params = [];
    
    if ($filter_type !== 'all') {
        $query .= " AND user_type = ?";
        $params[] = $filter_type;
    }
    
    if (!empty($filter_action)) {
        $query .= " AND action LIKE ?";
        $params[] = "%$filter_action%";
    }
    
    if (!empty($date_from)) {
        $query .= " AND DATE(created_at) >= ?";
        $params[] = $date_from;
    }
    
    if (!empty($date_to)) {
        $query .= " AND DATE(created_at) <= ?";
        $params[] = $date_to;
    }
    
    $query .= " ORDER BY created_at DESC LIMIT 500";
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $logs = $stmt->fetchAll();
    
    // Get statistics
    $stmt = $conn->query("SELECT user_type, COUNT(*) as count FROM activity_logs GROUP BY user_type");
    $type_stats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
} catch (PDOException $e) {
    $logs = [];
    $type_stats = [];
    error_log("Admin Logs Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: #2C3E50;
            --sidebar-hover: #34495E;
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
            padding: 1rem 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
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
                <a href="admin_dashboard.php" class="sidebar-menu-link">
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
                <a href="admin_logs.php" class="sidebar-menu-link active">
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
        <div class="top-bar">
            <h4 class="mb-0 fw-bold">Activity Logs</h4>
        </div>

        <!-- Filters -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">User Type</label>
                        <select name="user_type" class="form-select">
                            <option value="all" <?php echo $filter_type === 'all' ? 'selected' : ''; ?>>All Types</option>
                            <option value="client" <?php echo $filter_type === 'client' ? 'selected' : ''; ?>>Clients</option>
                            <option value="counselor" <?php echo $filter_type === 'counselor' ? 'selected' : ''; ?>>Counselors</option>
                            <option value="lgu" <?php echo $filter_type === 'lgu' ? 'selected' : ''; ?>>Institutions</option>
                            <option value="admin" <?php echo $filter_type === 'admin' ? 'selected' : ''; ?>>Admins</option>
                            <option value="system" <?php echo $filter_type === 'system' ? 'selected' : ''; ?>>System</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Action</label>
                        <input type="text" name="action" class="form-control" placeholder="Search action..." value="<?php echo htmlspecialchars($filter_action); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">From Date</label>
                        <input type="date" name="date_from" class="form-control" value="<?php echo htmlspecialchars($date_from); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">To Date</label>
                        <input type="date" name="date_to" class="form-control" value="<?php echo htmlspecialchars($date_to); ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="admin_logs.php" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row g-3 mb-4">
            <?php foreach (['client' => 'primary', 'counselor' => 'success', 'lgu' => 'warning', 'admin' => 'danger', 'system' => 'info'] as $type => $color): ?>
                <div class="col-md-2">
                    <div class="card border-0 shadow-sm text-center">
                        <div class="card-body">
                            <h4 class="text-<?php echo $color; ?>"><?php echo number_format($type_stats[$type] ?? 0); ?></h4>
                            <p class="text-muted small mb-0"><?php echo ucfirst($type); ?> Logs</p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Logs Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date & Time</th>
                                <th>User Type</th>
                                <th>User ID</th>
                                <th>Action</th>
                                <th>Description</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                                        <p class="text-muted mt-3">No logs found.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td><?php echo date('M d, Y H:i:s', strtotime($log['created_at'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $log['user_type'] === 'admin' ? 'danger' : 
                                                    ($log['user_type'] === 'counselor' ? 'success' : 
                                                    ($log['user_type'] === 'lgu' ? 'warning' : 
                                                    ($log['user_type'] === 'system' ? 'info' : 'primary'))); 
                                            ?>">
                                                <?php echo strtoupper($log['user_type']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $log['user_id'] ? '#' . $log['user_id'] : 'N/A'; ?></td>
                                        <td><code><?php echo htmlspecialchars($log['action']); ?></code></td>
                                        <td><?php echo htmlspecialchars($log['description']); ?></td>
                                        <td><small class="text-muted"><?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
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

