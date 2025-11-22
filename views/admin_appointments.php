<?php
/**
 * Admin Appointments Management
 */

require_once '../php/config.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: client_login.php");
    exit();
}

// Get all appointments
try {
    $conn = getDBConnection();
    $stmt = $conn->query("SELECT a.*, c.name as client_name, co.name as counselor_name 
                          FROM appointments a 
                          LEFT JOIN clients c ON a.client_id = c.id 
                          LEFT JOIN counselors co ON a.counselor_id = co.id 
                          ORDER BY a.appointment_date DESC");
    $appointments = $stmt->fetchAll();
} catch (PDOException $e) {
    $appointments = [];
    error_log("Admin Appointments Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Admin Dashboard</title>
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
            <h4 class="mb-0 fw-bold">Appointments Management</h4>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Counselor</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($appointments)): ?>
                                <tr><td colspan="6" class="text-center py-5 text-muted">No appointments found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($appointments as $apt): ?>
                                    <tr>
                                        <td>#<?php echo $apt['id']; ?></td>
                                        <td><?php echo htmlspecialchars($apt['client_name'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($apt['counselor_name'] ?? 'N/A'); ?></td>
                                        <td><?php echo date('M d, Y H:i', strtotime($apt['appointment_date'])); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo ($apt['status'] ?? 'pending') === 'confirmed' ? 'success' : 
                                                    (($apt['status'] ?? 'pending') === 'cancelled' ? 'danger' : 'warning'); 
                                            ?>">
                                                <?php echo ucfirst($apt['status'] ?? 'pending'); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($apt['created_at'])); ?></td>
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

