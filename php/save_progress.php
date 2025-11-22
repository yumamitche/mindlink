<?php
/**
 * Save Progress Entry
 * Uses PDO for database operations
 */

require_once 'config.php';

if (!isset($_SESSION['client_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: ../views/client_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $client_id = $_SESSION['client_id'];
        $mood_rating = intval($_POST['mood_rating'] ?? 5);
        $notes = trim($_POST['notes'] ?? '');
        
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO progress_entries (client_id, mood_rating, notes) VALUES (?, ?, ?)");
        $stmt->execute([$client_id, $mood_rating, $notes]);
        
        $_SESSION['progress_success'] = 'Progress entry saved successfully!';
    } catch (PDOException $e) {
        $_SESSION['progress_error'] = 'Failed to save progress.';
    }
}

header("Location: ../views/progress_tracking.php");
exit();
?>
