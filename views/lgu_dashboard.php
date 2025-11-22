<?php
/**
 * LGU Dashboard
 * For LGU organizations to manage subsidies and applications
 */

require_once '../php/config.php';

if (!isset($_SESSION['lgu_id']) || $_SESSION['user_type'] !== 'lgu') {
    header("Location: lgu_login.php");
    exit();
}

$lgu_id = $_SESSION['lgu_id'];
$lgu_name = $_SESSION['lgu_name'] ?? 'LGU';

// Get LGU balance and stats
try {
    $conn = getDBConnection();
    
    // Get balance
    $stmt = $conn->prepare("SELECT balance FROM lgu_organizations WHERE id = ?");
    $stmt->execute([$lgu_id]);
    $lgu_data = $stmt->fetch();
    $balance = $lgu_data['balance'] ?? 0.00;
    
    // Get pending applications count
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM lgu_applications WHERE status = 'pending'");
    $stmt->execute();
    $pending_count = $stmt->fetch()['count'] ?? 0;
    
    // Get approved applications count
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM lgu_applications WHERE status = 'approved' AND lgu_id = ?");
    $stmt->execute([$lgu_id]);
    $approved_count = $stmt->fetch()['count'] ?? 0;
    
    // Get total transactions
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM lgu_transactions WHERE lgu_id = ?");
    $stmt->execute([$lgu_id]);
    $transactions_count = $stmt->fetch()['count'] ?? 0;
    
} catch (PDOException $e) {
    $balance = 0.00;
    $pending_count = 0;
    $approved_count = 0;
    $transactions_count = 0;
    error_log("LGU Dashboard Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LGU Dashboard - MindLink</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-left: 4px solid #FFA500;
        }
        
        .balance-card {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 6px 20px rgba(255, 165, 0, 0.3);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">MindLink</a>
            <div class="navbar-nav ms-auto align-items-center">
                <span class="nav-link">Welcome, <?php echo htmlspecialchars($lgu_name); ?>!</span>
                <button onclick="confirmLogout()" class="btn btn-outline-danger btn-sm ms-2">Logout</button>
            </div>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h2 class="dashboard-title mb-4">LGU Dashboard</h2>
            
            <!-- Balance Card -->
            <div class="balance-card mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-1 opacity-75">Available Balance</p>
                        <h1 class="mb-0 fw-bold">₱<?php echo number_format($balance, 2); ?></h1>
                    </div>
                    <div>
                        <i class="bi bi-wallet2" style="font-size: 3rem; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-clock-history text-warning" style="font-size: 2.5rem;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?php echo $pending_count; ?></h3>
                                <p class="text-muted mb-0">Pending Applications</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?php echo $approved_count; ?></h3>
                                <p class="text-muted mb-0">Approved Applications</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stats-card">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-receipt text-primary" style="font-size: 2.5rem;"></i>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h3 class="mb-0"><?php echo $transactions_count; ?></h3>
                                <p class="text-muted mb-0">Total Transactions</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Cards -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-cash-coin text-success" style="font-size: 2.5rem;"></i>
                                <h4 class="mb-0 ms-3">Cash In Funds</h4>
                            </div>
                            <p class="text-muted">Add funds to your LGU account to subsidize client applications.</p>
                            <a href="lgu_cashin.php" class="btn btn-success">
                                <i class="bi bi-plus-circle me-2"></i>Cash In Now
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-file-earmark-check text-primary" style="font-size: 2.5rem;"></i>
                                <h4 class="mb-0 ms-3">Review Applications</h4>
                            </div>
                            <p class="text-muted">View and approve/reject subsidy applications from clients.</p>
                            <a href="lgu_applications.php" class="btn btn-primary">
                                <i class="bi bi-list-check me-2"></i>View Applications
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-receipt-cutoff text-info" style="font-size: 2.5rem;"></i>
                                <h4 class="mb-0 ms-3">Transaction History</h4>
                            </div>
                            <p class="text-muted">View all your cash-in and subsidy payment transactions.</p>
                            <a href="lgu_transactions.php" class="btn btn-info text-white">
                                <i class="bi bi-clock-history me-2"></i>View History
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-graph-up text-warning" style="font-size: 2.5rem;"></i>
                                <h4 class="mb-0 ms-3">Reports & Analytics</h4>
                            </div>
                            <p class="text-muted">View statistics and reports about your subsidy program.</p>
                            <a href="lgu_reports.php" class="btn btn-warning">
                                <i class="bi bi-bar-chart me-2"></i>View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to logout from your LGU account?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#FFA500',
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

