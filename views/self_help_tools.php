<?php
/**
 * Self-Help Tools & Resources Page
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
    <title>Self-Help Tools - MindLink</title>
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

        /* Main Container */
        .tools-wrapper {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .page-header {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: var(--text-secondary);
            margin: 0;
        }

        /* Tools Grid */
        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        /* Tool Card */
        .tool-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            cursor: pointer;
        }

        .tool-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-blue);
        }

        .tool-icon {
            width: 56px;
            height: 56px;
            background: var(--bg-light);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-blue);
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
        }

        .tool-card:hover .tool-icon {
            background: var(--gradient);
            border-color: transparent;
            color: white;
        }

        .tool-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
        }

        .tool-card p {
            color: var(--text-secondary);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex: 1;
        }

        .tool-button {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
        }

        .tool-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 16px;
            border: 1px solid var(--border-color);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem 2rem;
        }

        .modal-header .modal-title {
            font-weight: 600;
            color: var(--text-primary);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
            padding: 1.5rem 2rem;
        }

        /* Breathing Exercise */
        .breathing-circle {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: var(--gradient);
            margin: 2rem auto;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            transition: transform 0.3s ease;
        }

        .breathing-circle.breathing-in {
            animation: breatheIn 4s ease-in-out;
        }

        .breathing-circle.hold {
            animation: hold 4s ease-in-out;
        }

        .breathing-circle.breathing-out {
            animation: breatheOut 4s ease-in-out;
        }

        @keyframes breatheIn {
            from { transform: scale(0.8); }
            to { transform: scale(1.2); }
        }

        @keyframes hold {
            from { transform: scale(1.2); }
            to { transform: scale(1.2); }
        }

        @keyframes breatheOut {
            from { transform: scale(1.2); }
            to { transform: scale(0.8); }
        }

        .breathing-instructions {
            text-align: center;
            color: var(--text-secondary);
            margin-top: 1rem;
        }

        /* Journaling */
        .journal-prompt {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 3px solid var(--primary-blue);
        }

        .journal-prompt h5 {
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .journal-textarea {
            width: 100%;
            min-height: 200px;
            padding: 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: inherit;
            resize: vertical;
        }

        .journal-textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        /* Meditation Timer */
        .meditation-timer {
            text-align: center;
            padding: 2rem 0;
        }

        .timer-display {
            font-size: 4rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin: 2rem 0;
        }

        .timer-controls {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .timer-button {
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .timer-button.start {
            background: var(--gradient);
            color: white;
        }

        .timer-button.pause {
            background: #FFA500;
            color: white;
        }

        .timer-button.reset {
            background: var(--bg-light);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }

        /* Coping Strategies */
        .strategy-item {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 3px solid var(--soft-green);
        }

        .strategy-item h5 {
            color: var(--text-primary);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .strategy-item p {
            color: var(--text-secondary);
            margin: 0;
            line-height: 1.6;
        }

        /* Educational Resources */
        .resource-item {
            padding: 1.25rem;
            border-bottom: 1px solid var(--border-color);
            transition: all 0.2s ease;
        }

        .resource-item:hover {
            background: var(--bg-light);
        }

        .resource-item:last-child {
            border-bottom: none;
        }

        .resource-item h5 {
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .resource-item p {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Goal Setting */
        .goal-form {
            margin-top: 1.5rem;
        }

        .goal-input {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            margin-bottom: 1rem;
        }

        .goal-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .goal-list {
            margin-top: 1.5rem;
        }

        .goal-item {
            background: var(--bg-light);
            border-radius: 8px;
            padding: 1rem 1.25rem;
            margin-bottom: 0.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .goal-item span {
            color: var(--text-primary);
        }

        .goal-item button {
            background: transparent;
            border: none;
            color: #DC3545;
            cursor: pointer;
            padding: 0.25rem 0.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .tools-grid {
                grid-template-columns: 1fr;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.75rem;
            }

            .breathing-circle {
                width: 150px;
                height: 150px;
                font-size: 1.25rem;
            }

            .timer-display {
                font-size: 3rem;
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

    <!-- Main Content -->
    <div class="tools-wrapper">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="bi bi-tools me-2"></i>Self-Help Tools & Resources</h1>
            <p>Explore evidence-based tools and techniques to support your mental health journey</p>
        </div>

        <!-- Tools Grid -->
        <div class="tools-grid">
            <!-- Breathing Exercises -->
            <div class="tool-card" onclick="openTool('breathing')">
                <div class="tool-icon">
                    <i class="bi bi-wind"></i>
                </div>
                <h3>Breathing Exercises</h3>
                <p>Guided breathing techniques to help reduce stress, anxiety, and promote relaxation through controlled breathing patterns.</p>
                <button class="tool-button" onclick="event.stopPropagation(); openTool('breathing')">
                    <i class="bi bi-play-circle me-2"></i>Start Exercise
                </button>
            </div>

            <!-- Journaling -->
            <div class="tool-card" onclick="openTool('journaling')">
                <div class="tool-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <h3>Journaling</h3>
                <p>Express your thoughts and feelings through guided journaling prompts designed to promote self-reflection and emotional processing.</p>
                <button class="tool-button" onclick="event.stopPropagation(); openTool('journaling')">
                    <i class="bi bi-pencil-square me-2"></i>Start Journaling
                </button>
            </div>

            <!-- Meditation -->
            <div class="tool-card" onclick="openTool('meditation')">
                <div class="tool-icon">
                    <i class="bi bi-heart-pulse"></i>
                </div>
                <h3>Meditation</h3>
                <p>Guided meditation sessions with customizable timers for relaxation, mindfulness, and stress reduction.</p>
                <button class="tool-button" onclick="event.stopPropagation(); openTool('meditation')">
                    <i class="bi bi-clock me-2"></i>Start Meditation
                </button>
            </div>

            <!-- Coping Strategies -->
            <div class="tool-card" onclick="openTool('coping')">
                <div class="tool-icon">
                    <i class="bi bi-lightbulb"></i>
                </div>
                <h3>Coping Strategies</h3>
                <p>Learn evidence-based coping techniques and strategies for managing stress, anxiety, and difficult emotions effectively.</p>
                <button class="tool-button" onclick="event.stopPropagation(); openTool('coping')">
                    <i class="bi bi-book me-2"></i>View Strategies
                </button>
            </div>

            <!-- Educational Resources -->
            <div class="tool-card" onclick="openTool('resources')">
                <div class="tool-icon">
                    <i class="bi bi-book"></i>
                </div>
                <h3>Educational Resources</h3>
                <p>Access articles, guides, and resources about mental health, wellness, and evidence-based treatment approaches.</p>
                <button class="tool-button" onclick="event.stopPropagation(); openTool('resources')">
                    <i class="bi bi-folder-open me-2"></i>Browse Resources
                </button>
            </div>

            <!-- Goal Setting -->
            <div class="tool-card" onclick="openTool('goals')">
                <div class="tool-icon">
                    <i class="bi bi-bullseye"></i>
                </div>
                <h3>Goal Setting</h3>
                <p>Set and track personal wellness goals for your mental health journey with our goal-setting and tracking system.</p>
                <button class="tool-button" onclick="event.stopPropagation(); openTool('goals')">
                    <i class="bi bi-plus-circle me-2"></i>Set Goals
                </button>
            </div>
        </div>
    </div>

    <!-- Breathing Exercise Modal -->
    <div class="modal fade" id="breathingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-wind me-2"></i>Breathing Exercise</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="breathing-circle" id="breathingCircle">
                        <span id="breathingText">Ready</span>
                    </div>
                    <div class="breathing-instructions" id="breathingInstructions">
                        Click Start to begin the 4-7-8 breathing exercise
                    </div>
                    <div class="text-center mt-4">
                        <button class="timer-button start" onclick="startBreathing()" id="breathingStartBtn">Start</button>
                        <button class="timer-button pause" onclick="stopBreathing()" id="breathingStopBtn" style="display: none;">Stop</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Journaling Modal -->
    <div class="modal fade" id="journalingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-journal-text me-2"></i>Journaling</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="journal-prompt" id="journalPrompt">
                        <h5><i class="bi bi-quote me-2"></i>Today's Prompt</h5>
                        <p id="promptText">How are you feeling right now? Take a moment to describe your current emotional state and what might be contributing to it.</p>
                    </div>
                    <textarea class="journal-textarea" id="journalText" placeholder="Write your thoughts here..."></textarea>
                    <div class="mt-3">
                        <button class="btn btn-sm btn-outline-secondary" onclick="newPrompt()">
                            <i class="bi bi-arrow-clockwise me-1"></i>New Prompt
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="saveJournal()">
                        <i class="bi bi-save me-2"></i>Save Entry
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Meditation Modal -->
    <div class="modal fade" id="meditationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-heart-pulse me-2"></i>Meditation Timer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="meditation-timer">
                        <div class="timer-display" id="timerDisplay">05:00</div>
                        <div class="timer-controls">
                            <button class="timer-button start" onclick="startTimer()" id="timerStartBtn">Start</button>
                            <button class="timer-button pause" onclick="pauseTimer()" id="timerPauseBtn" style="display: none;">Pause</button>
                            <button class="timer-button reset" onclick="resetTimer()" id="timerResetBtn">Reset</button>
                        </div>
                        <div class="mt-4">
                            <label class="form-label">Set Duration (minutes)</label>
                            <select class="form-select" id="timerDuration" onchange="setTimerDuration()">
                                <option value="5">5 minutes</option>
                                <option value="10" selected>10 minutes</option>
                                <option value="15">15 minutes</option>
                                <option value="20">20 minutes</option>
                                <option value="30">30 minutes</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Coping Strategies Modal -->
    <div class="modal fade" id="copingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-lightbulb me-2"></i>Coping Strategies</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="strategy-item">
                        <h5><i class="bi bi-wind"></i>Deep Breathing</h5>
                        <p>Practice the 4-7-8 technique: Inhale for 4 counts, hold for 7, exhale for 8. Repeat 4-8 times. This activates your parasympathetic nervous system and promotes relaxation.</p>
                    </div>
                    <div class="strategy-item">
                        <h5><i class="bi bi-activity"></i>Progressive Muscle Relaxation</h5>
                        <p>Tense and release different muscle groups starting from your toes and working up to your head. Hold tension for 5 seconds, then release. This helps reduce physical tension and stress.</p>
                    </div>
                    <div class="strategy-item">
                        <h5><i class="bi bi-eye"></i>Grounding Techniques</h5>
                        <p>Use the 5-4-3-2-1 method: Identify 5 things you see, 4 you can touch, 3 you hear, 2 you smell, and 1 you taste. This brings your attention to the present moment.</p>
                    </div>
                    <div class="strategy-item">
                        <h5><i class="bi bi-heart"></i>Self-Compassion</h5>
                        <p>Practice speaking to yourself with kindness and understanding, as you would to a friend. Acknowledge your feelings without judgment and remind yourself that difficult emotions are temporary.</p>
                    </div>
                    <div class="strategy-item">
                        <h5><i class="bi bi-people"></i>Social Support</h5>
                        <p>Reach out to trusted friends, family members, or support groups. Sharing your feelings with others can provide emotional relief and perspective. You don't have to face challenges alone.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Educational Resources Modal -->
    <div class="modal fade" id="resourcesModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-book me-2"></i>Educational Resources</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="resource-item">
                        <h5><i class="bi bi-file-text me-2"></i>Understanding Anxiety</h5>
                        <p>Learn about the symptoms, causes, and evidence-based treatments for anxiety disorders. Includes information on cognitive-behavioral therapy, medication options, and lifestyle changes.</p>
                    </div>
                    <div class="resource-item">
                        <h5><i class="bi bi-file-text me-2"></i>Managing Depression</h5>
                        <p>Comprehensive guide to understanding depression, including symptoms, risk factors, and treatment approaches. Covers psychotherapy, medication, and self-care strategies.</p>
                    </div>
                    <div class="resource-item">
                        <h5><i class="bi bi-file-text me-2"></i>Stress Management</h5>
                        <p>Evidence-based techniques for managing stress, including time management, boundary setting, relaxation techniques, and building resilience.</p>
                    </div>
                    <div class="resource-item">
                        <h5><i class="bi bi-file-text me-2"></i>Sleep Hygiene</h5>
                        <p>Learn about the importance of sleep for mental health and practical strategies for improving sleep quality, including establishing routines and creating optimal sleep environments.</p>
                    </div>
                    <div class="resource-item">
                        <h5><i class="bi bi-file-text me-2"></i>Mindfulness & Meditation</h5>
                        <p>Introduction to mindfulness practices and meditation techniques. Includes guided exercises and information on how mindfulness can improve mental well-being.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Goal Setting Modal -->
    <div class="modal fade" id="goalsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-bullseye me-2"></i>Goal Setting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form class="goal-form" onsubmit="addGoal(event)">
                        <input type="text" class="goal-input" id="goalInput" placeholder="Enter your wellness goal..." required>
                        <button type="submit" class="tool-button">
                            <i class="bi bi-plus-circle me-2"></i>Add Goal
                        </button>
                    </form>
                    <div class="goal-list" id="goalList">
                        <p class="text-muted text-center" id="noGoals">No goals set yet. Add your first goal above!</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Tool Modals
        const modals = {
            'breathing': new bootstrap.Modal(document.getElementById('breathingModal')),
            'journaling': new bootstrap.Modal(document.getElementById('journalingModal')),
            'meditation': new bootstrap.Modal(document.getElementById('meditationModal')),
            'coping': new bootstrap.Modal(document.getElementById('copingModal')),
            'resources': new bootstrap.Modal(document.getElementById('resourcesModal')),
            'goals': new bootstrap.Modal(document.getElementById('goalsModal'))
        };

        function openTool(tool) {
            modals[tool].show();
        }

        // Breathing Exercise
        let breathingInterval = null;
        let breathingPhase = 0; // 0: ready, 1: in, 2: hold, 3: out

        function startBreathing() {
            const circle = document.getElementById('breathingCircle');
            const text = document.getElementById('breathingText');
            const instructions = document.getElementById('breathingInstructions');
            const startBtn = document.getElementById('breathingStartBtn');
            const stopBtn = document.getElementById('breathingStopBtn');

            startBtn.style.display = 'none';
            stopBtn.style.display = 'inline-block';

            function breathingCycle() {
                // Breathe In (4 seconds)
                circle.className = 'breathing-circle breathing-in';
                text.textContent = 'Breathe In';
                instructions.textContent = 'Inhale slowly through your nose for 4 counts...';
                breathingPhase = 1;

                setTimeout(() => {
                    // Hold (4 seconds)
                    circle.className = 'breathing-circle hold';
                    text.textContent = 'Hold';
                    instructions.textContent = 'Hold your breath for 4 counts...';
                    breathingPhase = 2;

                    setTimeout(() => {
                        // Breathe Out (8 seconds)
                        circle.className = 'breathing-circle breathing-out';
                        text.textContent = 'Breathe Out';
                        instructions.textContent = 'Exhale slowly through your mouth for 8 counts...';
                        breathingPhase = 3;

                        setTimeout(() => {
                            breathingCycle();
                        }, 8000);
                    }, 4000);
                }, 4000);
            }

            breathingCycle();
        }

        function stopBreathing() {
            const circle = document.getElementById('breathingCircle');
            const text = document.getElementById('breathingText');
            const instructions = document.getElementById('breathingInstructions');
            const startBtn = document.getElementById('breathingStartBtn');
            const stopBtn = document.getElementById('breathingStopBtn');

            circle.className = 'breathing-circle';
            text.textContent = 'Ready';
            instructions.textContent = 'Click Start to begin the 4-7-8 breathing exercise';
            startBtn.style.display = 'inline-block';
            stopBtn.style.display = 'none';
            breathingPhase = 0;
        }

        // Journaling
        const journalPrompts = [
            "How are you feeling right now? Take a moment to describe your current emotional state and what might be contributing to it.",
            "What are three things you're grateful for today? Reflect on why these things matter to you.",
            "Describe a recent challenge you faced. How did you handle it, and what did you learn from the experience?",
            "What are your current sources of stress? Write about how they affect you and what you might do to address them.",
            "Reflect on a recent positive experience. What made it meaningful, and how did it make you feel?",
            "What are your goals for this week? Write about what you hope to accomplish and why it matters to you.",
            "Describe a time when you showed yourself compassion. How can you practice more self-kindness?",
            "What activities or hobbies bring you joy? Write about why they're important to you and how you can incorporate them more into your life."
        ];

        function newPrompt() {
            const randomPrompt = journalPrompts[Math.floor(Math.random() * journalPrompts.length)];
            document.getElementById('promptText').textContent = randomPrompt;
            document.getElementById('journalText').value = '';
        }

        function saveJournal() {
            const text = document.getElementById('journalText').value.trim();
            if (!text) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Empty Entry',
                    text: 'Please write something before saving.',
                    confirmButtonColor: '#7FB3D3'
                });
                return;
            }
            Swal.fire({
                icon: 'success',
                title: 'Entry Saved',
                text: 'Your journal entry has been saved successfully.',
                confirmButtonColor: '#7FB3D3',
                timer: 2000
            });
            document.getElementById('journalText').value = '';
        }

        // Meditation Timer
        let timerInterval = null;
        let timerSeconds = 600; // 10 minutes default
        let timerRunning = false;

        function setTimerDuration() {
            const duration = parseInt(document.getElementById('timerDuration').value);
            timerSeconds = duration * 60;
            updateTimerDisplay();
            if (timerRunning) {
                pauseTimer();
            }
        }

        function updateTimerDisplay() {
            const minutes = Math.floor(timerSeconds / 60);
            const seconds = timerSeconds % 60;
            document.getElementById('timerDisplay').textContent = 
                `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        }

        function startTimer() {
            if (timerSeconds === 0) {
                timerSeconds = parseInt(document.getElementById('timerDuration').value) * 60;
            }
            timerRunning = true;
            document.getElementById('timerStartBtn').style.display = 'none';
            document.getElementById('timerPauseBtn').style.display = 'inline-block';

            timerInterval = setInterval(() => {
                timerSeconds--;
                updateTimerDisplay();
                if (timerSeconds === 0) {
                    pauseTimer();
                    Swal.fire({
                        icon: 'success',
                        title: 'Meditation Complete',
                        text: 'Great job completing your meditation session!',
                        confirmButtonColor: '#7FB3D3',
                        timer: 3000
                    });
                }
            }, 1000);
        }

        function pauseTimer() {
            timerRunning = false;
            clearInterval(timerInterval);
            document.getElementById('timerStartBtn').style.display = 'inline-block';
            document.getElementById('timerPauseBtn').style.display = 'none';
        }

        function resetTimer() {
            pauseTimer();
            timerSeconds = parseInt(document.getElementById('timerDuration').value) * 60;
            updateTimerDisplay();
        }

        // Goal Setting
        let goals = JSON.parse(localStorage.getItem('wellnessGoals')) || [];

        function loadGoals() {
            const goalList = document.getElementById('goalList');
            const noGoals = document.getElementById('noGoals');
            
            if (goals.length === 0) {
                noGoals.style.display = 'block';
                return;
            }
            
            noGoals.style.display = 'none';
            goalList.innerHTML = goals.map((goal, index) => `
                <div class="goal-item">
                    <span><i class="bi bi-check-circle me-2"></i>${goal}</span>
                    <button onclick="removeGoal(${index})" title="Remove goal">
                        <i class="bi bi-x-circle"></i>
                    </button>
                </div>
            `).join('');
        }

        function addGoal(event) {
            event.preventDefault();
            const input = document.getElementById('goalInput');
            const goal = input.value.trim();
            
            if (goal) {
                goals.push(goal);
                localStorage.setItem('wellnessGoals', JSON.stringify(goals));
                input.value = '';
                loadGoals();
                Swal.fire({
                    icon: 'success',
                    title: 'Goal Added',
                    text: 'Your wellness goal has been added successfully.',
                    confirmButtonColor: '#7FB3D3',
                    timer: 2000
                });
            }
        }

        function removeGoal(index) {
            goals.splice(index, 1);
            localStorage.setItem('wellnessGoals', JSON.stringify(goals));
            loadGoals();
        }

        // Initialize goals when modal opens
        document.getElementById('goalsModal').addEventListener('show.bs.modal', function() {
            loadGoals();
        });

        // Initialize timer display
        updateTimerDisplay();
    </script>
</body>
</html>
