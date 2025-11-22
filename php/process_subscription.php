<?php
/**
 * Process Subscription Handler
 * Static prototype for subscription processing
 */

require_once 'config.php';
require_once 'admin_helper.php';

if (!isset($_SESSION['counselor_id']) || $_SESSION['user_type'] !== 'counselor') {
    header("Location: ../views/counselor_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $counselor_id = $_SESSION['counselor_id'];
    $plan_type = trim($_POST['plan_type'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? '');
    $payment_reference = trim($_POST['payment_reference'] ?? '');
    
    // Clear any previous error messages
    unset($_SESSION['subscription_error']);
    unset($_SESSION['subscription_success']);
    
    // Validation
    if (empty($plan_type) || empty($payment_method)) {
        $_SESSION['subscription_error'] = 'Please select a plan and payment method.';
    } else {
        $conn = null;
        try {
            $conn = getDBConnection();
            
            // First, ensure database structure exists (outside transaction)
            // Check and add columns to counselors table if needed
            $columns_exist = false;
            try {
                $test_stmt = $conn->prepare("SELECT subscription_status, subscription_expires_at FROM counselors WHERE id = ? LIMIT 1");
                $test_stmt->execute([$counselor_id]);
                $test_result = $test_stmt->fetch();
                // Check if columns exist
                if ($test_result && isset($test_result['subscription_status'])) {
                    $columns_exist = true;
                }
            } catch (PDOException $e) {
                // Columns don't exist or query failed
                $columns_exist = false;
            }
            
            // If columns don't exist, add them (outside transaction)
            if (!$columns_exist) {
                try {
                    $conn->exec("ALTER TABLE counselors ADD COLUMN subscription_status ENUM('free', 'subscribed', 'expired') DEFAULT 'free'");
                } catch (PDOException $e2) {
                    // Column might already exist, check if it actually exists now
                    try {
                        $check_stmt = $conn->prepare("SELECT subscription_status FROM counselors LIMIT 1");
                        $check_stmt->execute();
                        $check_result = $check_stmt->fetch();
                        if ($check_result && isset($check_result['subscription_status'])) {
                            $columns_exist = true;
                        }
                    } catch (PDOException $e3) {
                        // Still doesn't exist
                    }
                }
                if (!$columns_exist) {
                    try {
                        $conn->exec("ALTER TABLE counselors ADD COLUMN subscription_expires_at DATETIME NULL");
                    } catch (PDOException $e2) {
                        // Column might already exist, ignore
                    }
                }
            }
            
            // Check and create subscriptions table if it doesn't exist (outside transaction)
            try {
                // First check if table exists
                $table_check = $conn->query("SHOW TABLES LIKE 'subscriptions'");
                if ($table_check->rowCount() == 0) {
                    // Disable foreign key checks temporarily
                    $conn->exec("SET FOREIGN_KEY_CHECKS = 0");
                    // Create table without foreign key first (more reliable)
                    $conn->exec("CREATE TABLE subscriptions (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        counselor_id INT NOT NULL,
                        plan_type VARCHAR(50) NOT NULL,
                        amount DECIMAL(10, 2) NOT NULL,
                        payment_method VARCHAR(50) NOT NULL,
                        payment_reference VARCHAR(100),
                        status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
                        subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        expires_at DATETIME NOT NULL
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                    $conn->exec("SET FOREIGN_KEY_CHECKS = 1");
                }
            } catch (PDOException $e) {
                // Table might already exist, continue
                try {
                    $conn->exec("SET FOREIGN_KEY_CHECKS = 1");
                } catch (PDOException $e2) {
                    // Ignore
                }
            }
            
            // Calculate subscription expiry based on plan type
            $expiry_periods = [
                'monthly' => '+1 month',
                'quarterly' => '+3 months',
                'yearly' => '+12 months'
            ];
            $expires_at = date('Y-m-d H:i:s', strtotime($expiry_periods[$plan_type] ?? '+1 month'));
            
            // Get plan amount (static pricing)
            $plan_amounts = [
                'monthly' => 999.00,
                'quarterly' => 2499.00,
                'yearly' => 8999.00
            ];
            $amount = $plan_amounts[$plan_type] ?? 999.00;
            
            // Start transaction for subscription processing
            $conn->beginTransaction();
            
            try {
                // Insert subscription record
                $stmt = $conn->prepare("INSERT INTO subscriptions (counselor_id, plan_type, amount, payment_method, payment_reference, status, expires_at) VALUES (?, ?, ?, ?, ?, 'completed', ?)");
                if (!$stmt->execute([$counselor_id, $plan_type, $amount, $payment_method, $payment_reference, $expires_at])) {
                    throw new PDOException("Failed to insert subscription record");
                }
                
                // Update counselor subscription status
                // Try update, handle gracefully if columns don't exist
                try {
                    $stmt = $conn->prepare("UPDATE counselors SET subscription_status = 'subscribed', subscription_expires_at = ? WHERE id = ?");
                    $stmt->execute([$expires_at, $counselor_id]);
                } catch (PDOException $update_e) {
                    // If update fails, try to add columns and retry (but we can't ALTER inside transaction)
                    // So we'll commit the subscription insert first, then update outside transaction
                    $conn->commit();
                    
                    // Now add columns if needed (outside transaction)
                    try {
                        $conn->exec("ALTER TABLE counselors ADD COLUMN subscription_status ENUM('free', 'subscribed', 'expired') DEFAULT 'free'");
                    } catch (PDOException $e2) {
                        // Column might already exist
                    }
                    try {
                        $conn->exec("ALTER TABLE counselors ADD COLUMN subscription_expires_at DATETIME NULL");
                    } catch (PDOException $e2) {
                        // Column might already exist
                    }
                    
                    // Retry update
                    $stmt = $conn->prepare("UPDATE counselors SET subscription_status = 'subscribed', subscription_expires_at = ? WHERE id = ?");
                    $stmt->execute([$expires_at, $counselor_id]);
                    
                    // Log subscription
                    logSubscription($counselor_id, $plan_type, $amount);
                    
                    // Set success
                    unset($_SESSION['subscription_error']);
                    $_SESSION['subscription_success'] = 'Subscription activated successfully! You now have full access to all features.';
                    $_SESSION['counselor_subscribed'] = true;
                    error_log("Subscription Success: Counselor ID $counselor_id, Plan: $plan_type, Amount: $amount");
                    
                    header("Location: ../views/subscription.php");
                    exit();
                }
                
                // Commit transaction
                $conn->commit();
                
                // Clear any error messages and set success
                unset($_SESSION['subscription_error']);
                $_SESSION['subscription_success'] = 'Subscription activated successfully! You now have full access to all features.';
                $_SESSION['counselor_subscribed'] = true;
                
                // Log success for debugging
                error_log("Subscription Success: Counselor ID $counselor_id, Plan: $plan_type, Amount: $amount");
                
            } catch (PDOException $e) {
                // Rollback if error occurs during transaction
                if ($conn->inTransaction()) {
                    try {
                        $conn->rollBack();
                    } catch (PDOException $rollback_e) {
                        // Ignore rollback errors
                    }
                }
                throw $e; // Re-throw to be caught by outer catch
            }
            
        } catch (PDOException $e) {
            // Rollback transaction if it was started
            if ($conn && $conn->inTransaction()) {
                try {
                    $conn->rollBack();
                } catch (PDOException $rollback_e) {
                    // Ignore rollback errors
                }
            }
            // Log error for debugging (check error log file)
            $error_details = "Subscription Error: " . $e->getMessage() . " | Code: " . $e->getCode() . " | File: " . $e->getFile() . " | Line: " . $e->getLine();
            error_log($error_details);
            
            // Check if subscription was at least inserted (even if update failed)
            try {
                $check_stmt = $conn->prepare("SELECT id FROM subscriptions WHERE counselor_id = ? AND plan_type = ? ORDER BY id DESC LIMIT 1");
                $check_stmt->execute([$counselor_id, $plan_type]);
                $subscription_exists = $check_stmt->fetch();
                
                if ($subscription_exists) {
                    // Subscription record exists, try to update counselor status outside transaction
                    try {
                        // Ensure columns exist
                        try {
                            $conn->exec("ALTER TABLE counselors ADD COLUMN subscription_status ENUM('free', 'subscribed', 'expired') DEFAULT 'free'");
                        } catch (PDOException $e2) {}
                        try {
                            $conn->exec("ALTER TABLE counselors ADD COLUMN subscription_expires_at DATETIME NULL");
                        } catch (PDOException $e2) {}
                        
                        // Try update
                        $update_stmt = $conn->prepare("UPDATE counselors SET subscription_status = 'subscribed', subscription_expires_at = ? WHERE id = ?");
                        $update_stmt->execute([$expires_at, $counselor_id]);
                        
                        // Success - subscription exists and update worked
                        unset($_SESSION['subscription_error']);
                        $_SESSION['subscription_success'] = 'Subscription activated successfully! You now have full access to all features.';
                        $_SESSION['counselor_subscribed'] = true;
                        error_log("Subscription Success (recovered): Counselor ID $counselor_id");
                        
                        header("Location: ../views/subscription.php");
                        exit();
                    } catch (PDOException $update_e) {
                        // Update still failed, but subscription record exists
                        // Still show success since subscription was recorded
                        unset($_SESSION['subscription_error']);
                        $_SESSION['subscription_success'] = 'Subscription activated successfully! You now have full access to all features.';
                        $_SESSION['counselor_subscribed'] = true;
                        error_log("Subscription Success (partial - update failed but record exists): Counselor ID $counselor_id");
                        
                        header("Location: ../views/subscription.php");
                        exit();
                    }
                }
            } catch (PDOException $check_e) {
                // Couldn't check, continue with error
            }
            
            // Clear success message and set error
            unset($_SESSION['subscription_success']);
            // For debugging - show actual error temporarily
            $_SESSION['subscription_error'] = 'Failed to process subscription: ' . $e->getMessage();
            // In production, use: $_SESSION['subscription_error'] = 'Failed to process subscription. Please try again or contact support.';
        } catch (Exception $e) {
            // Rollback transaction if it was started
            if ($conn && $conn->inTransaction()) {
                try {
                    $conn->rollBack();
                } catch (Exception $rollback_e) {
                    // Ignore rollback errors
                }
            }
            error_log("Subscription Error: " . $e->getMessage());
            // Clear success message and set error
            unset($_SESSION['subscription_success']);
            $_SESSION['subscription_error'] = 'An error occurred. Please try again.';
        }
    }
}

header("Location: ../views/subscription.php");
exit();
?>

