<?php
/**
 * Payment Gateway Prototype Page
 * Minimalist and realistic payment interface
 */

require_once '../php/config.php';

if (!isset($_SESSION['counselor_id']) || $_SESSION['user_type'] !== 'counselor') {
    header("Location: counselor_login.php");
    exit();
}

$counselor_id = $_SESSION['counselor_id'];
$plan_type = $_GET['plan'] ?? '';
$payment_method = $_GET['method'] ?? '';

// Validate inputs
$valid_plans = ['monthly', 'quarterly', 'yearly'];
$valid_methods = ['gcash', 'paymaya', 'bank_transfer'];

if (!in_array($plan_type, $valid_plans) || !in_array($payment_method, $valid_methods)) {
    header("Location: subscription.php");
    exit();
}

// Get plan details
$plan_details = [
    'monthly' => ['name' => 'Monthly Plan', 'amount' => 999.00, 'period' => '1 month'],
    'quarterly' => ['name' => 'Quarterly Plan', 'amount' => 2499.00, 'period' => '3 months'],
    'yearly' => ['name' => 'Yearly Plan', 'amount' => 8999.00, 'period' => '12 months']
];

$plan = $plan_details[$plan_type];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - MindLink</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        .payment-container {
            max-width: 600px;
            margin: 2rem auto;
        }
        .payment-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        .order-summary {
            background: #F5F9FC;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            color: #5A6C7D;
        }
        .summary-row.total {
            border-top: 2px solid #E0E8ED;
            margin-top: 1rem;
            padding-top: 1rem;
            font-weight: 700;
            font-size: 1.2rem;
            color: #2C3E50;
        }
        .payment-details {
            background: #F5F9FC;
            padding: 1.5rem;
            border-radius: 10px;
            margin: 1.5rem 0;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            margin: 0.75rem 0;
            border: 1px solid #E0E8ED;
        }
        .detail-label {
            font-weight: 600;
            color: #2C3E50;
        }
        .detail-value {
            color: #5A6C7D;
            font-family: 'Courier New', monospace;
            font-size: 1.1rem;
        }
        .copy-btn {
            background: #7FB3D3;
            color: white;
            border: none;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            margin-left: 0.5rem;
            transition: background 0.3s;
        }
        .copy-btn:hover {
            background: #6BA3C3;
        }
        .qr-container {
            text-align: center;
            margin: 2rem 0;
        }
        .qr-placeholder {
            width: 200px;
            height: 200px;
            background: #E0E8ED;
            border: 2px dashed #7FB3D3;
            border-radius: 10px;
            margin: 1rem auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5A6C7D;
        }
        .instructions {
            background: #FFF5E6;
            border-left: 4px solid #FFA500;
            padding: 1rem;
            border-radius: 5px;
            margin: 1.5rem 0;
        }
        .instructions ol {
            margin: 0.5rem 0;
            padding-left: 1.5rem;
            color: #2C3E50;
        }
        .instructions li {
            margin: 0.5rem 0;
            font-size: 0.9rem;
        }
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .loading-overlay.active {
            display: flex;
        }
        .loading-spinner {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            min-width: 200px;
        }
        .spinner {
            border: 4px solid #E0E8ED;
            border-top: 4px solid #7FB3D3;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .bank-accounts {
            display: grid;
            gap: 1rem;
            margin: 1rem 0;
        }
        .bank-account {
            background: white;
            padding: 1rem;
            border-radius: 8px;
            border: 1px solid #E0E8ED;
        }
        .bank-name {
            font-weight: 600;
            color: #2C3E50;
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="../index.php"><h1>MindLink</h1></a>
            </div>
            <div class="nav-links">
                <a href="subscription.php">Back</a>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['counselor_name'] ?? 'Counselor'); ?>!</span>
            </div>
        </div>
    </nav>

    <section class="dashboard">
        <div class="container">
            <div class="payment-container">
                <div class="payment-card">
                    <h2 style="margin-top: 0; color: #2C3E50; text-align: center;">Complete Payment</h2>
                    
                    <div class="order-summary">
                        <div class="summary-row">
                            <span>Plan:</span>
                            <span><?php echo htmlspecialchars($plan['name']); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Period:</span>
                            <span><?php echo htmlspecialchars($plan['period']); ?></span>
                        </div>
                        <div class="summary-row total">
                            <span>Total Amount:</span>
                            <span>₱<?php echo number_format($plan['amount'], 2); ?></span>
                        </div>
                    </div>

                    <div class="payment-details">
                        <h3 style="margin-top: 0; color: #2C3E50; margin-bottom: 1rem;">
                            <?php if ($payment_method === 'gcash'): ?>
                                💙 GCash Payment Details
                            <?php elseif ($payment_method === 'paymaya'): ?>
                                💜 PayMaya Payment Details
                            <?php else: ?>
                                🏦 Bank Transfer Details
                            <?php endif; ?>
                        </h3>

                        <?php if ($payment_method === 'gcash'): ?>
                            <div class="detail-item">
                                <div>
                                    <div class="detail-label">GCash Number</div>
                                </div>
                                <div style="display: flex; align-items: center;">
                                    <span class="detail-value">0917 123 4567</span>
                                    <button class="copy-btn" onclick="copyToClipboard('09171234567', 'GCash number')">Copy</button>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div>
                                    <div class="detail-label">Account Name</div>
                                </div>
                                <div style="display: flex; align-items: center;">
                                    <span class="detail-value">MindLink Inc.</span>
                                    <button class="copy-btn" onclick="copyToClipboard('MindLink Inc.', 'Account name')">Copy</button>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div>
                                    <div class="detail-label">Amount</div>
                                </div>
                                <span class="detail-value" style="color: #7FB3D3; font-weight: bold;">₱<?php echo number_format($plan['amount'], 2); ?></span>
                            </div>

                            <div class="qr-container">
                                <div class="qr-placeholder">
                                    <div>
                                        <div style="font-size: 3rem; margin-bottom: 0.5rem;">📱</div>
                                        <div>GCash QR Code</div>
                                    </div>
                                </div>
                            </div>

                            <div class="instructions">
                                <strong>How to Pay:</strong>
                                <ol>
                                    <li>Open GCash app and tap "Send Money"</li>
                                    <li>Enter GCash number: <strong>0917 123 4567</strong></li>
                                    <li>Enter amount: <strong>₱<?php echo number_format($plan['amount'], 2); ?></strong></li>
                                    <li>Add note: "MindLink Subscription"</li>
                                    <li>Complete payment and copy reference number</li>
                                </ol>
                            </div>

                        <?php elseif ($payment_method === 'paymaya'): ?>
                            <div class="detail-item">
                                <div>
                                    <div class="detail-label">PayMaya Number</div>
                                </div>
                                <div style="display: flex; align-items: center;">
                                    <span class="detail-value">0918 765 4321</span>
                                    <button class="copy-btn" onclick="copyToClipboard('09187654321', 'PayMaya number')">Copy</button>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div>
                                    <div class="detail-label">Account Name</div>
                                </div>
                                <div style="display: flex; align-items: center;">
                                    <span class="detail-value">MindLink Inc.</span>
                                    <button class="copy-btn" onclick="copyToClipboard('MindLink Inc.', 'Account name')">Copy</button>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div>
                                    <div class="detail-label">Amount</div>
                                </div>
                                <span class="detail-value" style="color: #7FB3D3; font-weight: bold;">₱<?php echo number_format($plan['amount'], 2); ?></span>
                            </div>

                            <div class="qr-container">
                                <div class="qr-placeholder">
                                    <div>
                                        <div style="font-size: 3rem; margin-bottom: 0.5rem;">💳</div>
                                        <div>PayMaya QR Code</div>
                                    </div>
                                </div>
                            </div>

                            <div class="instructions">
                                <strong>How to Pay:</strong>
                                <ol>
                                    <li>Open PayMaya app and tap "Send Money"</li>
                                    <li>Enter PayMaya number: <strong>0918 765 4321</strong></li>
                                    <li>Enter amount: <strong>₱<?php echo number_format($plan['amount'], 2); ?></strong></li>
                                    <li>Add note: "MindLink Subscription"</li>
                                    <li>Complete payment and copy reference number</li>
                                </ol>
                            </div>

                        <?php else: ?>
                            <div class="bank-accounts">
                                <div class="bank-account">
                                    <div class="bank-name">🏦 BPI (Bank of the Philippine Islands)</div>
                                    <div class="detail-item" style="margin: 0.5rem 0; padding: 0.75rem;">
                                        <span class="detail-label">Account:</span>
                                        <div style="display: flex; align-items: center;">
                                            <span class="detail-value">1234 5678 9012</span>
                                            <button class="copy-btn" onclick="copyToClipboard('123456789012', 'BPI account')">Copy</button>
                                        </div>
                                    </div>
                                    <div style="color: #5A6C7D; font-size: 0.9rem;">Account Name: MindLink Inc.</div>
                                </div>

                                <div class="bank-account">
                                    <div class="bank-name">🏦 BDO (Banco de Oro)</div>
                                    <div class="detail-item" style="margin: 0.5rem 0; padding: 0.75rem;">
                                        <span class="detail-label">Account:</span>
                                        <div style="display: flex; align-items: center;">
                                            <span class="detail-value">9876 5432 1098</span>
                                            <button class="copy-btn" onclick="copyToClipboard('987654321098', 'BDO account')">Copy</button>
                                        </div>
                                    </div>
                                    <div style="color: #5A6C7D; font-size: 0.9rem;">Account Name: MindLink Inc.</div>
                                </div>

                                <div class="bank-account">
                                    <div class="bank-name">🏦 Metrobank</div>
                                    <div class="detail-item" style="margin: 0.5rem 0; padding: 0.75rem;">
                                        <span class="detail-label">Account:</span>
                                        <div style="display: flex; align-items: center;">
                                            <span class="detail-value">5555 6666 7777</span>
                                            <button class="copy-btn" onclick="copyToClipboard('555566667777', 'Metrobank account')">Copy</button>
                                        </div>
                                    </div>
                                    <div style="color: #5A6C7D; font-size: 0.9rem;">Account Name: MindLink Inc.</div>
                                </div>
                            </div>

                            <div class="detail-item" style="background: #FFF5E6; border-color: #FFA500;">
                                <div class="detail-label">Amount to Transfer</div>
                                <span class="detail-value" style="color: #FF8C00; font-weight: bold; font-size: 1.3rem;">₱<?php echo number_format($plan['amount'], 2); ?></span>
                            </div>

                            <div class="instructions">
                                <strong>How to Pay:</strong>
                                <ol>
                                    <li>Go to your bank's online banking or visit a branch</li>
                                    <li>Select "Send Money" or "Fund Transfer"</li>
                                    <li>Choose bank and enter account number</li>
                                    <li>Enter amount: <strong>₱<?php echo number_format($plan['amount'], 2); ?></strong></li>
                                    <li>Add note: "MindLink Subscription"</li>
                                    <li>Complete transaction and save reference number</li>
                                </ol>
                            </div>
                        <?php endif; ?>

                        <form action="../php/process_subscription.php" method="POST" id="paymentForm" style="margin-top: 2rem;">
                            <input type="hidden" name="plan_type" value="<?php echo htmlspecialchars($plan_type); ?>">
                            <input type="hidden" name="payment_method" value="<?php echo htmlspecialchars($payment_method); ?>">
                            
                            <div class="form-group">
                                <label for="payment_reference" style="font-weight: 600; color: #2C3E50; margin-bottom: 0.5rem; display: block;">Transaction Reference Number <span class="required">*</span></label>
                                <input type="text" id="payment_reference" name="payment_reference" required 
                                       placeholder="Enter your transaction reference number" 
                                       style="width: 100%; padding: 0.875rem; border: 2px solid #E0E8ED; border-radius: 10px; font-size: 1rem;">
                                <small style="color: #5A6C7D; display: block; margin-top: 0.5rem;">Enter the reference number from your payment transaction</small>
                            </div>

                            <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                                <a href="subscription.php" class="btn-outline" style="flex: 1; text-align: center; text-decoration: none; padding: 1rem;">Cancel</a>
                                <button type="submit" class="btn-primary" style="flex: 1; padding: 1rem; font-size: 1.1rem;">
                                    Confirm Payment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div style="background: #F5F9FC; padding: 1rem; border-radius: 10px; text-align: center; color: #5A6C7D; font-size: 0.9rem;">
                    <p style="margin: 0;">This is a prototype payment gateway. Payment verification will be automated in production.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p style="color: #2C3E50; margin: 0;">Processing payment...</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function copyToClipboard(text, label) {
            navigator.clipboard.writeText(text).then(function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Copied!',
                    text: label + ' copied to clipboard',
                    timer: 1500,
                    showConfirmButton: false,
                    confirmButtonColor: '#7FB3D3'
                });
            });
        }

        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const reference = document.getElementById('payment_reference').value.trim();
            
            if (!reference) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Reference Required',
                    text: 'Please enter your transaction reference number.',
                    confirmButtonColor: '#7FB3D3'
                });
                return false;
            }

            Swal.fire({
                title: 'Confirm Payment',
                html: `
                    <div style="text-align: left; margin: 1rem 0;">
                        <p><strong>Plan:</strong> <?php echo htmlspecialchars($plan['name']); ?></p>
                        <p><strong>Amount:</strong> ₱<?php echo number_format($plan['amount'], 2); ?></p>
                        <p><strong>Payment:</strong> <?php echo ucfirst(str_replace('_', ' ', $payment_method)); ?></p>
                        <p><strong>Reference:</strong> ${reference}</p>
                    </div>
                    <p style="margin-top: 1rem; color: #5A6C7D;">Click confirm to activate your subscription.</p>
                `,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#7FB3D3',
                cancelButtonColor: '#A8D5BA',
                confirmButtonText: 'Confirm & Pay',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    document.getElementById('loadingOverlay').classList.add('active');
                    
                    // Submit form
                    setTimeout(() => {
                        e.target.submit();
                    }, 300);
                }
            });
        });
    </script>
</body>
</html>
