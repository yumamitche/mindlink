<?php
/**
 * LGU Login Handler
 */

require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        try {
            $conn = getDBConnection();
            
            $stmt = $conn->prepare("SELECT id, organization_name, email, password, status FROM lgu_organizations WHERE email = ?");
            $stmt->execute([$email]);
            $lgu = $stmt->fetch();
            
            if ($lgu && password_verify($password, $lgu['password'])) {
                if ($lgu['status'] === 'pending') {
                    $error = 'Your account is pending approval. Please wait for activation.';
                } elseif ($lgu['status'] === 'suspended') {
                    $error = 'Your account has been suspended. Please contact support.';
                } else {
                    $_SESSION['lgu_id'] = $lgu['id'];
                    $_SESSION['lgu_name'] = $lgu['organization_name'];
                    $_SESSION['lgu_email'] = $lgu['email'];
                    $_SESSION['user_type'] = 'lgu';
                    
                    unset($_SESSION['login_error']);
                    header("Location: ../views/lgu_dashboard.php");
                    exit();
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
            error_log("LGU Login Error: " . $e->getMessage());
        }
    }
}

if (!empty($error)) {
    $_SESSION['login_error'] = $error;
}

header("Location: ../views/lgu_login.php");
exit();
?>

