<?php
/**
 * LGU Transaction History
 */

require_once '../php/config.php';

if (!isset($_SESSION['lgu_id']) || $_SESSION['user_type'] !== 'lgu') {
    header("Location: lgu_login.php");
    exit();
}

$lgu_id = $_SESSION['lgu_id'];

try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM lgu_transactions WHERE lgu_id = ? ORDER BY created_at DESC");
    $stmt->execute([$lgu_id]);
    $transactions = $stmt->fetchAll();
} catch (PDOException $e) {
    $transactions = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - LGU Dashboard</title>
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
            <h2 class="dashboard-title mb-4">Transaction History</h2>

            <?php if (empty($transactions)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">No transactions yet.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Type</th>
                                        <th>Amount</th>
                                        <th>Payment Method</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transactions as $txn): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y H:i', strtotime($txn['created_at'])); ?></td>
                                            <td>
                                                <?php if ($txn['transaction_type'] === 'cash_in'): ?>
                                                    <span class="badge bg-success">Cash In</span>
                                                <?php else: ?>
                                                    <span class="badge bg-primary">Subsidy Payment</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="fw-bold">₱<?php echo number_format($txn['amount'], 2); ?></td>
                                            <td><?php echo htmlspecialchars($txn['payment_method'] ?? 'N/A'); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $txn['status'] === 'completed' ? 'success' : ($txn['status'] === 'pending' ? 'warning' : 'danger'); ?>">
                                                    <?php echo ucfirst($txn['status']); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</body>
</html>

