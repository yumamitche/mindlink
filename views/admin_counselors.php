<?php
/**
 * Admin Counselors Management
 * Manage counselor accounts with status updates
 */

session_start();
require_once '../php/config.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: client_login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'] ?? 'Admin';

// Get all counselors
try {
    $conn = getDBConnection();
    
    // Check if account_status column exists, if not add it
    try {
        $conn->exec("ALTER TABLE counselors ADD COLUMN account_status ENUM('pending', 'active', 'rejected') DEFAULT 'pending' AFTER status");
    } catch (PDOException $e) {
        // Column might already exist, ignore error
        if (strpos($e->getMessage(), 'Duplicate column name') === false) {
            error_log("Error checking account_status column: " . $e->getMessage());
        }
    }
    
    $stmt = $conn->query("SELECT * FROM counselors ORDER BY created_at DESC");
    $counselors = $stmt->fetchAll();
} catch (PDOException $e) {
    $counselors = [];
    error_log("Admin Counselors Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Counselors - Admin Dashboard</title>
    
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
            background: #F5F9FC;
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
            border-left: 4px solid #A8D5BA;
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
        
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background: #F5F9FC;
        }
        
        .table thead th {
            border-bottom: 2px solid #E0E8ED;
            font-weight: 600;
            color: #2C3E50;
            padding: 1rem;
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .table tbody tr:hover {
            background: #F5F9FC;
        }
        
        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 600;
            font-size: 0.75rem;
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
                padding: 1rem;
            }
            
            .top-bar {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    
    <div class="main-content">
        <!-- Top Bar / Header -->
        <div class="top-bar">
            <div class="d-flex align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold">Counselors Management</h4>
                    <p class="text-muted small mb-0">Manage counselor accounts and subscriptions</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-success">
                    <i class="bi bi-briefcase me-1"></i><?php echo count($counselors); ?> Total
                </span>
                <button class="btn btn-outline-secondary btn-sm" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Specialization</th>
                                <th>PRC License</th>
                                <th>Subscription Status</th>
                                <th>Registered</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($counselors)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2 mb-0">No counselors registered yet.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($counselors as $counselor): 
                                    $subscription_status = $counselor['subscription_status'] ?? 'free';
                                ?>
                                    <tr>
                                        <td><strong>#<?php echo $counselor['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($counselor['name']); ?></td>
                                        <td><?php echo htmlspecialchars($counselor['email']); ?></td>
                                        <td><?php echo htmlspecialchars($counselor['specialization'] ?? 'N/A'); ?></td>
                                        <td><code><?php echo htmlspecialchars($counselor['prc_license']); ?></code></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $subscription_status === 'subscribed' ? 'primary' : 
                                                    ($subscription_status === 'expired' ? 'secondary' : 'info'); 
                                            ?>">
                                                <?php echo ucfirst($subscription_status); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($counselor['created_at'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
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
    </script>
</body>
</html>
