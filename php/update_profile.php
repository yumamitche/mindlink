<?php
/**
 * Update Client Profile Handler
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
    
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $age = intval($_POST['age'] ?? 0);
    $gender = trim($_POST['gender'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mental_health_concerns = trim($_POST['mental_health_concerns'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($name) || empty($age) || empty($gender) || empty($contact) || empty($email)) {
        $_SESSION['profile_error'] = 'Please fill in all required fields.';
    } elseif ($age < 13 || $age > 120) {
        $_SESSION['profile_error'] = 'Please enter a valid age (13-120).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['profile_error'] = 'Please enter a valid email address.';
    } else {
        try {
            $conn = getDBConnection();
            
            // Get current email to preserve it (email shouldn't be changed via form)
            $stmt = $conn->prepare("SELECT email FROM clients WHERE id = ?");
            $stmt->execute([$client_id]);
            $current_client = $stmt->fetch();
            $email = $current_client['email']; // Preserve original email
            
            // Update password if provided
            if (!empty($current_password) && !empty($new_password) && !empty($confirm_password)) {
                // Verify current password
                $stmt = $conn->prepare("SELECT password FROM clients WHERE id = ?");
                $stmt->execute([$client_id]);
                $client = $stmt->fetch();
                
                if (!$client || !password_verify($current_password, $client['password'])) {
                    $_SESSION['profile_error'] = 'Current password is incorrect.';
                    header("Location: ../views/client_profile.php");
                    exit();
                }
                
                if (strlen($new_password) < 6) {
                    $_SESSION['profile_error'] = 'New password must be at least 6 characters long.';
                    header("Location: ../views/client_profile.php");
                    exit();
                }
                
                if ($new_password !== $confirm_password) {
                    $_SESSION['profile_error'] = 'New password and confirmation do not match.';
                    header("Location: ../views/client_profile.php");
                    exit();
                }
                
                // Update password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE clients SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $client_id]);
            }
            
            // Update profile information
            $stmt = $conn->prepare("UPDATE clients SET name = ?, age = ?, gender = ?, contact = ?, email = ?, mental_health_concerns = ? WHERE id = ?");
            $stmt->execute([$name, $age, $gender, $contact, $email, $mental_health_concerns, $client_id]);
            
            // Update session
            $_SESSION['client_name'] = $name;
            
            // Log profile update
            if (function_exists('logActivity')) {
                logActivity('client', $client_id, 'profile_updated', 'Client profile information updated');
            }
            
            $_SESSION['profile_success'] = 'Profile updated successfully!';
        } catch (PDOException $e) {
            error_log("Profile Update Error: " . $e->getMessage());
            $_SESSION['profile_error'] = 'Failed to update profile. Please try again.';
        }
    }
}

header("Location: ../views/client_profile.php");
exit();
?>

