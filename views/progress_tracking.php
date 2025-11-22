<?php
/**
 * Progress Tracking Page - Professional Mental Health Progress Monitoring
 */

session_start();
require_once '../php/config.php';

if (!isset($_SESSION['client_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: client_login.php");
    exit();
}

$client_id = $_SESSION['client_id'];
$client_name = $_SESSION['client_name'] ?? 'User';

// Get progress entries
try {
    $conn = getDBConnection();
    
    // Get all entries for chart
    $stmt = $conn->prepare("SELECT * FROM progress_entries WHERE client_id = ? ORDER BY created_at DESC");
    $stmt->execute([$client_id]);
    $all_entries = $stmt->fetchAll();
    
    // Get recent entries (last 10)
    $stmt = $conn->prepare("SELECT * FROM progress_entries WHERE client_id = ? ORDER BY created_at DESC LIMIT 10");
    $stmt->execute([$client_id]);
    $recent_entries = $stmt->fetchAll();
    
    // Calculate statistics
    $total_entries = count($all_entries);
    $avg_mood = $total_entries > 0 ? round(array_sum(array_column($all_entries, 'mood_rating')) / $total_entries, 1) : 0;
    
    // Get entries from last 30 days
    $stmt = $conn->prepare("SELECT * FROM progress_entries WHERE client_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) ORDER BY created_at ASC");
    $stmt->execute([$client_id]);
    $monthly_entries = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $all_entries = [];
    $recent_entries = [];
    $total_entries = 0;
    $avg_mood = 0;
    $monthly_entries = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress Tracking - MindLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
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
        .progress-wrapper {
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

        /* Statistics Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            background: var(--bg-light);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-blue);
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Main Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 992px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Card Styles */
        .content-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
        }

        .card-header h3 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        /* Mood Rating Input */
        .mood-rating-container {
            margin-bottom: 2rem;
        }

        .mood-scale {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .mood-option {
            flex: 1;
            text-align: center;
            cursor: pointer;
            padding: 0.75rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .mood-option:hover {
            background: var(--bg-light);
        }

        .mood-option input[type="radio"] {
            display: none;
        }

        .mood-option label {
            cursor: pointer;
            display: block;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .mood-option input[type="radio"]:checked + label {
            color: var(--primary-blue);
            font-weight: 600;
        }

        .mood-option input[type="radio"]:checked ~ .mood-circle {
            background: var(--gradient);
            border-color: var(--primary-blue);
            transform: scale(1.1);
        }

        .mood-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--bg-light);
            border: 2px solid var(--border-color);
            margin: 0.5rem auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--text-primary);
            transition: all 0.2s ease;
        }

        .mood-option input[type="radio"]:checked ~ .mood-circle {
            background: var(--gradient);
            color: white;
            border-color: var(--primary-blue);
        }

        .mood-labels {
            display: flex;
            justify-content: space-between;
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-textarea {
            width: 100%;
            padding: 1rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: inherit;
            resize: vertical;
            min-height: 120px;
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .btn-submit {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
        }

        /* Progress Entries */
        .entry-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            max-height: 500px;
            overflow-y: auto;
        }

        .entry-item {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.25rem;
            border-left: 3px solid var(--primary-blue);
            transition: all 0.2s ease;
        }

        .entry-item:hover {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .entry-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .entry-mood {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .mood-badge {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .entry-date {
            color: var(--text-secondary);
            font-size: 0.85rem;
        }

        .entry-notes {
            color: var(--text-primary);
            line-height: 1.6;
            font-size: 0.95rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-secondary);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--border-color);
            margin-bottom: 1rem;
        }

        /* Chart Container */
        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 1rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 3px solid;
        }

        .alert-success {
            background: rgba(168, 213, 186, 0.1);
            border-color: var(--soft-green);
            color: #2d5016;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            border-color: #DC3545;
            color: #721c24;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .progress-wrapper {
                margin: 1rem auto;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.75rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .mood-scale {
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .mood-option {
                flex: 0 0 calc(20% - 0.4rem);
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
    <div class="progress-wrapper">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="bi bi-graph-up me-2"></i>Progress Tracking</h1>
            <p>Monitor your mental health journey with detailed tracking and insights</p>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="stat-value"><?php echo $total_entries; ?></div>
                <div class="stat-label">Total Entries</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-heart-pulse"></i>
                </div>
                <div class="stat-value"><?php echo $avg_mood > 0 ? $avg_mood : 'N/A'; ?></div>
                <div class="stat-label">Average Mood Rating</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-value"><?php echo count($monthly_entries); ?></div>
                <div class="stat-label">Entries This Month</div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="content-grid">
            <!-- Add Entry Form -->
            <div class="content-card">
                <div class="card-header">
                    <h3><i class="bi bi-plus-circle me-2"></i>Add Progress Entry</h3>
                </div>

                <?php
                if (isset($_SESSION['progress_error'])) {
                    echo '<div class="alert alert-error"><i class="bi bi-exclamation-circle me-2"></i>' . htmlspecialchars($_SESSION['progress_error']) . '</div>';
                    unset($_SESSION['progress_error']);
                }
                if (isset($_SESSION['progress_success'])) {
                    echo '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>' . htmlspecialchars($_SESSION['progress_success']) . '</div>';
                    unset($_SESSION['progress_success']);
                }
                ?>

                <form action="../php/save_progress.php" method="POST" id="progressForm">
                    <div class="form-group">
                        <label class="form-label">Mood Rating</label>
                        <div class="mood-rating-container">
                            <div class="mood-scale">
                                <?php for ($i = 1; $i <= 10; $i++): ?>
                                    <div class="mood-option">
                                        <input type="radio" id="mood_<?php echo $i; ?>" name="mood_rating" value="<?php echo $i; ?>" <?php echo $i == 5 ? 'checked' : ''; ?>>
                                        <div class="mood-circle"><?php echo $i; ?></div>
                                        <label for="mood_<?php echo $i; ?>"><?php echo $i; ?></label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                            <div class="mood-labels">
                                <span>Very Low</span>
                                <span>Very High</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes">Reflection Notes (Optional)</label>
                        <textarea 
                            id="notes" 
                            name="notes" 
                            class="form-textarea" 
                            placeholder="How are you feeling today? What factors are influencing your mood? Any significant events or thoughts you'd like to record?"
                        ></textarea>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="bi bi-save me-2"></i>Save Progress Entry
                    </button>
                </form>
            </div>

            <!-- Progress Chart -->
            <div class="content-card">
                <div class="card-header">
                    <h3><i class="bi bi-bar-chart me-2"></i>Mood Trend</h3>
                </div>
                <div class="chart-container">
                    <canvas id="moodChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Entries -->
        <div class="content-card">
            <div class="card-header">
                <h3><i class="bi bi-clock-history me-2"></i>Recent Progress Entries</h3>
            </div>
            <div class="entry-list">
                <?php if (empty($recent_entries)): ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <p>No progress entries yet. Start tracking your journey today!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($recent_entries as $entry): ?>
                        <div class="entry-item">
                            <div class="entry-header">
                                <div class="entry-mood">
                                    <div class="mood-badge"><?php echo $entry['mood_rating']; ?></div>
                                    <strong>Mood Rating: <?php echo $entry['mood_rating']; ?>/10</strong>
                                </div>
                                <div class="entry-date">
                                    <i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($entry['created_at'])); ?>
                                    <span class="ms-2">
                                        <i class="bi bi-clock me-1"></i><?php echo date('g:i A', strtotime($entry['created_at'])); ?>
                                    </span>
                                </div>
                            </div>
                            <?php if (!empty($entry['notes'])): ?>
                                <div class="entry-notes">
                                    <?php echo nl2br(htmlspecialchars($entry['notes'])); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mood Chart
        const monthlyData = <?php echo json_encode($monthly_entries); ?>;
        
        const chartLabels = monthlyData.map(entry => {
            const date = new Date(entry.created_at);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        });
        
        const chartData = monthlyData.map(entry => entry.mood_rating);
        
        const ctx = document.getElementById('moodChart').getContext('2d');
        const moodChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Mood Rating',
                    data: chartData,
                    borderColor: '#7FB3D3',
                    backgroundColor: 'rgba(127, 179, 211, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#7FB3D3',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7,
                    pointHoverBackgroundColor: '#A8D5BA',
                    pointHoverBorderColor: '#7FB3D3'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(44, 62, 80, 0.9)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: '600'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Mood: ' + context.parsed.y + '/10';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 10,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(127, 179, 211, 0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
