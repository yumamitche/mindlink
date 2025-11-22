<?php
/**
 * Client Registration Handler
 * Processes client registration form submissions
 * Uses PDO for database operations
 */

require_once 'config.php';
require_once 'admin_helper.php';

$error = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and validate input data
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = trim($_POST['gender'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $mental_health_concerns = trim($_POST['mental_health_concerns'] ?? '');
    
    // Validation
    if (empty($name) || empty($age) || empty($gender) || empty($contact) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($age < 13 || $age > 120) {
        $error = 'Please enter a valid age.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $conn = getDBConnection();
            
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM clients WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = 'Email already registered. Please use a different email.';
            } else {
                // Hash password for security
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert new client into database
                $stmt = $conn->prepare("INSERT INTO clients (name, age, gender, contact, email, password, mental_health_concerns) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $age, $gender, $contact, $email, $hashed_password, $mental_health_concerns]);
                
                $client_id = $conn->lastInsertId();
                
                // Log client registration
                logClientRegistration($client_id, $name);
                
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

header("Location: ../views/client_register.php");
exit();
?>
