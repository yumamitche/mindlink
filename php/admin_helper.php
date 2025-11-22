<?php
/**
 * Admin Helper Functions
 * Functions for logging and monitoring system activities
 */

require_once 'config.php';

/**
 * Log system activity
 */
function logActivity($user_type, $user_id, $action, $description = '', $ip_address = null, $user_agent = null) {
    try {
        $conn = getDBConnection();
        
        // Ensure activity_logs table exists
        try {
            $conn->exec("CREATE TABLE IF NOT EXISTS activity_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_type ENUM('client', 'counselor', 'lgu', 'admin', 'system') NOT NULL,
                user_id INT,
                action VARCHAR(100) NOT NULL,
                description TEXT,
                ip_address VARCHAR(45),
                user_agent TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_user_type (user_type),
                INDEX idx_created_at (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        } catch (PDOException $e) {
            // Table might already exist
        }
        
        if ($ip_address === null) {
            $ip_address = $_SERVER['REMOTE_ADDR'] ?? '';
        }
        if ($user_agent === null) {
            $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        }
        
        $stmt = $conn->prepare("INSERT INTO activity_logs (user_type, user_id, action, description, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_type, $user_id, $action, $description, $ip_address, $user_agent]);
    } catch (PDOException $e) {
        error_log("Activity Log Error: " . $e->getMessage());
    }
}

/**
 * Log client registration
 */
function logClientRegistration($client_id, $client_name) {
    logActivity('client', $client_id, 'client_registered', "New client registered: $client_name");
}

/**
 * Log counselor registration
 */
function logCounselorRegistration($counselor_id, $counselor_name) {
    logActivity('counselor', $counselor_id, 'counselor_registered', "New counselor registered: $counselor_name");
}

/**
 * Log institution registration
 */
function logInstitutionRegistration($institution_id, $institution_name) {
    logActivity('lgu', $institution_id, 'institution_registered', "New institution registered: $institution_name");
}

/**
 * Log appointment booking
 */
function logAppointmentBooking($client_id, $counselor_id, $appointment_id) {
    logActivity('client', $client_id, 'appointment_booked', "Appointment booked with counselor ID: $counselor_id");
}

/**
 * Log subscription
 */
function logSubscription($counselor_id, $plan_type, $amount) {
    logActivity('counselor', $counselor_id, 'subscription_activated', "Subscription activated: $plan_type plan - ₱$amount");
}

/**
 * Log subsidy application
 */
function logSubsidyApplication($application_id, $client_id = null) {
    $client_info = $client_id ? "Client ID: $client_id" : "Anonymous";
    logActivity('client', $client_id, 'subsidy_applied', "Subsidy application submitted - $client_info");
}

/**
 * Log subsidy approval/rejection
 */
function logSubsidyReview($application_id, $lgu_id, $action, $amount = 0) {
    $action_text = $action === 'approved' ? 'approved' : 'rejected';
    logActivity('lgu', $lgu_id, "subsidy_$action_text", "Subsidy application #$application_id $action_text" . ($action === 'approved' ? " - Amount: ₱$amount" : ""));
}

/**
 * Log cash-in transaction
 */
function logCashIn($lgu_id, $amount) {
    logActivity('lgu', $lgu_id, 'cash_in', "Funds added: ₱$amount");
}
?>

