<?php
/**
 * Subscription Page for Counselors
 * Minimalist design with clean flow
 */

require_once '../php/config.php';

if (!isset($_SESSION['counselor_id']) || $_SESSION['user_type'] !== 'counselor') {
    header("Location: counselor_login.php");
    exit();
}

$counselor_id = $_SESSION['counselor_id'];

// Get counselor subscription status
$is_subscribed = false;
$counselor = null;

try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT subscription_status, subscription_expires_at FROM counselors WHERE id = ?");
    $stmt->execute([$counselor_id]);
    $counselor = $stmt->fetch();
    
    if ($counselor && is_array($counselor) && isset($counselor['subscription_status'])) {
        $is_subscribed = ($counselor['subscription_status'] === 'subscribed' && 
                         ($counselor['subscription_expires_at'] === null || 
                          strtotime($counselor['subscription_expires_at']) > time()));
    }
} catch (PDOException $e) {
    $is_subscribed = false;
    $counselor = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscription - MindLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        :root {
            --primary-blue: #7FB3D3;
            --soft-green: #A8D5BA;
            --gradient: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
            --bg-light: #F5F9FC;
            --text-primary: #2C3E50;
            --text-secondary: #5A6C7D;
            --border-color: rgba(127, 179, 211, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #F5F9FC 0%, #E8F4F8 100%);
            min-height: 100vh;
            color: var(--text-primary);
        }

        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            text-decoration: none;
            letter-spacing: -0.5px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-brand:hover {
            opacity: 0.8;
        }

        .subscription-container {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        .subscription-header {
            text-align: center;
            margin-bottom: 3rem;
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }
        .subscription-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }
        .subscription-header p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }
        .plans-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .plan-item {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 16px;
            padding: 2rem 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .plan-item:hover {
            border-color: var(--primary-blue);
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }
        .plan-item.selected {
            border-color: var(--primary-blue);
            background: var(--bg-light);
            box-shadow: 0 4px 20px rgba(127, 179, 211, 0.2);
        }
        .plan-item.featured::before {
            content: "Most Popular";
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--gradient);
            color: white;
            padding: 0.35rem 1.25rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(127, 179, 211, 0.3);
        }
        .plan-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
        }
        .plan-price {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }
        .plan-period {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        .plan-savings {
            color: var(--soft-green);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            padding: 0.5rem 1rem;
            background: rgba(168, 213, 186, 0.1);
            border-radius: 20px;
            display: inline-block;
        }
        .plan-features {
            list-style: none;
            padding: 0;
            margin: 1.5rem 0;
            text-align: left;
        }
        .plan-features li {
            padding: 0.5rem 0;
            color: #5A6C7D;
            font-size: 0.9rem;
            padding-left: 1.5rem;
            position: relative;
        }
        .plan-features li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--soft-green);
            font-weight: bold;
            font-size: 1.1rem;
        }
        .payment-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-top: 2rem;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        .payment-section h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
        }
        .payment-method {
            display: flex;
            align-items: center;
            padding: 1.25rem;
            margin: 0.75rem 0;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .payment-method:hover {
            border-color: var(--primary-blue);
            background: var(--bg-light);
            transform: translateX(4px);
        }
        .payment-method.selected {
            border-color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.1);
        }
        .payment-method input[type="radio"] {
            margin-right: 1rem;
            cursor: pointer;
        }
        .payment-method-label {
            flex: 1;
            cursor: pointer;
        }
        .payment-method-name {
            font-weight: 600;
            color: #2C3E50;
            margin-bottom: 0.25rem;
        }
        .payment-method-desc {
            color: #5A6C7D;
            font-size: 0.85rem;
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
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="counselor_dashboard.php" class="navbar-brand">
                    <i class="bi bi-arrow-left me-2"></i>MindLink
                </a>
                <span class="text-muted" style="font-size: 0.9rem;">
                    <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($_SESSION['counselor_name'] ?? 'Counselor'); ?>
                </span>
            </div>
        </div>
    </nav>

    <div class="subscription-container">
            <div class="subscription-container">
                <?php if ($is_subscribed && $counselor && isset($counselor['subscription_expires_at'])): ?>
                    <div class="subscription-header" data-aos="fade-up">
                        <h2><i class="bi bi-check-circle-fill me-2" style="color: var(--soft-green);"></i>Subscription Active</h2>
                        <p>Your subscription is active until <?php echo date('F d, Y', strtotime($counselor['subscription_expires_at'])); ?></p>
                    </div>
                <?php else: ?>
                    <div class="subscription-header" data-aos="fade-up">
                        <h2><i class="bi bi-star-fill me-2" style="background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>Choose Your Plan</h2>
                        <p>Select a subscription plan that works best for you</p>
                    </div>

                    <?php
                    if (isset($_SESSION['subscription_success'])) {
                        echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['subscription_success']) . '</div>';
                        unset($_SESSION['subscription_success']);
                        unset($_SESSION['subscription_error']);
                    } elseif (isset($_SESSION['subscription_error'])) {
                        echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['subscription_error']) . '</div>';
                        unset($_SESSION['subscription_error']);
                    }
                    ?>

                    <form id="subscriptionForm">
                        <div class="plans-container" data-aos="fade-up" data-aos-delay="100">
                            <div class="plan-item" data-plan="monthly" onclick="selectPlan('monthly')">
                                <div class="plan-name">Monthly</div>
                                <div class="plan-price">₱999</div>
                                <div class="plan-period">per month</div>
                                <ul class="plan-features">
                                    <li>All premium features</li>
                                    <li>Unlimited appointments</li>
                                    <li>Client management</li>
                                    <li>Analytics & reports</li>
                                </ul>
                                <input type="radio" name="plan_type" value="monthly" id="plan_monthly" style="display: none;">
                            </div>

                            <div class="plan-item featured" data-plan="quarterly" onclick="selectPlan('quarterly')">
                                <div class="plan-name">Quarterly</div>
                                <div class="plan-price">₱2,499</div>
                                <div class="plan-period">per 3 months</div>
                                <div class="plan-savings">Save ₱498</div>
                                <ul class="plan-features">
                                    <li>Everything in Monthly</li>
                                    <li>Priority support</li>
                                    <li>Advanced analytics</li>
                                    <li>Export capabilities</li>
                                </ul>
                                <input type="radio" name="plan_type" value="quarterly" id="plan_quarterly" style="display: none;" checked>
                            </div>

                            <div class="plan-item" data-plan="yearly" onclick="selectPlan('yearly')">
                                <div class="plan-name">Yearly</div>
                                <div class="plan-price">₱8,999</div>
                                <div class="plan-period">per year</div>
                                <div class="plan-savings">Save ₱2,989</div>
                                <ul class="plan-features">
                                    <li>Everything in Quarterly</li>
                                    <li>Best value</li>
                                    <li>24/7 priority support</li>
                                    <li>API access</li>
                                </ul>
                                <input type="radio" name="plan_type" value="yearly" id="plan_yearly" style="display: none;">
                            </div>
                        </div>

                        <div class="payment-section" data-aos="fade-up" data-aos-delay="200">
                            <h3><i class="bi bi-credit-card me-2"></i>Payment Method</h3>
                            
                            <div class="payment-method" onclick="selectPayment('gcash')">
                                <input type="radio" name="payment_method" value="gcash" id="pay_gcash" required>
                                <div class="payment-method-label">
                                    <div class="payment-method-name">GCash</div>
                                    <div class="payment-method-desc">Pay via GCash mobile wallet</div>
                                </div>
                            </div>

                            <div class="payment-method" onclick="selectPayment('paymaya')">
                                <input type="radio" name="payment_method" value="paymaya" id="pay_paymaya" required>
                                <div class="payment-method-label">
                                    <div class="payment-method-name">PayMaya</div>
                                    <div class="payment-method-desc">Pay via PayMaya wallet</div>
                                </div>
                            </div>

                            <div class="payment-method" onclick="selectPayment('bank_transfer')">
                                <input type="radio" name="payment_method" value="bank_transfer" id="pay_bank" required>
                                <div class="payment-method-label">
                                    <div class="payment-method-name">Bank Transfer</div>
                                    <div class="payment-method-desc">BPI, BDO, Metrobank, or other banks</div>
                                </div>
                            </div>

                            <button type="button" onclick="proceedToPayment()" class="btn-primary" style="margin-top: 1.5rem; padding: 1rem; font-size: 1.1rem; width: 100%; background: var(--gradient); border: none; border-radius: 12px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s ease;">
                                <i class="bi bi-credit-card me-2"></i>Continue to Payment
                            </button>
                            <style>
                                .btn-primary:hover {
                                    transform: translateY(-2px);
                                    box-shadow: 0 6px 20px rgba(127, 179, 211, 0.4);
                                }
                            </style>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
    </div>

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p style="color: #2C3E50; margin: 0;">Processing...</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    </script>
    <script>
    <script>
        // Set default plan
        document.addEventListener('DOMContentLoaded', function() {
            selectPlan('quarterly');
        });

        function selectPlan(plan) {
            // Remove selected class from all plans
            document.querySelectorAll('.plan-item').forEach(item => {
                item.classList.remove('selected');
            });
            
            // Add selected class to clicked plan
            document.querySelector(`[data-plan="${plan}"]`).classList.add('selected');
            document.getElementById(`plan_${plan}`).checked = true;
        }

        function selectPayment(method) {
            // Remove selected class from all payment methods
            document.querySelectorAll('.payment-method').forEach(item => {
                item.classList.remove('selected');
            });
            
            // Add selected class to clicked payment method
            event.currentTarget.classList.add('selected');
            document.getElementById('pay_' + method).checked = true;
        }

        function proceedToPayment() {
            const plan = document.querySelector('input[name="plan_type"]:checked');
            const payment = document.querySelector('input[name="payment_method"]:checked');
            
            if (!plan || !payment) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Please Complete',
                    text: 'Please select both a plan and payment method.',
                    confirmButtonColor: '#7FB3D3'
                });
                return false;
            }

            // Show loading
            document.getElementById('loadingOverlay').classList.add('active');
            
            // Simulate loading delay for better UX
            setTimeout(() => {
                window.location.href = `payment_gateway.php?plan=${plan.value}&method=${payment.value}`;
            }, 500);
        }
    </script>
</body>
</html>
