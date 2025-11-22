<?php
/**
 * Client/Admin Login Handler
 * Role-based authentication for clients and admins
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
            
            // Check user type in order: Admin -> Counselor -> LGU -> Client
            // First check if it's an admin
            $stmt = $conn->prepare("SELECT id, username, email, password, full_name FROM admins WHERE email = ? OR username = ?");
            $stmt->execute([$email, $email]);
            $admin = $stmt->fetch();
            
            if ($admin && password_verify($password, $admin['password'])) {
                // Admin login
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['full_name'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['user_type'] = 'admin';
                
                // Log admin login
                require_once 'admin_helper.php';
                logActivity('admin', $admin['id'], 'admin_login', 'Admin logged in');
                
                // Handle response based on request type
                $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'redirect' => 'views/admin_dashboard.php']);
                    exit();
                }
                header("Location: ../views/admin_dashboard.php");
                exit();
            }
            
            // Check if it's a counselor
            $stmt = $conn->prepare("SELECT id, name, email, password FROM counselors WHERE email = ?");
            $stmt->execute([$email]);
            $counselor = $stmt->fetch();
            
            if ($counselor && password_verify($password, $counselor['password'])) {
                // Counselor login
                $_SESSION['counselor_id'] = $counselor['id'];
                $_SESSION['counselor_name'] = $counselor['name'];
                $_SESSION['counselor_email'] = $counselor['email'];
                $_SESSION['user_type'] = 'counselor';
                
                // Log counselor login
                require_once 'admin_helper.php';
                logActivity('counselor', $counselor['id'], 'counselor_login', 'Counselor logged in');
                
                // Handle response based on request type
                $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'redirect' => 'views/counselor_dashboard.php']);
                    exit();
                }
                header("Location: ../views/counselor_dashboard.php");
                exit();
            }
            
            // Check if it's an LGU/Institution
            $stmt = $conn->prepare("SELECT id, organization_name, email, password, status FROM lgu_organizations WHERE email = ?");
            $stmt->execute([$email]);
            $lgu = $stmt->fetch();
            
            if ($lgu && password_verify($password, $lgu['password'])) {
                // Check if LGU account is active
                if (($lgu['status'] ?? 'pending') !== 'active') {
                    $error = 'Your account is pending approval. Please wait for activation.';
                } else {
                    // LGU login
                    $_SESSION['lgu_id'] = $lgu['id'];
                    $_SESSION['lgu_name'] = $lgu['organization_name'];
                    $_SESSION['lgu_email'] = $lgu['email'];
                    $_SESSION['user_type'] = 'lgu';
                    
                    // Log LGU login
                    require_once 'admin_helper.php';
                    logActivity('lgu', $lgu['id'], 'lgu_login', 'Institution logged in');
                    
                    // Handle response based on request type
                    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
                    if ($isAjax) {
                        header('Content-Type: application/json');
                        echo json_encode(['success' => true, 'redirect' => 'views/lgu_dashboard.php']);
                        exit();
                    }
                    header("Location: ../views/lgu_dashboard.php");
                    exit();
                }
            }
            
            // Check if it's a client
            $stmt = $conn->prepare("SELECT id, name, email, password FROM clients WHERE email = ?");
            $stmt->execute([$email]);
            $client = $stmt->fetch();
            
            if ($client && password_verify($password, $client['password'])) {
                // Set session variables
                $_SESSION['client_id'] = $client['id'];
                $_SESSION['client_name'] = $client['name'];
                $_SESSION['client_email'] = $client['email'];
                $_SESSION['user_type'] = 'client';
                
                // Log client login
                require_once 'admin_helper.php';
                logActivity('client', $client['id'], 'client_login', 'Client logged in');
                
                // Handle response based on request type
                $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
                if ($isAjax) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'redirect' => 'views/client_dashboard.php']);
                    exit();
                }
                // Redirect to dashboard
                header("Location: ../views/client_dashboard.php");
                exit();
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (PDOException $e) {
            $error = 'Login failed. Please try again.';
            error_log("Login Error: " . $e->getMessage());
        }
    }
}

// Handle error response
if (!empty($error)) {
    $_SESSION['login_error'] = $error;
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode(['error' => $error]);
        exit();
    }
    header("Location: ../views/client_login.php");
    exit();
}
?>
