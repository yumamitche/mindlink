<?php
/**
 * Counselor Registration Handler
 * Processes counselor registration form submissions
 * Uses PDO for database operations
 */

require_once 'config.php';
require_once 'admin_helper.php';

$error = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input data
    $name = trim($_POST['name'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $prc_license = trim($_POST['prc_license'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $clinic_affiliation = trim($_POST['clinic_affiliation'] ?? '');
    
    // Validation
    if (empty($name) || empty($specialization) || empty($prc_license) || empty($contact) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $conn = getDBConnection();
            
            // Check if email or PRC license already exists
            $stmt = $conn->prepare("SELECT id FROM counselors WHERE email = ? OR prc_license = ?");
            $stmt->execute([$email, $prc_license]);
            
            if ($stmt->rowCount() > 0) {
                $error = 'Email or PRC license number already registered.';
            } else {
                // Hash password for security
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert new counselor into database
                $stmt = $conn->prepare("INSERT INTO counselors (name, specialization, prc_license, contact, email, password, clinic_affiliation) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $specialization, $prc_license, $contact, $email, $hashed_password, $clinic_affiliation]);
                
                $counselor_id = $conn->lastInsertId();
                
                // Log counselor registration
                logCounselorRegistration($counselor_id, $name);
                
                $_SESSION['register_success'] = 'Registration successful! You can now login.';
            }
        } catch (PDOException $e) {
            $_SESSION['register_error'] = 'Registration failed. Please try again.';
        }
    }
}

// Redirect to registration form with error/success message
if (!empty($error)) {
    $_SESSION['register_error'] = $error;
}

header("Location: ../views/counselor_register.php");
exit();
?>
