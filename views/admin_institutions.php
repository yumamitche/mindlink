<?php
/**
 * Admin Institutions Management
 */

require_once '../php/config.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: client_login.php");
    exit();
}

// Get all institutions
try {
    $conn = getDBConnection();
    $stmt = $conn->query("SELECT * FROM lgu_organizations ORDER BY created_at DESC");
    $institutions = $stmt->fetchAll();
} catch (PDOException $e) {
    $institutions = [];
    error_log("Admin Institutions Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Institutions - Admin Dashboard</title>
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
            border-left: 4px solid #FFA500;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .top-bar h4 {
            color: #2C3E50;
            font-weight: 700;
            margin: 0;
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
        
        .btn-action {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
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
                    <h4 class="mb-0 fw-bold">Institutions Management</h4>
                    <p class="text-muted small mb-0">Manage institution accounts and status</p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning">
                    <i class="bi bi-building me-1"></i><?php echo count($institutions); ?> Total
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
                                <th>Organization Name</th>
                                <th>City</th>
                                <th>Province</th>
                                <th>Contact Person</th>
                                <th>Email</th>
                                <th>Balance</th>
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($institutions)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2 mb-0">No institutions registered yet.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($institutions as $inst): 
                                    $status = $inst['status'] ?? 'pending';
                                ?>
                                    <tr data-institution-id="<?php echo $inst['id']; ?>">
                                        <td><strong>#<?php echo $inst['id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($inst['organization_name']); ?></td>
                                        <td><?php echo htmlspecialchars($inst['city']); ?></td>
                                        <td><?php echo htmlspecialchars($inst['province']); ?></td>
                                        <td><?php echo htmlspecialchars($inst['contact_person']); ?></td>
                                        <td><?php echo htmlspecialchars($inst['email']); ?></td>
                                        <td><strong>₱<?php echo number_format($inst['balance'] ?? 0, 2); ?></strong></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $status === 'active' ? 'success' : 
                                                    ($status === 'suspended' ? 'danger' : 'warning'); 
                                            ?>">
                                                <?php echo ucfirst($status); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($inst['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <?php if ($status === 'pending' || $status === 'suspended'): ?>
                                                    <button class="btn btn-success btn-sm btn-action" 
                                                            onclick="updateInstitutionStatus(<?php echo $inst['id']; ?>, 'activate')"
                                                            title="Activate Institution">
                                                        <i class="bi bi-check-circle"></i> Activate
                                                    </button>
                                                <?php endif; ?>
                                                
                                                <?php if ($status === 'pending' || $status === 'active'): ?>
                                                    <button class="btn btn-danger btn-sm btn-action" 
                                                            onclick="updateInstitutionStatus(<?php echo $inst['id']; ?>, 'suspend')"
                                                            title="Suspend Institution">
                                                        <i class="bi bi-pause-circle"></i> Suspend
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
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
        
        function updateInstitutionStatus(institutionId, action) {
            const actionText = action === 'activate' ? 'activate' : 'suspend';
            const actionTitle = action === 'activate' ? 'Activate' : 'Suspend';
            
            Swal.fire({
                title: `${actionTitle} Institution?`,
                text: `Are you sure you want to ${actionText} this institution account?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: action === 'activate' ? '#28a745' : '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: `Yes, ${actionTitle}`,
                cancelButtonText: 'Cancel',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch('../php/update_institution_status.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `institution_id=${institutionId}&action=${action}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (!data.success) {
                            throw new Error(data.error || 'Failed to update status');
                        }
                        return data;
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error.message}`);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: result.value.message,
                        confirmButtonColor: '#FFA500'
                    }).then(() => {
                        location.reload();
                    });
                }
            });
        }
    </script>
</body>
</html>

