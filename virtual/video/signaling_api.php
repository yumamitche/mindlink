<?php
// Database-based signaling API for WebRTC calls (Social Worker)
session_start();
require_once '../../../db_connection.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'start_call':
            // Social worker starts the call
            $offer = $_POST['offer'] ?? null;
            $worker_id = $_SESSION['worker_id'] ?? null;
            
            if (!$offer || !$worker_id) {
                echo json_encode(['success' => false, 'error' => 'Missing offer or worker ID']);
                break;
            }
            
            // Clean up any existing calls for this worker
            $cleanup = $pdo->prepare("DELETE FROM video_calls WHERE worker_id = ?");
            $cleanup->execute([$worker_id]);
            
            // Create new call record
            $stmt = $pdo->prepare("
                INSERT INTO video_calls (worker_id, offer, status, created_at) 
                VALUES (?, ?, 'waiting', NOW())
            ");
            $stmt->execute([$worker_id, $offer]);
            $call_id = $pdo->lastInsertId();
            
            echo json_encode(['success' => true, 'call_id' => $call_id]);
            break;
            
        case 'poll':
            // Both users poll for call status and signaling data
            $worker_id = $_SESSION['worker_id'] ?? null;
            $client_id = $_SESSION['id'] ?? null;
            
            if (!$worker_id && !$client_id) {
                echo json_encode(['status' => 'none']);
                break;
            }
            
            // Find active call
            $stmt = $pdo->prepare("
                SELECT * FROM video_calls 
                WHERE (worker_id = ? OR client_id = ?) 
                AND status IN ('waiting', 'connected') 
                ORDER BY created_at DESC 
                LIMIT 1
            ");
            $stmt->execute([$worker_id ?: $client_id, $worker_id ?: $client_id]);
            $call = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$call) {
                echo json_encode(['status' => 'none']);
                break;
            }
            
            // Get ICE candidates
            $candidatesStmt = $pdo->prepare("
                SELECT * FROM video_call_candidates 
                WHERE call_id = ? 
                ORDER BY created_at ASC
            ");
            $candidatesStmt->execute([$call['call_id']]);
            $candidates = $candidatesStmt->fetchAll(PDO::FETCH_ASSOC);
            
            $offererCandidates = [];
            $answererCandidates = [];
            
            foreach ($candidates as $candidate) {
                if ($candidate['role'] === 'social_worker') {
                    $offererCandidates[] = $candidate['candidate'];
                } else {
                    $answererCandidates[] = $candidate['candidate'];
                }
            }
            
            echo json_encode([
                'status' => $call['status'],
                'offer' => $call['offer'],
                'answer' => $call['answer'],
                'offererCandidates' => $offererCandidates,
                'answererCandidates' => $answererCandidates,
                'call_id' => $call['call_id']
            ]);
            break;
            
        case 'send_answer':
            // Client sends answer
            $answer = $_POST['answer'] ?? null;
            $call_id = $_POST['call_id'] ?? null;
            $client_id = $_SESSION['id'] ?? null;
            
            if (!$answer || !$call_id || !$client_id) {
                echo json_encode(['success' => false, 'error' => 'Missing answer, call_id, or client_id']);
                break;
            }
            
            // Update call with answer and client_id
            $stmt = $pdo->prepare("
                UPDATE video_calls 
                SET answer = ?, client_id = ?, status = 'connected' 
                WHERE call_id = ?
            ");
            $stmt->execute([$answer, $client_id, $call_id]);
            
            echo json_encode(['success' => true]);
            break;
            
        case 'send_candidate':
            // Either user sends ICE candidate
            $candidate = $_POST['candidate'] ?? null;
            $role = $_POST['role'] ?? '';
            $call_id = $_POST['call_id'] ?? null;
            
            if (!$candidate || !$role || !$call_id) {
                echo json_encode(['success' => false, 'error' => 'Missing candidate, role, or call_id']);
                break;
            }
            
            $stmt = $pdo->prepare("
                INSERT INTO video_call_candidates (call_id, role, candidate, created_at) 
                VALUES (?, ?, ?, NOW())
            ");
            $stmt->execute([$call_id, $role, $candidate]);
            
            echo json_encode(['success' => true]);
            break;
            
        case 'end_call':
            // End the call
            $call_id = $_POST['call_id'] ?? null;
            
            if ($call_id) {
                $stmt = $pdo->prepare("UPDATE video_calls SET status = 'ended' WHERE call_id = ?");
                $stmt->execute([$call_id]);
            }
            
            echo json_encode(['success' => true]);
            break;
            
        default:
            echo json_encode(['error' => 'Invalid action']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
