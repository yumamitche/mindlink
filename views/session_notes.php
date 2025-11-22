<?php
/**
 * Session Notes Page (Counselor)
 * Modern, minimalist design matching chatbot.php style
 */

require_once '../php/config.php';
require_once '../php/subscription_check.php';

if (!isset($_SESSION['counselor_id']) || $_SESSION['user_type'] !== 'counselor') {
    header("Location: counselor_login.php");
    exit();
}

$counselor_id = $_SESSION['counselor_id'];
$counselor_name = $_SESSION['counselor_name'] ?? 'Counselor';
$is_subscribed = checkCounselorSubscription($counselor_id);

// Get clients for dropdown and session notes
try {
    $conn = getDBConnection();
    
    // Get clients for dropdown
    $stmt = $conn->prepare("
        SELECT DISTINCT c.id, c.name
        FROM clients c
        JOIN appointments a ON c.id = a.client_id
        WHERE a.counselor_id = ?
        ORDER BY c.name
    ");
    $stmt->execute([$counselor_id]);
    $clients = $stmt->fetchAll();
    
    // Get session notes
    $stmt = $conn->prepare("
        SELECT sn.*, c.name as client_name
        FROM session_notes sn
        JOIN clients c ON sn.client_id = c.id
        WHERE sn.counselor_id = ?
        ORDER BY sn.created_at DESC
        LIMIT 20
    ");
    $stmt->execute([$counselor_id]);
    $notes = $stmt->fetchAll();
} catch (PDOException $e) {
    $clients = [];
    $notes = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Notes - MindLink</title>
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

        /* Main Container */
        .notes-wrapper {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Page Header */
        .page-header {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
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

        /* Form Container */
        .form-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }

        .form-container h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-group .required {
            color: #E74C3C;
        }

        .form-group select,
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: var(--bg-light);
            font-family: inherit;
        }

        .form-group select:focus,
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: white;
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        .btn-primary {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(127, 179, 211, 0.4);
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .alert-error {
            background: #FEE;
            border: 1px solid #FCC;
            color: #C33;
        }

        .alert-success {
            background: #EFE;
            border: 1px solid #CFC;
            color: #3C3;
        }

        /* Notes List */
        .notes-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .note-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .note-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--gradient);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .note-card:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-blue);
        }

        .note-card:hover::before {
            transform: scaleY(1);
        }

        .note-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .note-client {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .note-date {
            color: var(--text-secondary);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .note-content {
            color: var(--text-primary);
            line-height: 1.8;
            white-space: pre-wrap;
            font-size: 0.95rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-secondary);
        }

        .empty-state-icon {
            width: 80px;
            height: 80px;
            background: var(--bg-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: var(--primary-blue);
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-secondary);
        }

        /* Subscription Banner */
        .subscription-banner {
            background: linear-gradient(135deg, rgba(255, 165, 0, 0.1) 0%, rgba(255, 140, 0, 0.1) 100%);
            border: 2px solid #FFA500;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .notes-wrapper {
                margin: 1rem auto;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .form-container {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <a href="counselor_dashboard.php" class="navbar-brand">
                    <i class="bi bi-arrow-left me-2"></i>MindLink
                </a>
                <span class="text-muted" style="font-size: 0.9rem;">
                    <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($counselor_name); ?>
                </span>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="notes-wrapper">
        <!-- Page Header -->
        <div class="page-header" data-aos="fade-up">
            <h1><i class="bi bi-file-text me-2"></i>Session Notes</h1>
            <p>Create and manage session notes for your clients</p>
        </div>

        <!-- Subscription Banner -->
        <?php if (!$is_subscribed): ?>
            <div class="subscription-banner" data-aos="fade-up" data-aos-delay="100">
                <?php showSubscriptionPrompt(); ?>
            </div>
        <?php endif; ?>

        <!-- Add Note Form -->
        <div class="form-container" data-aos="fade-up" data-aos-delay="200">
            <h3><i class="bi bi-plus-circle me-2"></i>Add New Session Note</h3>
            
            <?php
            if (isset($_SESSION['note_error'])) {
                echo '<div class="alert alert-error"><i class="bi bi-exclamation-circle me-2"></i>' . htmlspecialchars($_SESSION['note_error']) . '</div>';
                unset($_SESSION['note_error']);
            }
            if (isset($_SESSION['note_success'])) {
                echo '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>' . htmlspecialchars($_SESSION['note_success']) . '</div>';
                unset($_SESSION['note_success']);
            }
            ?>

            <form action="../php/save_session_note.php" method="POST">
                <div class="form-group">
                    <label for="client_id"><i class="bi bi-person me-1"></i>Client <span class="required">*</span></label>
                    <select id="client_id" name="client_id" required>
                        <option value="">Select a client</option>
                        <?php foreach ($clients as $client): ?>
                            <option value="<?php echo $client['id']; ?>">
                                <?php echo htmlspecialchars($client['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="appointment_id"><i class="bi bi-calendar me-1"></i>Appointment (Optional)</label>
                    <input type="number" id="appointment_id" name="appointment_id" placeholder="Appointment ID if applicable">
                </div>

                <div class="form-group">
                    <label for="notes"><i class="bi bi-sticky me-1"></i>Notes <span class="required">*</span></label>
                    <textarea id="notes" name="notes" rows="8" required placeholder="Enter session notes here..."></textarea>
                </div>

                <button type="submit" class="btn-primary">
                    <i class="bi bi-save me-2"></i>Save Note
                </button>
            </form>
        </div>

        <!-- Recent Notes -->
        <div class="form-container" data-aos="fade-up" data-aos-delay="300">
            <h3><i class="bi bi-clock-history me-2"></i>Recent Session Notes</h3>
            <?php if (empty($notes)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="bi bi-file-text"></i>
                    </div>
                    <h3>No Session Notes Yet</h3>
                    <p>Start creating session notes to track your client sessions.</p>
                </div>
            <?php else: ?>
                <div class="notes-list">
                    <?php foreach ($notes as $note): ?>
                        <div class="note-card">
                            <div class="note-header">
                                <div class="note-client">
                                    <i class="bi bi-person-circle"></i>
                                    <?php echo htmlspecialchars($note['client_name']); ?>
                                </div>
                                <div class="note-date">
                                    <i class="bi bi-calendar3"></i>
                                    <?php echo date('M d, Y', strtotime($note['created_at'])); ?>
                                </div>
                            </div>
                            <div class="note-content">
                                <?php echo htmlspecialchars($note['notes']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });
    </script>
</body>
</html>

