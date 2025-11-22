<?php
/**
 * LGU Applications Review Page
 * For LGUs to review and approve/reject subsidy applications
 */

require_once '../php/config.php';
require_once '../php/admin_helper.php';

if (!isset($_SESSION['lgu_id']) || $_SESSION['user_type'] !== 'lgu') {
    header("Location: lgu_login.php");
    exit();
}

$lgu_id = $_SESSION['lgu_id'];
$success_message = '';
$error_message = '';

// Handle application review
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $application_id = $_POST['application_id'] ?? 0;
    $action = $_POST['action']; // 'approve' or 'reject'
    $notes = trim($_POST['notes'] ?? '');
    $subsidy_amount = $action === 'approve' ? ($_POST['subsidy_amount'] ?? 0) : 0;
    
    try {
        $conn = getDBConnection();
        $conn->beginTransaction();
        
        if ($action === 'approve') {
            // Check balance
            $stmt = $conn->prepare("SELECT balance FROM lgu_organizations WHERE id = ?");
            $stmt->execute([$lgu_id]);
            $balance = $stmt->fetch()['balance'] ?? 0;
            
            if ($balance < $subsidy_amount) {
                throw new Exception('Insufficient balance. Please cash in more funds.');
            }
            
            // Update application
            $stmt = $conn->prepare("UPDATE lgu_applications SET status = 'approved', reviewed_by = ?, reviewed_at = NOW(), notes = ?, subsidy_amount = ?, lgu_id = ? WHERE id = ?");
            $stmt->execute([$lgu_id, $notes, $subsidy_amount, $lgu_id, $application_id]);
            
            // Deduct from balance
            $stmt = $conn->prepare("UPDATE lgu_organizations SET balance = balance - ? WHERE id = ?");
            $stmt->execute([$subsidy_amount, $lgu_id]);
            
            // Record transaction
            $stmt = $conn->prepare("INSERT INTO lgu_transactions (lgu_id, transaction_type, amount, status, notes) VALUES (?, 'subsidy_payment', ?, 'completed', ?)");
            $stmt->execute([$lgu_id, $subsidy_amount, "Subsidy payment for application #$application_id"]);
            
            // Log subsidy review
            logSubsidyReview($application_id, $lgu_id, 'approved', $subsidy_amount);
            
            $success_message = 'Application approved successfully!';
        } else {
            // Reject application
            $stmt = $conn->prepare("UPDATE lgu_applications SET status = 'rejected', reviewed_by = ?, reviewed_at = NOW(), notes = ? WHERE id = ?");
            $stmt->execute([$lgu_id, $notes, $application_id]);
            
            // Log subsidy review
            logSubsidyReview($application_id, $lgu_id, 'rejected', 0);
            
            $success_message = 'Application rejected.';
        }
        
        $conn->commit();
    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        $error_message = $e->getMessage();
        error_log("LGU Application Review Error: " . $e->getMessage());
    }
}

// Get applications
try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM lgu_applications WHERE status = 'pending' ORDER BY applied_at DESC");
    $stmt->execute();
    $applications = $stmt->fetchAll();
} catch (PDOException $e) {
    $applications = [];
    error_log("LGU Applications Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Applications - LGU Dashboard</title>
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
            <h2 class="dashboard-title mb-4">Review Subsidy Applications</h2>

            <?php if ($error_message): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
            <?php endif; ?>

            <?php if (empty($applications)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">No pending applications at the moment.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($applications as $app): ?>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <h5 class="fw-bold mb-3"><?php echo htmlspecialchars($app['full_name']); ?></h5>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($app['email']); ?></p>
                                    <p><strong>Contact:</strong> <?php echo htmlspecialchars($app['contact']); ?></p>
                                    <p><strong>Location:</strong> <?php echo htmlspecialchars($app['barangay'] . ', ' . $app['city']); ?></p>
                                    <?php if ($app['monthly_income']): ?>
                                        <p><strong>Monthly Income:</strong> ₱<?php echo number_format($app['monthly_income'], 2); ?></p>
                                    <?php endif; ?>
                                    <?php if ($app['household_size']): ?>
                                        <p><strong>Household Size:</strong> <?php echo htmlspecialchars($app['household_size']); ?></p>
                                    <?php endif; ?>
                                    <?php if ($app['reason']): ?>
                                        <p><strong>Reason:</strong> <?php echo htmlspecialchars($app['reason']); ?></p>
                                    <?php endif; ?>
                                    <p class="text-muted small">Applied: <?php echo date('M d, Y', strtotime($app['applied_at'])); ?></p>
                                    
                                    <hr>
                                    
                                    <form method="POST" action="" class="mt-3">
                                        <input type="hidden" name="application_id" value="<?php echo $app['id']; ?>">
                                        <div class="mb-3">
                                            <label for="subsidy_amount_<?php echo $app['id']; ?>" class="form-label">Subsidy Amount (PHP)</label>
                                            <input type="number" class="form-control" name="subsidy_amount" id="subsidy_amount_<?php echo $app['id']; ?>" 
                                                   min="0" step="0.01" value="5000.00" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="notes_<?php echo $app['id']; ?>" class="form-label">Notes</label>
                                            <textarea class="form-control" name="notes" id="notes_<?php echo $app['id']; ?>" rows="2"></textarea>
                                        </div>
                                        <div class="d-grid gap-2">
                                            <button type="submit" name="action" value="approve" class="btn btn-success">
                                                <i class="bi bi-check-circle me-2"></i>Approve
                                            </button>
                                            <button type="submit" name="action" value="reject" class="btn btn-danger">
                                                <i class="bi bi-x-circle me-2"></i>Reject
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</body>
</html>

