<?php
/**
 * Save Session Note (Counselor)
 * Uses PDO for database operations
 */

require_once 'config.php';

if (!isset($_SESSION['counselor_id']) || $_SESSION['user_type'] !== 'counselor') {
    header("Location: ../views/counselor_login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $counselor_id = $_SESSION['counselor_id'];
    $client_id = intval($_POST['client_id'] ?? 0);
    $appointment_id = !empty($_POST['appointment_id']) ? intval($_POST['appointment_id']) : null;
    $notes = trim($_POST['notes'] ?? '');
    
    if (empty($client_id) || empty($notes)) {
        $_SESSION['note_error'] = 'Please fill in all required fields.';
    } else {
        try {
            $conn = getDBConnection();
            $stmt = $conn->prepare("INSERT INTO session_notes (counselor_id, client_id, appointment_id, notes) VALUES (?, ?, ?, ?)");
            $stmt->execute([$counselor_id, $client_id, $appointment_id, $notes]);
            
            $_SESSION['note_success'] = 'Session note saved successfully!';
        } catch (PDOException $e) {
            $_SESSION['note_error'] = 'Failed to save note.';
        }
    }
}

header("Location: ../views/session_notes.php");
exit();
?>
