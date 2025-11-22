<?php
/**
 * Update Counselor Account Status
 * Handles accept/reject actions for counselor accounts
 */

session_start();
require_once 'config.php';
require_once 'admin_helper.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit();
}

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit();
}

$counselor_id = $_POST['counselor_id'] ?? null;
$action = $_POST['action'] ?? null; // 'accept' or 'reject'

if (!$counselor_id || !$action || !in_array($action, ['accept', 'reject'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
    exit();
}

try {
    $conn = getDBConnection();
    
    // Get counselor info for logging
    $stmt = $conn->prepare("SELECT name, email FROM counselors WHERE id = ?");
    $stmt->execute([$counselor_id]);
    $counselor = $stmt->fetch();
    
    if (!$counselor) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Counselor not found']);
        exit();
    }
    
    // Determine new status
    $new_status = ($action === 'accept') ? 'active' : 'rejected';
    
    // Check if account_status column exists, if not add it
    try {
        $conn->exec("ALTER TABLE counselors ADD COLUMN account_status ENUM('pending', 'active', 'rejected') DEFAULT 'pending' AFTER status");
    } catch (PDOException $e) {
        // Column might already exist, ignore error
        if (strpos($e->getMessage(), 'Duplicate column name') === false) {
            error_log("Error adding account_status column: " . $e->getMessage());
        }
    }
    
    // Update counselor account status
    $stmt = $conn->prepare("UPDATE counselors SET account_status = ? WHERE id = ?");
    $stmt->execute([$new_status, $counselor_id]);
    
    // Log the action
    logActivity('admin', $_SESSION['admin_id'], 'counselor_status_' . $action, 
        "Counselor account {$action}ed: {$counselor['name']} ({$counselor['email']})");
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true, 
        'message' => "Counselor account {$action}ed successfully",
        'new_status' => $new_status
    ]);
    
} catch (PDOException $e) {
    error_log("Update Counselor Status Error: " . $e->getMessage());
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Database error occurred']);
}
?>

