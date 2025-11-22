<?php
/**
 * 24/7 AI Chatbot Support - Rule-Based Interactive Chatbot
 */

session_start();
require_once '../php/config.php';

if (!isset($_SESSION['client_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: client_login.php");
    exit();
}

$client_name = $_SESSION['client_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>24/7 AI Chatbot - MindLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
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
        }

        .navbar-brand:hover {
            color: var(--primary-blue);
        }

        /* Chatbot Container */
        .chatbot-wrapper {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .chatbot-header {
            background: white;
            border-radius: 16px 16px 0 0;
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .bot-avatar {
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

        .bot-info h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
            color: var(--text-primary);
        }

        .bot-info p {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin: 0.25rem 0 0 0;
        }

        .status-indicator {
            width: 8px;
            height: 8px;
            background: #28a745;
            border-radius: 50%;
            margin-left: auto;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* Chat Messages Area */
        .chat-container {
            background: white;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            display: flex;
            flex-direction: column;
            height: calc(100vh - 250px);
            min-height: 600px;
            max-height: 800px;
        }

        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 2rem;
            background: #FAFBFC;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* Custom Scrollbar */
        .chat-messages::-webkit-scrollbar {
            width: 6px;
        }

        .chat-messages::-webkit-scrollbar-track {
            background: transparent;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: rgba(127, 179, 211, 0.3);
            border-radius: 3px;
        }

        .chat-messages::-webkit-scrollbar-thumb:hover {
            background: rgba(127, 179, 211, 0.5);
        }

        /* Message Bubbles */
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

        .message.user {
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

        .message.bot .message-avatar {
            background: var(--gradient);
            color: white;
        }

        .message.user .message-avatar {
            background: var(--primary-blue);
            color: white;
        }

        .message-content {
            padding: 0.875rem 1.25rem;
            border-radius: 16px;
            line-height: 1.6;
            font-size: 0.95rem;
            word-wrap: break-word;
        }

        .message.bot .message-content {
            background: white;
            color: var(--text-primary);
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
        }

        .message.user .message-content {
            background: var(--gradient);
            color: white;
            box-shadow: 0 2px 8px rgba(127, 179, 211, 0.25);
        }

        .message-time {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
            padding: 0 0.5rem;
        }

        .message.user .message-time {
            text-align: right;
        }

        /* Typing Indicator */
        .typing-indicator {
            display: none;
            gap: 0.5rem;
            padding: 1rem;
        }

        .typing-indicator.active {
            display: flex;
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            background: var(--text-secondary);
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
                opacity: 0.7;
            }
            30% {
                transform: translateY(-10px);
                opacity: 1;
            }
        }

        /* Quick Actions */
        .quick-actions {
            padding: 1rem 2rem;
            border-top: 1px solid var(--border-color);
            background: white;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .quick-action-btn {
            padding: 0.5rem 1rem;
            background: var(--bg-light);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            font-size: 0.85rem;
            color: var(--text-primary);
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .quick-action-btn:hover {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        /* Input Area */
        .chat-input-area {
            padding: 1.5rem 2rem;
            background: white;
            border-top: 1px solid var(--border-color);
            border-radius: 0 0 16px 16px;
        }

        .chat-input-wrapper {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .chat-input {
            flex: 1;
            padding: 0.875rem 1.25rem;
            border: 1.5px solid var(--border-color);
            border-radius: 24px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: var(--bg-light);
        }

        .chat-input:focus {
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

        /* Welcome Message */
        .welcome-message {
            text-align: center;
            padding: 2rem;
            color: var(--text-secondary);
        }

        .welcome-message h4 {
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .chatbot-wrapper {
                margin: 1rem auto;
            }

            .chat-container {
                height: calc(100vh - 180px);
                min-height: 500px;
            }

            .chat-messages {
                padding: 1.5rem;
            }

            .message {
                max-width: 85%;
            }

            .chatbot-header {
                padding: 1.25rem 1.5rem;
            }

            .chat-input-area {
                padding: 1.25rem 1.5rem;
            }

            .quick-actions {
                padding: 1rem 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="client_dashboard.php" class="navbar-brand">
                    <i class="bi bi-arrow-left me-2"></i>MindLink
                </a>
                <span class="text-muted" style="font-size: 0.9rem;">
                    <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($client_name); ?>
                </span>
            </div>
        </div>
    </nav>

    <!-- Chatbot Container -->
    <div class="chatbot-wrapper">
        <div class="chat-container">
            <!-- Chatbot Header -->
            <div class="chatbot-header">
                <div class="bot-avatar">
                    <i class="bi bi-robot"></i>
                </div>
                <div class="bot-info">
                    <h3>MindLink AI Assistant</h3>
                    <p>Always here to support you</p>
                </div>
                <div class="status-indicator"></div>
            </div>

            <!-- Chat Messages -->
            <div class="chat-messages" id="chatMessages">
                <div class="message bot">
                    <div class="message-avatar">
                        <i class="bi bi-robot"></i>
                    </div>
                    <div>
                        <div class="message-content">
                            Hello! I'm MindLink's AI assistant, and I'm here to provide you with support and guidance. How are you feeling today? Feel free to share what's on your mind, and I'll do my best to help you.
                        </div>
                        <div class="message-time" id="welcomeTime"></div>
                    </div>
                </div>
            </div>

            <!-- Typing Indicator -->
            <div class="typing-indicator" id="typingIndicator">
                <div class="message-avatar">
                    <i class="bi bi-robot"></i>
                </div>
                <div class="d-flex align-items-center gap-1" style="padding: 0.875rem 1.25rem;">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions" id="quickActions">
                <button class="quick-action-btn" onclick="sendQuickMessage('I feel anxious')">
                    <i class="bi bi-heart-pulse me-1"></i>I feel anxious
                </button>
                <button class="quick-action-btn" onclick="sendQuickMessage('I need help with stress')">
                    <i class="bi bi-lightning-charge me-1"></i>Help with stress
                </button>
                <button class="quick-action-btn" onclick="sendQuickMessage('I feel depressed')">
                    <i class="bi bi-cloud-rain me-1"></i>I feel depressed
                </button>
                <button class="quick-action-btn" onclick="sendQuickMessage('Coping strategies')">
                    <i class="bi bi-lightbulb me-1"></i>Coping strategies
                </button>
                <button class="quick-action-btn" onclick="sendQuickMessage('Book appointment')">
                    <i class="bi bi-calendar-plus me-1"></i>Book appointment
                </button>
            </div>

            <!-- Input Area -->
            <div class="chat-input-area">
                <div class="chat-input-wrapper">
                    <input 
                        type="text" 
                        id="userInput" 
                        class="chat-input" 
                        placeholder="Type your message here..."
                        onkeypress="handleKeyPress(event)"
                        autocomplete="off"
                    >
                    <button class="send-button" id="sendButton" onclick="sendMessage()">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Set welcome message time
        document.getElementById('welcomeTime').textContent = getCurrentTime();

        // Rule-based response system
        const responseRules = {
            // Anxiety-related keywords
            anxiety: {
                keywords: ['anxious', 'anxiety', 'worried', 'worry', 'nervous', 'panic', 'overwhelmed'],
                responses: [
                    "I understand that you're experiencing anxiety, and I want you to know that your feelings are completely valid. Anxiety can be challenging to manage, but there are effective strategies that can help. Deep breathing exercises, such as the 4-7-8 technique, can help calm your nervous system. Would you like me to guide you through a breathing exercise, or would you prefer to explore other coping strategies?",
                    "Feeling anxious is a common experience, and it's important to acknowledge these feelings without judgment. When anxiety arises, grounding techniques can be very helpful - try identifying five things you can see, four you can touch, three you can hear, two you can smell, and one you can taste. This technique helps bring your attention to the present moment. Would you like to try this exercise now, or discuss other ways to manage anxiety?",
                    "Anxiety can feel overwhelming, but remember that these feelings are temporary and manageable. Progressive muscle relaxation is another effective technique - you tense and then release different muscle groups in your body. Regular physical exercise, even a short walk, can also significantly reduce anxiety levels. Have you tried any of these techniques before? I can provide more detailed guidance if you'd like."
                ]
            },
            // Depression-related keywords
            depression: {
                keywords: ['depressed', 'depression', 'sad', 'hopeless', 'empty', 'worthless', 'suicidal'],
                responses: [
                    "I hear that you're experiencing feelings of depression, and I want you to know that you're not alone in this. Depression can make everything feel difficult, but it's important to remember that these feelings are treatable. Small steps like maintaining a routine, getting some sunlight, and staying connected with others can make a difference. Have you considered speaking with a professional counselor? They can provide personalized support and treatment options.",
                    "Depression is a serious condition that affects many people, and it's brave of you to reach out. While I can provide support and information, professional help is often essential for managing depression effectively. Our platform offers access to licensed counselors who specialize in treating depression. Would you like information on how to book an appointment, or would you prefer to discuss some immediate coping strategies first?",
                    "I understand that depression can make you feel isolated and hopeless, but please know that help is available. If you're having thoughts of self-harm or suicide, please contact emergency services immediately. For ongoing support, our counselors are trained to help with depression using evidence-based approaches. In the meantime, even small activities like listening to music or spending time in nature can provide some relief. Would you like to explore booking a session with a counselor?"
                ]
            },
            // Stress-related keywords
            stress: {
                keywords: ['stress', 'stressed', 'pressure', 'overwhelmed', 'burnout', 'tired'],
                responses: [
                    "Stress is a natural response to challenging situations, but when it becomes chronic, it can impact your well-being. Effective stress management often involves a combination of techniques. Time management, setting boundaries, and prioritizing self-care are crucial. Mindfulness meditation and regular breaks throughout your day can also help reduce stress levels. What specific situations are causing you stress? Understanding the source can help us develop targeted strategies.",
                    "Managing stress requires both immediate techniques and long-term strategies. In the moment, deep breathing, taking a short walk, or practicing the 5-4-3-2-1 grounding technique can help. For long-term stress management, consider establishing a regular sleep schedule, engaging in physical activity, and learning to say no when necessary. Would you like me to guide you through a quick stress-relief exercise, or discuss how to build better stress management habits?",
                    "Chronic stress can significantly impact your mental and physical health, so it's important to address it proactively. Creating a stress management plan that includes relaxation techniques, physical activity, and social support can be very effective. Our self-help tools section offers guided meditations and stress-reduction exercises. Additionally, speaking with a counselor can help you develop personalized stress management strategies. Would you like to explore any of these options?"
                ]
            },
            // Sleep-related keywords
            sleep: {
                keywords: ['sleep', 'insomnia', 'tired', 'exhausted', 'rest', 'wake'],
                responses: [
                    "Sleep is fundamental to mental health and well-being, and sleep difficulties can significantly impact your daily functioning. Good sleep hygiene includes maintaining a consistent sleep schedule, creating a relaxing bedtime routine, and ensuring your bedroom is cool, dark, and quiet. Avoiding screens before bed and limiting caffeine, especially in the afternoon, can also improve sleep quality. Are you experiencing difficulty falling asleep, staying asleep, or both?",
                    "Sleep problems are often connected to stress, anxiety, or depression, so addressing underlying mental health concerns can improve sleep. Relaxation techniques before bed, such as progressive muscle relaxation or guided meditation, can help prepare your mind and body for sleep. If sleep problems persist, it may be helpful to speak with a healthcare provider or counselor who can help identify and address the root causes. Would you like information on sleep hygiene practices or guidance on booking a consultation?",
                    "Inadequate sleep can worsen mental health symptoms, creating a cycle that's important to break. Establishing a wind-down routine an hour before bed, avoiding heavy meals and alcohol close to bedtime, and using your bed only for sleep can help improve sleep quality. If you're experiencing persistent sleep issues, our counselors can help you develop a personalized sleep improvement plan. Would you like to explore our resources or schedule a consultation?"
                ]
            },
            // Coping strategies
            coping: {
                keywords: ['coping', 'strategies', 'techniques', 'help', 'manage', 'deal with'],
                responses: [
                    "There are many effective coping strategies you can use to manage difficult emotions and situations. Deep breathing exercises, mindfulness meditation, and progressive muscle relaxation are excellent for immediate relief. Journaling your thoughts and feelings can help you process emotions, while physical exercise releases endorphins that improve mood. Would you like me to guide you through a specific technique, or would you prefer to explore our self-help tools section?",
                    "Coping strategies work best when tailored to your individual needs and situation. Some people find relief through creative activities like art or music, while others prefer physical activities or social connection. Cognitive techniques, such as challenging negative thoughts, can also be very effective. Our platform offers various self-help tools and resources. Would you like information on specific techniques, or would you prefer to discuss what might work best for your situation?",
                    "Building a toolkit of coping strategies is important for managing mental health challenges. Different strategies work for different situations - you might use breathing exercises for anxiety, physical activity for stress, or creative expression for processing emotions. Our counselors can help you identify and develop coping strategies that work best for you. Would you like to explore our self-help resources, or would you prefer to schedule a session with a counselor to develop a personalized coping plan?"
                ]
            },
            // Appointment booking
            appointment: {
                keywords: ['appointment', 'book', 'counselor', 'therapist', 'session', 'consultation', 'professional'],
                responses: [
                    "Booking an appointment with a licensed counselor is a positive step toward improving your mental health. Our counselors are trained professionals who can provide personalized support and evidence-based treatments. To book an appointment, you can visit the 'Book Appointment' section in your dashboard, where you'll be able to view available counselors, their specializations, and schedule a session that works for you. Would you like me to guide you through the booking process, or do you have questions about what to expect in a counseling session?",
                    "Speaking with a professional counselor can provide you with specialized support and guidance tailored to your needs. Our platform offers access to licensed mental health professionals who specialize in various areas, including anxiety, depression, stress management, and more. When you're ready to book, simply navigate to the appointment booking section in your dashboard. Many clients find that having a regular counseling session provides valuable support and tools for managing their mental health. Would you like more information about our counselors or the booking process?",
                    "Professional counseling can be an invaluable resource for mental health support. Our counselors use evidence-based approaches to help clients develop coping strategies, process emotions, and work toward their mental health goals. Booking is straightforward through your dashboard's appointment section. If you're unsure about counseling or have concerns, I'm happy to address any questions you might have. Would you like to proceed with booking, or would you prefer to learn more about what counseling involves first?"
                ]
            },
            // General support
            general: {
                keywords: ['hello', 'hi', 'help', 'support', 'thanks', 'thank you'],
                responses: [
                    "I'm here to support you in any way I can. Whether you're dealing with anxiety, stress, depression, or just need someone to talk to, I'm available 24/7. Feel free to share what's on your mind, ask questions about mental health, or explore our resources. How can I assist you today?",
                    "Thank you for reaching out. I'm designed to provide support, information, and guidance on mental health topics. I can help you understand different mental health conditions, discuss coping strategies, provide information about our services, or simply listen. What would be most helpful for you right now?",
                    "I'm glad you're here. Taking care of your mental health is important, and I'm available to help. Whether you need immediate support, information about our services, or guidance on mental health topics, I'm here for you. Feel free to share what you're experiencing or ask any questions you might have."
                ]
            }
        };

        // Get response based on user input
        function getResponse(userMessage) {
            const lowerMessage = userMessage.toLowerCase();
            
            // Check each category
            for (const [category, data] of Object.entries(responseRules)) {
                for (const keyword of data.keywords) {
                    if (lowerMessage.includes(keyword)) {
                        const responses = data.responses;
                        return responses[Math.floor(Math.random() * responses.length)];
                    }
                }
            }
            
            // Default response if no keywords match
            return "Thank you for sharing that with me. I understand that you're going through something, and I want to help. Could you tell me a bit more about what you're experiencing? This will help me provide you with more specific support and guidance. You can also explore our self-help tools or consider booking an appointment with a counselor for more personalized assistance.";
        }

        // Send message
        function sendMessage() {
            const input = document.getElementById('userInput');
            const message = input.value.trim();
            
            if (!message) return;
            
            // Disable input while processing
            input.disabled = true;
            document.getElementById('sendButton').disabled = true;
            
            // Add user message
            addMessage('user', message);
            input.value = '';
            
            // Hide quick actions after first message
            document.getElementById('quickActions').style.display = 'none';
            
            // Show typing indicator
            showTypingIndicator();
            
            // Get and display bot response
            setTimeout(() => {
                hideTypingIndicator();
                const response = getResponse(message);
                addMessage('bot', response);
                
                // Re-enable input
                input.disabled = false;
                document.getElementById('sendButton').disabled = false;
                input.focus();
            }, 1500 + Math.random() * 1000); // Simulate thinking time
        }

        // Send quick message
        function sendQuickMessage(message) {
            document.getElementById('userInput').value = message;
            sendMessage();
        }

        // Add message to chat
        function addMessage(type, text) {
            const messagesDiv = document.getElementById('chatMessages');
            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${type}`;
            
            const avatarIcon = type === 'bot' ? 'bi-robot' : 'bi-person-fill';
            
            messageDiv.innerHTML = `
                <div class="message-avatar">
                    <i class="bi ${avatarIcon}"></i>
                </div>
                <div>
                    <div class="message-content">${text}</div>
                    <div class="message-time">${getCurrentTime()}</div>
                </div>
            `;
            
            messagesDiv.appendChild(messageDiv);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        // Show typing indicator
        function showTypingIndicator() {
            document.getElementById('typingIndicator').classList.add('active');
            const messagesDiv = document.getElementById('chatMessages');
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        // Hide typing indicator
        function hideTypingIndicator() {
            document.getElementById('typingIndicator').classList.remove('active');
        }

        // Get current time
        function getCurrentTime() {
            const now = new Date();
            return now.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
        }

        // Handle Enter key
        function handleKeyPress(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                sendMessage();
            }
        }

        // Focus input on load
        window.addEventListener('DOMContentLoaded', function() {
            document.getElementById('userInput').focus();
        });
    </script>
</body>
</html>
