<?php
/**
 * Appointments Page (Counselor)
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

// Get appointments
try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("
        SELECT a.*, c.name as client_name, c.email as client_email, c.contact as client_contact
        FROM appointments a
        JOIN clients c ON a.client_id = c.id
        WHERE a.counselor_id = ?
        ORDER BY a.appointment_date DESC
    ");
    $stmt->execute([$counselor_id]);
    $appointments = $stmt->fetchAll();
} catch (PDOException $e) {
    $appointments = [];
}

// Add static data for demonstration (10 appointments)
$static_appointments = [
    [
        'id' => 1001,
        'client_name' => 'Maria Santos',
        'client_email' => 'maria.santos@email.com',
        'client_contact' => '+63 912 345 6789',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('+2 days')),
        'status' => 'pending',
        'notes' => 'First consultation session'
    ],
    [
        'id' => 1002,
        'client_name' => 'John Dela Cruz',
        'client_email' => 'john.delacruz@email.com',
        'client_contact' => '+63 923 456 7890',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('+3 days')),
        'status' => 'pending',
        'notes' => 'Follow-up session'
    ],
    [
        'id' => 1003,
        'client_name' => 'Anna Garcia',
        'client_email' => 'anna.garcia@email.com',
        'client_contact' => '+63 934 567 8901',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('+1 day')),
        'status' => 'confirmed',
        'notes' => 'Regular therapy session'
    ],
    [
        'id' => 1004,
        'client_name' => 'Michael Reyes',
        'client_email' => 'michael.reyes@email.com',
        'client_contact' => '+63 945 678 9012',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('-1 day')),
        'status' => 'completed',
        'notes' => 'Completed session successfully'
    ],
    [
        'id' => 1005,
        'client_name' => 'Sarah Lopez',
        'client_email' => 'sarah.lopez@email.com',
        'client_contact' => '+63 956 789 0123',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('+5 days')),
        'status' => 'pending',
        'notes' => 'Initial assessment'
    ],
    [
        'id' => 1006,
        'client_name' => 'David Martinez',
        'client_email' => 'david.martinez@email.com',
        'client_contact' => '+63 967 890 1234',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('+4 days')),
        'status' => 'confirmed',
        'notes' => 'Group therapy session'
    ],
    [
        'id' => 1007,
        'client_name' => 'Jennifer Torres',
        'client_email' => 'jennifer.torres@email.com',
        'client_contact' => '+63 978 901 2345',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('-2 days')),
        'status' => 'completed',
        'notes' => 'Progress review session'
    ],
    [
        'id' => 1008,
        'client_name' => 'Robert Fernandez',
        'client_email' => 'robert.fernandez@email.com',
        'client_contact' => '+63 989 012 3456',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('+6 days')),
        'status' => 'pending',
        'notes' => 'New client consultation'
    ],
    [
        'id' => 1009,
        'client_name' => 'Lisa Rodriguez',
        'client_email' => 'lisa.rodriguez@email.com',
        'client_contact' => '+63 990 123 4567',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('-3 days')),
        'status' => 'cancelled',
        'notes' => 'Client cancelled appointment'
    ],
    [
        'id' => 1010,
        'client_name' => 'James Villanueva',
        'client_email' => 'james.villanueva@email.com',
        'client_contact' => '+63 901 234 5678',
        'appointment_date' => date('Y-m-d H:i:s', strtotime('+7 days')),
        'status' => 'confirmed',
        'notes' => 'Regular check-up session'
    ]
];

// Merge static appointments with database appointments
$all_appointments = array_merge($static_appointments, $appointments);

// Count appointments by status
$status_counts = [
    'pending' => 0,
    'confirmed' => 0,
    'completed' => 0,
    'cancelled' => 0
];
foreach ($all_appointments as $apt) {
    if (isset($status_counts[$apt['status']])) {
        $status_counts[$apt['status']]++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - MindLink</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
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
        .appointments-wrapper {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Header Section */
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

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-card.pending .stat-icon {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            color: white;
        }

        .stat-card.confirmed .stat-icon {
            background: linear-gradient(135deg, #A8D5BA 0%, #7FB3D3 100%);
            color: white;
        }

        .stat-card.completed .stat-icon {
            background: linear-gradient(135deg, #7FB3D3 0%, #5A9BC4 100%);
            color: white;
        }

        .stat-card.cancelled .stat-icon {
            background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%);
            color: white;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Appointments Container */
        .appointments-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            overflow: hidden;
        }

        .appointments-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            background: var(--bg-light);
        }

        .appointments-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        /* Custom Scrollbar */
        .table-wrapper::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        .table-wrapper::-webkit-scrollbar-track {
            background: transparent;
        }

        .table-wrapper::-webkit-scrollbar-thumb {
            background: rgba(127, 179, 211, 0.3);
            border-radius: 3px;
        }

        .table-wrapper::-webkit-scrollbar-thumb:hover {
            background: rgba(127, 179, 211, 0.5);
        }

        /* DataTable Styles */
        .table-wrapper {
            padding: 0;
        }

        .appointments-table {
            width: 100% !important;
            margin: 0;
            border-collapse: separate;
            border-spacing: 0;
        }

        .appointments-table thead {
            background: var(--bg-light);
        }

        .appointments-table thead th {
            padding: 1rem 1.25rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-primary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border-color);
            white-space: nowrap;
            background: var(--bg-light) !important;
        }

        .appointments-table tbody tr {
            transition: all 0.2s ease;
            border-bottom: 1px solid var(--border-color);
        }

        .appointments-table tbody tr:hover {
            background: var(--bg-light);
        }

        .appointments-table tbody tr:last-child {
            border-bottom: none;
        }

        .appointments-table tbody td {
            padding: 1.25rem 1.25rem;
            vertical-align: middle;
            color: var(--text-primary);
            font-size: 0.95rem;
            border-top: none !important;
        }

        /* DataTables Pagination */
        .dataTables_wrapper {
            padding: 1.5rem;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 1.5rem;
        }

        .dataTables_wrapper .dataTables_length label,
        .dataTables_wrapper .dataTables_filter label {
            font-size: 0.9rem;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .dataTables_wrapper .dataTables_length select {
            padding: 0.5rem 2rem 0.5rem 0.75rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.9rem;
            background: white;
            color: var(--text-primary);
            margin: 0 0.5rem;
            transition: all 0.2s ease;
        }

        .dataTables_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .dataTables_wrapper .dataTables_filter input {
            padding: 0.5rem 1rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.9rem;
            margin-left: 0.5rem;
            transition: all 0.2s ease;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .dataTables_wrapper .dataTables_paginate {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            background: white;
            color: var(--text-primary) !important;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: var(--bg-light);
            border-color: var(--primary-blue);
            color: var(--primary-blue) !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--gradient);
            border-color: transparent;
            color: white !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }

        .dataTables_wrapper .dataTables_info {
            padding-top: 1rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Remove default DataTables styling */
        .dataTables_wrapper .dataTables_processing {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
        }

        .client-info-cell {
            min-width: 200px;
        }

        .client-name {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .client-details {
            font-size: 0.85rem;
            color: var(--text-secondary);
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            margin-top: 0.5rem;
        }

        .client-details i {
            width: 14px;
            color: var(--primary-blue);
        }

        .date-time-cell {
            min-width: 180px;
        }

        .date-time {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .date-time .date {
            font-weight: 600;
            color: var(--text-primary);
        }

        .date-time .time {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .status-badge {
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            display: inline-block;
        }

        .status-badge.pending {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            color: white;
        }

        .status-badge.confirmed {
            background: linear-gradient(135deg, #A8D5BA 0%, #7FB3D3 100%);
            color: white;
        }

        .status-badge.completed {
            background: linear-gradient(135deg, #7FB3D3 0%, #5A9BC4 100%);
            color: white;
        }

        .status-badge.cancelled {
            background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%);
            color: white;
        }

        .notes-cell {
            max-width: 250px;
        }

        .notes-content {
            color: var(--text-secondary);
            font-size: 0.85rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .actions-cell {
            min-width: 200px;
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

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 0.4rem 0.8rem;
            border: none;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            white-space: nowrap;
        }

        .action-btn:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .action-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .btn-accept {
            background: linear-gradient(135deg, #A8D5BA 0%, #7FB3D3 100%);
            color: white;
        }

        .btn-reschedule {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            color: white;
        }

        .btn-done {
            background: linear-gradient(135deg, #7FB3D3 0%, #5A9BC4 100%);
            color: white;
        }

        .btn-missed {
            background: linear-gradient(135deg, #E74C3C 0%, #C0392B 100%);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .appointments-wrapper {
                margin: 1rem auto;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .appointments-table {
                font-size: 0.85rem;
            }

            .appointments-table thead th,
            .appointments-table tbody td {
                padding: 0.75rem 0.5rem;
            }

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                margin-bottom: 1rem;
            }

            .dataTables_wrapper .dataTables_length select,
            .dataTables_wrapper .dataTables_filter input {
                width: 100%;
                margin: 0.5rem 0;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
                justify-content: center;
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
    <div class="appointments-wrapper">
        <!-- Page Header -->
        <div class="page-header" data-aos="fade-up">
            <h1><i class="bi bi-calendar-check me-2"></i>Appointments</h1>
            <p>Manage and view all your client appointments</p>
        </div>

        <!-- Subscription Banner -->
        <?php if (!$is_subscribed): ?>
            <div class="subscription-banner" data-aos="fade-up" data-aos-delay="100">
                <?php showSubscriptionPrompt(); ?>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <?php if (!empty($all_appointments)): ?>
            <div class="stats-grid" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card pending">
                    <div class="stat-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div class="stat-value"><?php echo $status_counts['pending']; ?></div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-card confirmed">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $status_counts['confirmed']; ?></div>
                    <div class="stat-label">Confirmed</div>
                </div>
                <div class="stat-card completed">
                    <div class="stat-icon">
                        <i class="bi bi-check2-all"></i>
                    </div>
                    <div class="stat-value"><?php echo $status_counts['completed']; ?></div>
                    <div class="stat-label">Completed</div>
                </div>
                <div class="stat-card cancelled">
                    <div class="stat-icon">
                        <i class="bi bi-x-circle"></i>
                    </div>
                    <div class="stat-value"><?php echo $status_counts['cancelled']; ?></div>
                    <div class="stat-label">Cancelled</div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Appointments Container -->
        <div class="appointments-container" data-aos="fade-up" data-aos-delay="300">
            <div class="appointments-header">
                <h2><i class="bi bi-list-ul me-2"></i>All Appointments</h2>
            </div>
            <div class="table-wrapper">
                <?php if (empty($all_appointments)): ?>
                    <div class="empty-state" style="padding: 4rem 2rem;">
                        <div class="empty-state-icon">
                            <i class="bi bi-calendar-x"></i>
                        </div>
                        <h3>No Appointments Yet</h3>
                        <p>You don't have any scheduled appointments at the moment.</p>
                    </div>
                <?php else: ?>
                    <table id="appointmentsTable" class="appointments-table table table-hover">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_appointments as $apt): ?>
                                <tr data-appointment-id="<?php echo $apt['id']; ?>" class="status-<?php echo htmlspecialchars($apt['status']); ?>">
                                    <td class="client-info-cell">
                                        <div class="client-name">
                                            <i class="bi bi-person-circle"></i>
                                            <?php echo htmlspecialchars($apt['client_name']); ?>
                                        </div>
                                        <div class="client-details">
                                            <div>
                                                <i class="bi bi-envelope"></i>
                                                <?php echo htmlspecialchars($apt['client_email']); ?>
                                            </div>
                                            <div>
                                                <i class="bi bi-telephone"></i>
                                                <?php echo htmlspecialchars($apt['client_contact']); ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="date-time-cell">
                                        <div class="date-time">
                                            <span class="date">
                                                <i class="bi bi-calendar-event me-1"></i>
                                                <?php echo date('F d, Y', strtotime($apt['appointment_date'])); ?>
                                            </span>
                                            <span class="time">
                                                <i class="bi bi-clock me-1"></i>
                                                <?php echo date('g:i A', strtotime($apt['appointment_date'])); ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="status-badge <?php echo htmlspecialchars($apt['status']); ?>" id="status-badge-<?php echo $apt['id']; ?>">
                                            <?php echo htmlspecialchars(ucfirst($apt['status'])); ?>
                                        </span>
                                    </td>
                                    <td class="notes-cell">
                                        <?php if (!empty($apt['notes'])): ?>
                                            <div class="notes-content" title="<?php echo htmlspecialchars($apt['notes']); ?>">
                                                <?php echo htmlspecialchars($apt['notes']); ?>
                                            </div>
                                        <?php else: ?>
                                            <span style="color: var(--text-secondary); font-style: italic;">No notes</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions-cell">
                                        <div class="action-buttons">
                                            <?php if ($apt['status'] === 'pending'): ?>
                                                <button class="action-btn btn-accept" onclick="handleAccept(<?php echo $apt['id']; ?>)">
                                                    <i class="bi bi-check-circle"></i>Accept
                                                </button>
                                                <button class="action-btn btn-reschedule" onclick="handleReschedule(<?php echo $apt['id']; ?>)">
                                                    <i class="bi bi-calendar-event"></i>Reschedule
                                                </button>
                                            <?php elseif ($apt['status'] === 'confirmed'): ?>
                                                <button class="action-btn btn-done" onclick="handleDone(<?php echo $apt['id']; ?>)">
                                                    <i class="bi bi-check2-all"></i>Done
                                                </button>
                                                <button class="action-btn btn-missed" onclick="handleMissed(<?php echo $apt['id']; ?>)">
                                                    <i class="bi bi-x-circle"></i>Missed
                                                </button>
                                            <?php elseif ($apt['status'] === 'completed'): ?>
                                                <button class="action-btn btn-done" disabled>
                                                    <i class="bi bi-check2-all"></i>Completed
                                                </button>
                                            <?php elseif ($apt['status'] === 'cancelled'): ?>
                                                <button class="action-btn btn-missed" disabled>
                                                    <i class="bi bi-x-circle"></i>Cancelled
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- DataTables JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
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

        // Initialize DataTable
        let appointmentsTable;
        $(document).ready(function() {
            appointmentsTable = $('#appointmentsTable').DataTable({
                pageLength: 5,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "All"]],
                order: [[1, 'desc']], // Sort by date descending
                responsive: true,
                language: {
                    search: "",
                    searchPlaceholder: "Search appointments...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ appointments",
                    infoEmpty: "No appointments available",
                    infoFiltered: "(filtered from _MAX_ total appointments)",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: '<i class="bi bi-chevron-right"></i>',
                        previous: '<i class="bi bi-chevron-left"></i>'
                    },
                    emptyTable: "No appointments available"
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                drawCallback: function() {
                    // Re-initialize action button handlers after table redraw
                    initializeActionButtons();
                }
            });
        });

        // Initialize action buttons after table draw
        function initializeActionButtons() {
            // Action buttons are already initialized via onclick handlers
            // This function can be used for additional setup if needed
        }

        // Update status counts
        function updateStatusCounts() {
            const rows = document.querySelectorAll('tbody tr[data-appointment-id]');
            const counts = {
                pending: 0,
                confirmed: 0,
                completed: 0,
                cancelled: 0
            };

            rows.forEach(row => {
                const badge = row.querySelector('.status-badge');
                if (badge) {
                    const status = badge.classList.contains('pending') ? 'pending' :
                                  badge.classList.contains('confirmed') ? 'confirmed' :
                                  badge.classList.contains('completed') ? 'completed' :
                                  badge.classList.contains('cancelled') ? 'cancelled' : null;
                    if (status) counts[status]++;
                }
            });

            // Update stat cards
            document.querySelectorAll('.stat-card').forEach(statCard => {
                const label = statCard.querySelector('.stat-label').textContent.trim().toLowerCase();
                const valueElement = statCard.querySelector('.stat-value');
                if (label === 'pending') valueElement.textContent = counts.pending;
                else if (label === 'confirmed') valueElement.textContent = counts.confirmed;
                else if (label === 'completed') valueElement.textContent = counts.completed;
                else if (label === 'cancelled') valueElement.textContent = counts.cancelled;
            });
        }

        // Update appointment row status
        function updateAppointmentStatus(appointmentId, newStatus) {
            const row = document.querySelector(`tr[data-appointment-id="${appointmentId}"]`);
            const badge = document.getElementById(`status-badge-${appointmentId}`);
            
            if (!row || !badge) return;

            // Remove old status classes
            row.classList.remove('status-pending', 'status-confirmed', 'status-completed', 'status-cancelled');
            badge.classList.remove('pending', 'confirmed', 'completed', 'cancelled');

            // Add new status classes
            row.classList.add(`status-${newStatus}`);
            badge.classList.add(newStatus);
            badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

            // Update action buttons
            const actionButtons = row.querySelector('.action-buttons');
            if (actionButtons) {
                if (newStatus === 'pending') {
                    actionButtons.innerHTML = `
                        <button class="action-btn btn-accept" onclick="handleAccept(${appointmentId})">
                            <i class="bi bi-check-circle"></i>Accept
                        </button>
                        <button class="action-btn btn-reschedule" onclick="handleReschedule(${appointmentId})">
                            <i class="bi bi-calendar-event"></i>Reschedule
                        </button>
                    `;
                } else if (newStatus === 'confirmed') {
                    actionButtons.innerHTML = `
                        <button class="action-btn btn-done" onclick="handleDone(${appointmentId})">
                            <i class="bi bi-check2-all"></i>Done
                        </button>
                        <button class="action-btn btn-missed" onclick="handleMissed(${appointmentId})">
                            <i class="bi bi-x-circle"></i>Missed
                        </button>
                    `;
                } else if (newStatus === 'completed') {
                    actionButtons.innerHTML = `
                        <button class="action-btn btn-done" disabled>
                            <i class="bi bi-check2-all"></i>Completed
                        </button>
                    `;
                } else if (newStatus === 'cancelled') {
                    actionButtons.innerHTML = `
                        <button class="action-btn btn-missed" disabled>
                            <i class="bi bi-x-circle"></i>Cancelled
                        </button>
                    `;
                }
            }

            // Redraw DataTable to reflect changes
            if (appointmentsTable) {
                appointmentsTable.draw(false);
            }

            // Update status counts
            updateStatusCounts();
        }

        // Handle Accept action
        function handleAccept(appointmentId) {
            Swal.fire({
                title: 'Accept Appointment?',
                text: 'Are you sure you want to accept this appointment?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#A8D5BA',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Accept',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    updateAppointmentStatus(appointmentId, 'confirmed');
                    Swal.fire({
                        icon: 'success',
                        title: 'Appointment Accepted',
                        text: 'The appointment has been confirmed successfully.',
                        confirmButtonColor: '#7FB3D3',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }

        // Handle Reschedule action
        function handleReschedule(appointmentId) {
            Swal.fire({
                title: 'Reschedule Appointment',
                html: `
                    <p style="margin-bottom: 1rem;">Select a new date and time for this appointment:</p>
                    <input type="datetime-local" id="rescheduleDate" class="swal2-input" required>
                `,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#FFA500',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Reschedule',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                preConfirm: () => {
                    const date = document.getElementById('rescheduleDate').value;
                    if (!date) {
                        Swal.showValidationMessage('Please select a date and time');
                        return false;
                    }
                    return date;
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    const newDate = new Date(result.value);
                    const formattedDate = newDate.toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'long', 
                        day: 'numeric' 
                    });
                    const formattedTime = newDate.toLocaleTimeString('en-US', { 
                        hour: 'numeric', 
                        minute: '2-digit' 
                    });
                    
                    updateAppointmentStatus(appointmentId, 'pending');
                    Swal.fire({
                        icon: 'success',
                        title: 'Appointment Rescheduled',
                        html: `The appointment has been rescheduled to:<br><strong>${formattedDate} at ${formattedTime}</strong>`,
                        confirmButtonColor: '#7FB3D3',
                        timer: 3000
                    });
                }
            });
        }

        // Handle Done action
        function handleDone(appointmentId) {
            Swal.fire({
                title: 'Mark as Completed?',
                text: 'Are you sure this appointment has been completed?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#7FB3D3',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Mark as Done',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    updateAppointmentStatus(appointmentId, 'completed');
                    Swal.fire({
                        icon: 'success',
                        title: 'Appointment Completed',
                        text: 'The appointment has been marked as completed.',
                        confirmButtonColor: '#7FB3D3',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }

        // Handle Missed action
        function handleMissed(appointmentId) {
            Swal.fire({
                title: 'Mark as Missed?',
                text: 'Are you sure you want to mark this appointment as missed?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#E74C3C',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Mark as Missed',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    updateAppointmentStatus(appointmentId, 'cancelled');
                    Swal.fire({
                        icon: 'info',
                        title: 'Appointment Marked as Missed',
                        text: 'The appointment has been marked as missed/cancelled.',
                        confirmButtonColor: '#7FB3D3',
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
    </script>
</body>
</html>


