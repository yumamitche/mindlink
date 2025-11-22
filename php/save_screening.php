<?php
/**
 * Save AI Screening Results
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
        $score = intval($_POST['score'] ?? 0);
        $result_category = trim($_POST['result_category'] ?? '');
        $recommendations = trim($_POST['recommendations'] ?? '');
        
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO screening_results (client_id, score, result_category, recommendations) VALUES (?, ?, ?, ?)");
        $stmt->execute([$client_id, $score, $result_category, $recommendations]);
        
        $_SESSION['screening_success'] = 'Screening results saved successfully!';
    } catch (PDOException $e) {
        $_SESSION['screening_error'] = 'Failed to save results.';
    }
}

header("Location: ../views/ai_screening.php");
exit();
?>
