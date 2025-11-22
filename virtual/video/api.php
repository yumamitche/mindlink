<?php
// video-chat/api.php
// Enhanced JSON file-based signaling and call status API for online deployment

session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$callFile = __DIR__ . '/call.json';
$signalingDir = __DIR__ . '/signaling/';

// Ensure signaling directory exists
if (!is_dir($signalingDir)) {
    mkdir($signalingDir, 0755, true);
}

// Clean up old call files (older than 1 hour)
$cleanupTime = time() - 3600;
$files = glob($signalingDir . 'call_*.json');
foreach ($files as $file) {
    if (filemtime($file) < $cleanupTime) {
        unlink($file);
    }
}

// Generate unique call ID for better file management
$callId = $_POST['call_id'] ?? 'default';

switch ($_GET['action'] ?? '') {
    case 'start_call':
        // Social worker starts the call
        $callData = [
            'status' => 'waiting',
            'offer' => $_POST['offer'] ?? null,
            'answer' => null,
            'offererCandidates' => [],
            'answererCandidates' => [],
            'timestamp' => time(),
            'call_id' => $callId,
            'worker_id' => $_SESSION['worker_id'] ?? null
        ];
        
        // Use unique file for each call
        $uniqueCallFile = $signalingDir . 'call_' . $callId . '.json';
        file_put_contents($uniqueCallFile, json_encode($callData));
        
        // Also update the main call file for backward compatibility
        file_put_contents($callFile, json_encode($callData));
        
        echo json_encode(['success' => true, 'call_id' => $callId]);
        break;
        
    case 'poll':
        // Both users poll for call status and signaling data
        $data = null;
        
        // Try to get data from unique call file first
        if (isset($_POST['call_id'])) {
            $uniqueCallFile = $signalingDir . 'call_' . $_POST['call_id'] . '.json';
            if (file_exists($uniqueCallFile)) {
                $data = json_decode(file_get_contents($uniqueCallFile), true);
            }
        }
        
        // Fallback to main call file
        if (!$data && file_exists($callFile)) {
            $data = json_decode(file_get_contents($callFile), true);
        }
        
        if (!$data) {
            echo json_encode(['status' => 'none']);
            break;
        }
        
        // Add timestamp for debugging
        $data['poll_timestamp'] = time();
        
        // Set headers for faster response
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        echo json_encode($data);
        break;
        
    case 'send_answer':
        // Second user sends answer
        $callId = $_POST['call_id'] ?? 'default';
        $uniqueCallFile = $signalingDir . 'call_' . $callId . '.json';
        
        if (file_exists($uniqueCallFile)) {
            $data = json_decode(file_get_contents($uniqueCallFile), true);
        } elseif (file_exists($callFile)) {
            $data = json_decode(file_get_contents($callFile), true);
        } else {
            echo json_encode(['success' => false, 'error' => 'No active call found']);
            break;
        }
        
        $data['answer'] = $_POST['answer'] ?? null;
        $data['status'] = 'connected';
        $data['client_id'] = $_SESSION['id'] ?? null;
        
        file_put_contents($uniqueCallFile, json_encode($data));
        file_put_contents($callFile, json_encode($data));
        
        echo json_encode(['success' => true]);
        break;
        
    case 'send_candidate':
        // Either user sends ICE candidate
        $callId = $_POST['call_id'] ?? 'default';
        $uniqueCallFile = $signalingDir . 'call_' . $callId . '.json';
        
        if (file_exists($uniqueCallFile)) {
            $data = json_decode(file_get_contents($uniqueCallFile), true);
        } elseif (file_exists($callFile)) {
            $data = json_decode(file_get_contents($callFile), true);
        } else {
            echo json_encode(['success' => false, 'error' => 'No active call found']);
            break;
        }
        
        $candidate = $_POST['candidate'] ?? null;
        $role = $_POST['role'] ?? '';
        
        if ($role === 'social_worker') {
            $data['offererCandidates'][] = $candidate;
        } else {
            $data['answererCandidates'][] = $candidate;
        }
        
        file_put_contents($uniqueCallFile, json_encode($data));
        file_put_contents($callFile, json_encode($data));
        
        echo json_encode(['success' => true]);
        break;
        
    case 'end_call':
        // End the call
        $callId = $_POST['call_id'] ?? 'default';
        $uniqueCallFile = $signalingDir . 'call_' . $callId . '.json';
        
        // Mark call as ended
        if (file_exists($uniqueCallFile)) {
            $data = json_decode(file_get_contents($uniqueCallFile), true);
            $data['status'] = 'ended';
            file_put_contents($uniqueCallFile, json_encode($data));
        }
        
        if (file_exists($callFile)) {
            $data = json_decode(file_get_contents($callFile), true);
            $data['status'] = 'ended';
            file_put_contents($callFile, json_encode($data));
        }
        
        echo json_encode(['success' => true]);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
}
