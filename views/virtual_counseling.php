<?php
/**
 * Virtual Counseling Page with Polling
 */

require_once '../php/config.php';

if (!isset($_SESSION['user_type'])) {
    header("Location: " . ($_SESSION['user_type'] === 'client' ? 'client_login.php' : 'counselor_login.php'));
    exit();
}

$user_type = $_SESSION['user_type'];
$user_name = $user_type === 'client' ? $_SESSION['client_name'] : $_SESSION['counselor_name'];

// Get available counselors for clients
$counselors = [];
if ($user_type === 'client') {
    try {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, name, specialization FROM counselors ORDER BY name");
        $stmt->execute();
        $counselors = $stmt->fetchAll();
    } catch (PDOException $e) {
        $counselors = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Counseling - MindLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <style>
        :root {
            --primary-blue: #7FB3D3;
            --soft-green: #A8D5BA;
            --gradient: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
            --bg-light: #F5F9FC;
            --text-primary: #2C3E50;
            --text-secondary: #5A6C7D;
            --border-color: rgba(127, 179, 211, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #F5F9FC 0%, #E8F4F8 100%);
            min-height: 100vh;
            color: var(--text-primary);
        }

        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 1rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            text-decoration: none;
            letter-spacing: -0.5px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-brand:hover {
            opacity: 0.8;
        }

        /* Counseling Container */
        .counseling-wrapper {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .counseling-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .counseling-header {
            background: white;
            border-radius: 16px 16px 0 0;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-icon {
            width: 48px;
            height: 48px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .header-info h2 {
            font-size: 1.25rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-primary);
        }

        .header-info p {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin: 0.25rem 0 0 0;
        }

        .session-info {
            background: var(--bg-light);
            padding: 1rem 2rem;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
        }

        .session-status {
            font-weight: 600;
            color: var(--text-primary);
        }

        .session-status.active {
            color: var(--soft-green);
        }

        .messages-container {
            height: 500px;
            overflow-y: auto;
            padding: 2rem;
            background: var(--bg-light);
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* Custom Scrollbar */
        .messages-container::-webkit-scrollbar {
            width: 6px;
        }

        .messages-container::-webkit-scrollbar-track {
            background: transparent;
        }

        .messages-container::-webkit-scrollbar-thumb {
            background: rgba(127, 179, 211, 0.3);
            border-radius: 3px;
        }

        .messages-container::-webkit-scrollbar-thumb:hover {
            background: rgba(127, 179, 211, 0.5);
        }

        .message {
            display: flex;
            gap: 0.75rem;
            animation: fadeInUp 0.3s ease;
            max-width: 75%;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.client {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.875rem;
        }

        .message.client .message-avatar {
            background: var(--primary-blue);
            color: white;
        }

        .message.counselor .message-avatar {
            background: var(--gradient);
            color: white;
        }

        .message-content {
            padding: 0.875rem 1.25rem;
            border-radius: 16px;
            line-height: 1.6;
            font-size: 0.95rem;
            word-wrap: break-word;
        }

        .message.client .message-content {
            background: var(--gradient);
            color: white;
            box-shadow: 0 2px 8px rgba(127, 179, 211, 0.25);
        }

        .message.counselor .message-content {
            background: white;
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        }

        .message-time {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
            padding: 0 0.5rem;
        }

        .message.client .message-time {
            text-align: right;
        }

        .message-input-area {
            padding: 1.5rem 2rem;
            background: white;
            border-top: 1px solid var(--border-color);
        }

        .message-input-wrapper {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .message-input {
            flex: 1;
            padding: 0.875rem 1.25rem;
            border: 1.5px solid var(--border-color);
            border-radius: 24px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: var(--bg-light);
        }

        .message-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: white;
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .send-button {
            width: 44px;
            height: 44px;
            background: var(--gradient);
            border: none;
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .send-button:hover:not(:disabled) {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
        }

        .send-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .session-controls {
            padding: 1rem 2rem;
            background: var(--bg-light);
            border-top: 1px solid var(--border-color);
            display: flex;
            gap: 0.5rem;
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--primary-blue);
            color: white;
        }

        .counselor-selection {
            padding: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .form-group select {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.95rem;
            background: var(--bg-light);
            transition: all 0.2s ease;
        }

        .form-group select:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: white;
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .btn-start {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-start:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(127, 179, 211, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .counseling-wrapper {
                margin: 1rem auto;
            }

            .messages-container {
                height: 400px;
                padding: 1.5rem;
            }

            .message {
                max-width: 85%;
            }

            .counseling-header {
                padding: 1.25rem 1.5rem;
            }

            .message-input-area {
                padding: 1.25rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="<?php echo $user_type === 'client' ? 'client_dashboard.php' : 'counselor_dashboard.php'; ?>" class="navbar-brand">
                    <i class="bi bi-arrow-left me-2"></i>MindLink
                </a>
                <span class="text-muted" style="font-size: 0.9rem;">
                    <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($user_name); ?>
                </span>
            </div>
        </div>
    </nav>

    <div class="counseling-wrapper">
        <div class="counseling-container" data-aos="fade-up">
            <div class="counseling-header">
                <div class="header-icon">
                    <i class="bi bi-camera-video"></i>
                </div>
                <div class="header-info">
                    <h2>Virtual Counseling Session</h2>
                    <p>Real-time secure communication</p>
                </div>
            </div>
            
            <?php if ($user_type === 'client'): ?>
                <div id="counselorSelection" class="counselor-selection">
                    <div class="form-group">
                        <label><i class="bi bi-person-badge me-1"></i>Select Counselor to Start Session</label>
                        <select id="counselorSelect">
                            <option value="">Choose a counselor</option>
                            <?php foreach ($counselors as $counselor): ?>
                                <option value="<?php echo $counselor['id']; ?>">
                                    <?php echo htmlspecialchars($counselor['name'] . ' - ' . $counselor['specialization']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn-start" onclick="startSession()" style="margin-top: 1rem;">
                            <i class="bi bi-play-circle me-2"></i>Start Session
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <div id="sessionArea" style="display: none;">
                <div class="session-info">
                    <div class="session-status" id="sessionStatus">Connecting...</div>
                </div>

                <div class="messages-container" id="messagesContainer">
                    <div style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                        <i class="bi bi-chat-dots" style="font-size: 2rem; opacity: 0.3; margin-bottom: 1rem; display: block;"></i>
                        Loading messages...
                    </div>
                </div>

                <div class="message-input-area">
                    <div class="message-input-wrapper">
                        <input type="text" id="messageInput" class="message-input" placeholder="Type your message here..." onkeypress="handleKeyPress(event)" disabled>
                        <button class="send-button" id="sendButton" onclick="sendMessage()" disabled>
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </div>

                <div class="session-controls">
                    <button class="btn-secondary" onclick="endSession()">
                        <i class="bi bi-x-circle me-2"></i>End Session
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    </script>
    <script>
    <script>
        let currentSessionId = null;
        let lastMessageId = 0;
        let pollingInterval = null;
        const userType = '<?php echo $user_type; ?>';

        // Check for active session on load
        window.addEventListener('DOMContentLoaded', function() {
            if (userType === 'counselor') {
                checkActiveSession();
            }
        });

        function startSession() {
            const counselorId = document.getElementById('counselorSelect').value;
            if (!counselorId) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Please select a counselor',
                    confirmButtonColor: '#7FB3D3'
                });
                return;
            }

            const formData = new FormData();
            formData.append('counselor_id', counselorId);

            fetch('../php/counseling_api.php?action=create_session', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    currentSessionId = data.session_id;
                    document.getElementById('counselorSelection').style.display = 'none';
                    document.getElementById('sessionArea').style.display = 'block';
                    document.getElementById('messageInput').disabled = false;
                    document.getElementById('sendButton').disabled = false;
                    document.getElementById('sessionStatus').textContent = 'Session Active';
                    startPolling();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed to start session',
                        text: data.error || 'Please try again',
                        confirmButtonColor: '#7FB3D3'
                    });
                }
            });
        }

        function checkActiveSession() {
            fetch('../php/counseling_api.php?action=get_active_session')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.session) {
                        currentSessionId = data.session.id;
                        document.getElementById('sessionArea').style.display = 'block';
                        document.getElementById('messageInput').disabled = false;
                        document.getElementById('sendButton').disabled = false;
                        document.getElementById('sessionStatus').textContent = 'Session Active';
                        document.getElementById('sessionStatus').classList.add('active');
                        if (userType === 'counselor') {
                            document.getElementById('sessionStatus').textContent = 'Session with ' + data.session.client_name;
                            document.getElementById('sessionStatus').classList.add('active');
                        }
                        startPolling();
                    }
                });
        }

        function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            
            if (!message || !currentSessionId) return;

            const formData = new FormData();
            formData.append('session_id', currentSessionId);
            formData.append('message', message);

            fetch('../php/counseling_api.php?action=send_message', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    input.value = '';
                    // Message will appear via polling
                }
            });
        }

        function startPolling() {
            if (pollingInterval) clearInterval(pollingInterval);
            
            // Poll every 2 seconds for new messages
            pollingInterval = setInterval(function() {
                if (!currentSessionId) return;

                fetch(`../php/counseling_api.php?action=get_messages&session_id=${currentSessionId}&last_message_id=${lastMessageId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.messages && data.messages.length > 0) {
                            data.messages.forEach(msg => {
                                addMessage(msg.sender_type, msg.message, msg.sender_name, msg.created_at);
                                lastMessageId = Math.max(lastMessageId, msg.id);
                            });
                        }
                    });
            }, 2000);
        }

        function addMessage(senderType, text, senderName, timestamp) {
            const container = document.getElementById('messagesContainer');
            
            // Remove loading message if exists
            if (container.innerHTML.includes('Loading messages')) {
                container.innerHTML = '';
            }

            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${senderType}`;
            
            const time = new Date(timestamp).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
            const avatarIcon = senderType === 'client' ? 'bi-person-fill' : 'bi-person-badge';
            
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="bi ${avatarIcon}"></i>
                </div>
                <div>
                    <div class="message-content">${text}</div>
                    <div class="message-time">${time}</div>
                </div>
            `;
            
            container.appendChild(messageDiv);
            container.scrollTop = container.scrollHeight;
        }

        function endSession() {
            if (!currentSessionId) return;

            Swal.fire({
                title: 'End Session?',
                text: 'Are you sure you want to end this counseling session?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#7FB3D3',
                cancelButtonColor: '#A8D5BA',
                confirmButtonText: 'Yes, end session',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('session_id', currentSessionId);

                    fetch('../php/counseling_api.php?action=end_session', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (pollingInterval) clearInterval(pollingInterval);
                            window.location.href = userType === 'client' ? 'client_dashboard.php' : 'counselor_dashboard.php';
                        }
                    });
                }
            });
        }

        function handleKeyPress(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }
    </script>
</body>
</html>

