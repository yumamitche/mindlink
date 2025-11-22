<?php
// Server-Sent Events for real-time video calling signaling
session_start();
header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Cache-Control');

$callFile = __DIR__ . '/call.json';
$signalingDir = __DIR__ . '/signaling/';
$callId = $_GET['call_id'] ?? 'default';

// Function to send SSE data
function sendSSE($data) {
    echo "data: " . json_encode($data) . "\n\n";
    ob_flush();
    flush();
}

// Function to check for call updates
function checkCallUpdates($callId, $signalingDir, $callFile) {
    $data = null;
    
    // Try unique call file first
    if ($callId !== 'default') {
        $uniqueCallFile = $signalingDir . 'call_' . $callId . '.json';
        if (file_exists($uniqueCallFile)) {
            $data = json_decode(file_get_contents($uniqueCallFile), true);
        }
    }
    
    // Fallback to main call file
    if (!$data && file_exists($callFile)) {
        $data = json_decode(file_get_contents($callFile), true);
    }
    
    return $data;
}

// Send initial connection confirmation
sendSSE(['type' => 'connected', 'call_id' => $callId]);

$lastStatus = null;
$lastOffer = null;
$lastAnswer = null;
$lastOffererCount = 0;
$lastAnswererCount = 0;

// Main polling loop
while (true) {
    $data = checkCallUpdates($callId, $signalingDir, $callFile);
    
    if ($data) {
        // Check for status changes
        if ($data['status'] !== $lastStatus) {
            sendSSE([
                'type' => 'status_change',
                'status' => $data['status'],
                'timestamp' => time()
            ]);
            $lastStatus = $data['status'];
        }
        
        // Check for new offer
        if ($data['offer'] && $data['offer'] !== $lastOffer) {
            sendSSE([
                'type' => 'offer',
                'offer' => $data['offer'],
                'timestamp' => time()
            ]);
            $lastOffer = $data['offer'];
        }
        
        // Check for new answer
        if ($data['answer'] && $data['answer'] !== $lastAnswer) {
            sendSSE([
                'type' => 'answer',
                'answer' => $data['answer'],
                'timestamp' => time()
            ]);
            $lastAnswer = $data['answer'];
        }
        
        // Check for new ICE candidates
        $currentOffererCount = count($data['offererCandidates'] ?? []);
        $currentAnswererCount = count($data['answererCandidates'] ?? []);
        
        if ($currentOffererCount > $lastOffererCount) {
            $newCandidates = array_slice($data['offererCandidates'], $lastOffererCount);
            sendSSE([
                'type' => 'ice_candidates',
                'role' => 'social_worker',
                'candidates' => $newCandidates,
                'timestamp' => time()
            ]);
            $lastOffererCount = $currentOffererCount;
        }
        
        if ($currentAnswererCount > $lastAnswererCount) {
            $newCandidates = array_slice($data['answererCandidates'], $lastAnswererCount);
            sendSSE([
                'type' => 'ice_candidates',
                'role' => 'client',
                'candidates' => $newCandidates,
                'timestamp' => time()
            ]);
            $lastAnswererCount = $currentAnswererCount;
        }
    } else {
        // No call data available
        if ($lastStatus !== null) {
            sendSSE([
                'type' => 'call_ended',
                'timestamp' => time()
            ]);
            break;
        }
    }
    
    // Sleep for 500ms to reduce server load
    usleep(500000);
    
    // Check if client is still connected
    if (connection_aborted()) {
        break;
    }
}

// Send disconnect message
sendSSE(['type' => 'disconnected', 'timestamp' => time()]);
?>
