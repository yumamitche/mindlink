<?php
/**
 * LGU Reports & Analytics
 */

require_once '../php/config.php';

if (!isset($_SESSION['lgu_id']) || $_SESSION['user_type'] !== 'lgu') {
    header("Location: lgu_login.php");
    exit();
}

$lgu_id = $_SESSION['lgu_id'];

try {
    $conn = getDBConnection();
    
    // Get statistics
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM lgu_applications WHERE lgu_id = ?");
    $stmt->execute([$lgu_id]);
    $total_apps = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM lgu_applications WHERE lgu_id = ? AND status = 'approved'");
    $stmt->execute([$lgu_id]);
    $approved_apps = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $conn->prepare("SELECT SUM(subsidy_amount) as total FROM lgu_applications WHERE lgu_id = ? AND status = 'approved'");
    $stmt->execute([$lgu_id]);
    $total_subsidies = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $conn->prepare("SELECT SUM(amount) as total FROM lgu_transactions WHERE lgu_id = ? AND transaction_type = 'cash_in' AND status = 'completed'");
    $stmt->execute([$lgu_id]);
    $total_cashin = $stmt->fetch()['total'] ?? 0;
    
} catch (PDOException $e) {
    $total_apps = 0;
    $approved_apps = 0;
    $total_subsidies = 0;
    $total_cashin = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - LGU Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">MindLink</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="lgu_dashboard.php">Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <h2 class="dashboard-title mb-4">Reports & Analytics</h2>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-file-earmark-text text-primary" style="font-size: 2.5rem;"></i>
                            <h3 class="mt-3"><?php echo $total_apps; ?></h3>
                            <p class="text-muted mb-0">Total Applications</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                            <h3 class="mt-3"><?php echo $approved_apps; ?></h3>
                            <p class="text-muted mb-0">Approved</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-cash-stack text-warning" style="font-size: 2.5rem;"></i>
                            <h3 class="mt-3">₱<?php echo number_format($total_subsidies, 2); ?></h3>
                            <p class="text-muted mb-0">Total Subsidies Paid</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-wallet2 text-info" style="font-size: 2.5rem;"></i>
                            <h3 class="mt-3">₱<?php echo number_format($total_cashin, 2); ?></h3>
                            <p class="text-muted mb-0">Total Cash In</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-3">Program Summary</h4>
                    <p class="text-muted">This is a prototype report page. In production, this would include detailed analytics, charts, and exportable reports.</p>
                </div>
            </div>
        </div>
    </section>
</body>
</html>

