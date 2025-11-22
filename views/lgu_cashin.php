<?php
/**
 * LGU Cash-In Page
 * For LGUs to add funds to their account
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

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = trim($_POST['amount'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? '');
    $payment_reference = trim($_POST['payment_reference'] ?? '');
    
    if (empty($amount) || empty($payment_method)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!is_numeric($amount) || $amount <= 0) {
        $error_message = 'Please enter a valid amount.';
    } else {
        try {
            $conn = getDBConnection();
            $conn->beginTransaction();
            
            // Insert transaction
            $stmt = $conn->prepare("INSERT INTO lgu_transactions (lgu_id, transaction_type, amount, payment_method, payment_reference, status) VALUES (?, 'cash_in', ?, ?, ?, 'completed')");
            $stmt->execute([$lgu_id, $amount, $payment_method, $payment_reference]);
            
            // Update LGU balance
            $stmt = $conn->prepare("UPDATE lgu_organizations SET balance = balance + ? WHERE id = ?");
            $stmt->execute([$amount, $lgu_id]);
            
            // Log cash-in
            logCashIn($lgu_id, $amount);
            
            $conn->commit();
            $success_message = 'Funds added successfully! Your balance has been updated.';
            $_POST = [];
            
        } catch (PDOException $e) {
            if ($conn->inTransaction()) {
                $conn->rollBack();
            }
            $error_message = 'Failed to process cash-in. Please try again.';
            error_log("LGU Cash-In Error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cash In - LGU Dashboard</title>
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
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h3 class="fw-bold mb-4">
                                <i class="bi bi-cash-coin text-success me-2"></i>Cash In Funds
                            </h3>

                            <?php if ($error_message): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                            <?php endif; ?>

                            <?php if ($success_message): ?>
                                <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
                            <?php endif; ?>

                            <form method="POST" action="">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Amount (PHP) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="amount" name="amount" required 
                                           min="1" step="0.01" placeholder="0.00" value="<?php echo htmlspecialchars($_POST['amount'] ?? ''); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                                    <select class="form-select" id="payment_method" name="payment_method" required>
                                        <option value="">Select Payment Method</option>
                                        <option value="gcash">GCash</option>
                                        <option value="paymaya">PayMaya</option>
                                        <option value="bank_transfer">Bank Transfer</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="payment_reference" class="form-label">Payment Reference Number</label>
                                    <input type="text" class="form-control" id="payment_reference" name="payment_reference"
                                           placeholder="Transaction reference number" value="<?php echo htmlspecialchars($_POST['payment_reference'] ?? ''); ?>">
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bi bi-check-circle me-2"></i>Add Funds
                                    </button>
                                    <a href="lgu_dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>

