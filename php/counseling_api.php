<?php
/**
 * Virtual Counseling API Handler
 * Handles message sending, receiving, and session management with polling support
 * Uses PDO for database operations
 */

require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_type'])) {
    echo json_encode(['error' => 'Not authenticated']);
    exit();
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'send_message':
        sendMessage();
        break;
    case 'get_messages':
        getMessages();
        break;
    case 'create_session':
        createSession();
        break;
    case 'end_session':
        endSession();
        break;
    case 'get_active_session':
        getActiveSession();
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

/**
 * Send a message in a counseling session
 */
function sendMessage() {
    try {
        $conn = getDBConnection();
        $session_id = intval($_POST['session_id'] ?? 0);
        $message = trim($_POST['message'] ?? '');
        
        if (empty($session_id) || empty($message)) {
            echo json_encode(['error' => 'Session ID and message are required']);
            exit();
        }
        
        $user_type = $_SESSION['user_type'];
        $user_id = $user_type === 'client' ? $_SESSION['client_id'] : $_SESSION['counselor_id'];
        $sender_type = $user_type === 'client' ? 'client' : 'counselor';
        
        $stmt = $conn->prepare("INSERT INTO counseling_messages (session_id, sender_type, sender_id, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$session_id, $sender_type, $user_id, $message]);
        
        echo json_encode(['success' => true, 'message_id' => $conn->lastInsertId()]);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to send message']);
    }
}

/**
 * Get messages for a session (used for polling)
 */
function getMessages() {
    try {
        $conn = getDBConnection();
        $session_id = intval($_GET['session_id'] ?? 0);
        $last_message_id = intval($_GET['last_message_id'] ?? 0);
        
        if (empty($session_id)) {
            echo json_encode(['error' => 'Session ID is required']);
            exit();
        }
        
        // Get messages after the last message ID (for polling)
        $stmt = $conn->prepare("
            SELECT m.id, m.sender_type, m.sender_id, m.message, m.created_at,
                   CASE 
                       WHEN m.sender_type = 'client' THEN c.name
                       ELSE co.name
                   END as sender_name
            FROM counseling_messages m
            LEFT JOIN clients c ON m.sender_type = 'client' AND m.sender_id = c.id
            LEFT JOIN counselors co ON m.sender_type = 'counselor' AND m.sender_id = co.id
            WHERE m.session_id = ? AND m.id > ?
            ORDER BY m.created_at ASC
        ");
        $stmt->execute([$session_id, $last_message_id]);
        $messages = $stmt->fetchAll();
        
        echo json_encode(['messages' => $messages, 'count' => count($messages)]);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to get messages']);
    }
}

/**
 * Create a new counseling session
 */
function createSession() {
    try {
        $conn = getDBConnection();
        
        if ($_SESSION['user_type'] === 'client') {
            $client_id = $_SESSION['client_id'];
            $counselor_id = intval($_POST['counselor_id'] ?? 0);
            
            if (empty($counselor_id)) {
                echo json_encode(['error' => 'Counselor ID is required']);
                exit();
            }
            
            // Check if there's an active session
            $stmt = $conn->prepare("SELECT id FROM counseling_sessions WHERE client_id = ? AND counselor_id = ? AND status = 'active'");
            $stmt->execute([$client_id, $counselor_id]);
            $session = $stmt->fetch();
            
            if ($session) {
                echo json_encode(['success' => true, 'session_id' => $session['id'], 'existing' => true]);
            } else {
                $stmt = $conn->prepare("INSERT INTO counseling_sessions (client_id, counselor_id) VALUES (?, ?)");
                $stmt->execute([$client_id, $counselor_id]);
                
                echo json_encode(['success' => true, 'session_id' => $conn->lastInsertId()]);
            }
        } else {
            echo json_encode(['error' => 'Only clients can create sessions']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to create session']);
    }
}

/**
 * End a counseling session
 */
function endSession() {
    try {
        $conn = getDBConnection();
        $session_id = intval($_POST['session_id'] ?? 0);
        
        if (empty($session_id)) {
            echo json_encode(['error' => 'Session ID is required']);
            exit();
        }
        
        $stmt = $conn->prepare("UPDATE counseling_sessions SET status = 'ended', ended_at = NOW() WHERE id = ?");
        $stmt->execute([$session_id]);
        
        echo json_encode(['success' => true]);
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to end session']);
    }
}

/**
 * Get active session for current user
 */
function getActiveSession() {
    try {
        $conn = getDBConnection();
        $user_type = $_SESSION['user_type'];
        
        if ($user_type === 'client') {
            $client_id = $_SESSION['client_id'];
            $stmt = $conn->prepare("
                SELECT s.id, s.counselor_id, s.started_at, c.name as counselor_name
                FROM counseling_sessions s
                JOIN counselors c ON s.counselor_id = c.id
                WHERE s.client_id = ? AND s.status = 'active'
                ORDER BY s.started_at DESC
                LIMIT 1
            ");
            $stmt->execute([$client_id]);
        } else {
            $counselor_id = $_SESSION['counselor_id'];
            $stmt = $conn->prepare("
                SELECT s.id, s.client_id, s.started_at, c.name as client_name
                FROM counseling_sessions s
                JOIN clients c ON s.client_id = c.id
                WHERE s.counselor_id = ? AND s.status = 'active'
                ORDER BY s.started_at DESC
                LIMIT 1
            ");
            $stmt->execute([$counselor_id]);
        }
        
        $session = $stmt->fetch();
        
        if ($session) {
            echo json_encode(['success' => true, 'session' => $session]);
        } else {
            echo json_encode(['success' => false, 'session' => null]);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => 'Failed to get active session']);
    }
}
?>
