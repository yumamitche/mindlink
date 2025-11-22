<?php
/**
 * Admin Subsidy Applications Management
 */

require_once '../php/config.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: client_login.php");
    exit();
}

// Get all subsidy applications
try {
    $conn = getDBConnection();
    $stmt = $conn->query("SELECT la.*, c.name as client_name, lgu.organization_name 
                          FROM lgu_applications la 
                          LEFT JOIN clients c ON la.client_id = c.id 
                          LEFT JOIN lgu_organizations lgu ON la.lgu_id = lgu.id 
                          ORDER BY la.applied_at DESC");
    $applications = $stmt->fetchAll();
} catch (PDOException $e) {
    $applications = [];
    error_log("Admin Subsidies Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subsidy Applications - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        :root { --sidebar-width: 260px; --sidebar-bg: #2C3E50; --sidebar-hover: #34495E; }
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
        .sidebar-header { padding: 1.5rem; background: rgba(0,0,0,0.2); border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-brand { font-size: 1.5rem; font-weight: 700; color: white; text-decoration: none; }
        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu-item { border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar-menu-link { display: flex; align-items: center; padding: 1rem 1.5rem; color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s ease; }
        .sidebar-menu-link:hover, .sidebar-menu-link.active { background: var(--sidebar-hover); color: white; padding-left: 2rem; }
        .sidebar-menu-link i { width: 24px; margin-right: 0.75rem; }
        .main-content { margin-left: var(--sidebar-width); padding: 2rem; min-height: 100vh; background: #F5F9FC; }
        .top-bar { background: white; padding: 1rem 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 2rem; }
    </style>
</head>
<body>
    <?php include 'admin_sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h4 class="mb-0 fw-bold">Subsidy Applications Management</h4>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Applicant</th>
                                <th>Email</th>
                                <th>City</th>
                                <th>Institution</th>
                                <th>Subsidy Amount</th>
                                <th>Status</th>
                                <th>Applied</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($applications)): ?>
                                <tr><td colspan="8" class="text-center py-5 text-muted">No subsidy applications found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td>#<?php echo $app['id']; ?></td>
                                        <td><?php echo htmlspecialchars($app['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($app['email']); ?></td>
                                        <td><?php echo htmlspecialchars($app['city']); ?></td>
                                        <td><?php echo htmlspecialchars($app['organization_name'] ?? 'N/A'); ?></td>
                                        <td>₱<?php echo number_format($app['subsidy_amount'] ?? 0, 2); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo ($app['status'] ?? 'pending') === 'approved' ? 'success' : 
                                                    (($app['status'] ?? 'pending') === 'rejected' ? 'danger' : 'warning'); 
                                            ?>">
                                                <?php echo ucfirst($app['status'] ?? 'pending'); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($app['applied_at'])); ?></td>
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
</body>
</html>

