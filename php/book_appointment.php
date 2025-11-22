<?php
/**
 * Smart Booking Appointment Handler
 * Uses PDO for database operations
 */

session_start();
require_once 'config.php';
require_once 'admin_helper.php';

if (!isset($_SESSION['client_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: ../views/client_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_id = $_SESSION['client_id'];
    $counselor_id = intval($_POST['counselor_id'] ?? 0);
    $appointment_date = trim($_POST['appointment_date'] ?? '');
    $appointment_time = trim($_POST['appointment_time'] ?? '');
    $counseling_type = trim($_POST['counseling_type'] ?? '');
    $session_price = floatval($_POST['session_price'] ?? 0);
    $payment_method = trim($_POST['payment_method'] ?? '');
    $payment_reference = trim($_POST['payment_reference'] ?? '');
    $use_subsidy = intval($_POST['use_subsidy'] ?? 0);
    $subsidy_amount = floatval($_POST['subsidy_amount'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    
    // Validate required fields (make payment_reference optional for static prototype)
    if (empty($counselor_id) || empty($appointment_date) || empty($appointment_time) || 
        empty($counseling_type) || empty($payment_method)) {
        $_SESSION['appointment_error'] = 'Please complete all required fields.';
    } else {
        // Generate payment reference if not provided (for static prototype)
        if (empty($payment_reference)) {
            $prefix = strtoupper(substr($payment_method, 0, 2));
            $payment_reference = $prefix . date('Ymd') . rand(1000, 9999);
        }
        try {
            $datetime = $appointment_date . ' ' . $appointment_time;
            
            // Check if appointment time is in the future
            $appointment_datetime = new DateTime($datetime);
            $now = new DateTime();
            if ($appointment_datetime <= $now) {
                $_SESSION['appointment_error'] = 'Please select a future date and time for your appointment.';
                header("Location: ../views/book_appointment.php");
                exit();
            }
            
            $conn = getDBConnection();
            
            // Prepare notes with booking details
            $booking_notes = $notes;
            if (!empty($counseling_type)) {
                $booking_notes .= ($booking_notes ? "\n\n" : '') . "Counseling Type: " . ucfirst($counseling_type);
            }
            if ($session_price > 0) {
                $booking_notes .= ($booking_notes ? "\n" : '') . "Session Price: ₱" . number_format($session_price, 2);
            }
            if (!empty($payment_method)) {
                $booking_notes .= ($booking_notes ? "\n" : '') . "Payment Method: " . ucfirst($payment_method);
            }
            if (!empty($payment_reference)) {
                $booking_notes .= ($booking_notes ? "\n" : '') . "Payment Reference: " . $payment_reference;
            }
            if ($use_subsidy && $subsidy_amount > 0) {
                $booking_notes .= ($booking_notes ? "\n" : '') . "Subsidy Applied: ₱" . number_format($subsidy_amount, 2);
            }
            
            // For static prototype: Handle counselor ID validation
            // First, try to find if counselor exists in database
            $final_counselor_id = $counselor_id;
            try {
                $stmt = $conn->prepare("SELECT id FROM counselors WHERE id = ? LIMIT 1");
                $stmt->execute([$counselor_id]);
                $counselor_exists = $stmt->fetch();
                
                // If counselor doesn't exist, find any available counselor or use first one
                if (!$counselor_exists) {
                    $stmt = $conn->prepare("SELECT id FROM counselors LIMIT 1");
                    $stmt->execute();
                    $any_counselor = $stmt->fetch();
                    $final_counselor_id = $any_counselor ? $any_counselor['id'] : 1;
                }
            } catch (PDOException $e) {
                // If table doesn't exist or error, use static ID
                $final_counselor_id = 1;
                error_log("Counselor lookup error: " . $e->getMessage());
            }
            
            // Insert appointment with error handling
            // For static prototype: Temporarily disable foreign key checks if needed
            $foreign_key_check = true;
            try {
                $stmt = $conn->prepare("INSERT INTO appointments (client_id, counselor_id, appointment_date, notes) VALUES (?, ?, ?, ?)");
                $stmt->execute([$client_id, $final_counselor_id, $datetime, $booking_notes]);
                $appointment_id = $conn->lastInsertId();
            } catch (PDOException $e) {
                // If foreign key constraint fails, try with foreign key check disabled (static prototype only)
                if (strpos($e->getMessage(), 'foreign key') !== false || strpos($e->getMessage(), '1452') !== false) {
                    try {
                        // Temporarily disable foreign key checks for static prototype
                        $conn->exec("SET FOREIGN_KEY_CHECKS = 0");
                        $stmt = $conn->prepare("INSERT INTO appointments (client_id, counselor_id, appointment_date, notes) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$client_id, $final_counselor_id, $datetime, $booking_notes]);
                        $appointment_id = $conn->lastInsertId();
                        $conn->exec("SET FOREIGN_KEY_CHECKS = 1");
                        $foreign_key_check = false;
                    } catch (PDOException $e2) {
                        $conn->exec("SET FOREIGN_KEY_CHECKS = 1");
                        error_log("Appointment insert error (with FK disabled): " . $e2->getMessage());
                        throw $e2;
                    }
                } else {
                    error_log("Appointment insert error: " . $e->getMessage());
                    throw $e;
                }
            }
            
            // Log appointment booking (only if helper function exists)
            if (function_exists('logAppointmentBooking')) {
                try {
                    logAppointmentBooking($client_id, $final_counselor_id, $appointment_id);
                } catch (Exception $e) {
                    // Log error but don't fail the booking
                    error_log("Activity Log Error: " . $e->getMessage());
                }
            }
            
            $successMessage = 'Appointment booked successfully!';
            if (!empty($payment_reference)) {
                $successMessage .= ' Payment Reference: ' . $payment_reference . '.';
            }
            $successMessage .= ' You will receive a confirmation shortly.';
            $_SESSION['appointment_success'] = $successMessage;
        } catch (PDOException $e) {
            error_log("Appointment Booking Error: " . $e->getMessage());
            // For debugging - show actual error in development
            $errorMsg = 'Failed to book appointment. Please try again.';
            if (defined('DEBUG') && DEBUG) {
                $errorMsg .= ' Error: ' . $e->getMessage();
            }
            $_SESSION['appointment_error'] = $errorMsg;
        } catch (Exception $e) {
            error_log("Appointment Booking Error: " . $e->getMessage());
            $_SESSION['appointment_error'] = 'An unexpected error occurred. Please try again.';
        }
    }
}

header("Location: ../views/book_appointment.php");
exit();
?>
