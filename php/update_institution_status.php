<?php
/**
 * Update Institution Status
 * Handles activate/suspend actions for institution accounts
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

$institution_id = $_POST['institution_id'] ?? null;
$action = $_POST['action'] ?? null; // 'activate' or 'suspend'

if (!$institution_id || !$action || !in_array($action, ['activate', 'suspend'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
    exit();
}

try {
    $conn = getDBConnection();
    
    // Get institution info for logging
    $stmt = $conn->prepare("SELECT organization_name, email FROM lgu_organizations WHERE id = ?");
    $stmt->execute([$institution_id]);
    $institution = $stmt->fetch();
    
    if (!$institution) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Institution not found']);
        exit();
    }
    
    // Determine new status
    $new_status = ($action === 'activate') ? 'active' : 'suspended';
    
    // Update institution status
    $stmt = $conn->prepare("UPDATE lgu_organizations SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $institution_id]);
    
    // Log the action
    logActivity('admin', $_SESSION['admin_id'], 'institution_status_' . $action, 
        "Institution account {$action}d: {$institution['organization_name']} ({$institution['email']})");
    
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true, 
        'message' => "Institution account {$action}d successfully",
        'new_status' => $new_status
    ]);
    
} catch (PDOException $e) {
    error_log("Update Institution Status Error: " . $e->getMessage());
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Database error occurred']);
}
?>

