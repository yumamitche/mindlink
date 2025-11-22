<?php
/**
 * Counselor Login Handler
 * Authenticates counselor login credentials
 * Uses PDO for database operations
 */

require_once 'config.php';

$error = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        try {
            $conn = getDBConnection();
            
            // Check if counselor exists
            $stmt = $conn->prepare("SELECT id, name, email, password FROM counselors WHERE email = ?");
            $stmt->execute([$email]);
            $counselor = $stmt->fetch();
            
            if ($counselor && password_verify($password, $counselor['password'])) {
                // Set session variables
                $_SESSION['counselor_id'] = $counselor['id'];
                $_SESSION['counselor_name'] = $counselor['name'];
                $_SESSION['counselor_email'] = $counselor['email'];
                $_SESSION['user_type'] = 'counselor';
                
                // Redirect to dashboard
                header("Location: ../views/counselor_dashboard.php");
                exit();
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
        }
    }
}

// Store error in session and redirect
if (!empty($error)) {
    $_SESSION['login_error'] = $error;
}

header("Location: ../views/counselor_login.php");
exit();
?>
