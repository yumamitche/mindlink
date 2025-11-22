<?php
/**
 * Smart Counseling Booking - Multi-Step Appointment System
 */

session_start();
require_once '../php/config.php';

if (!isset($_SESSION['client_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: client_login.php");
    exit();
}

$client_id = $_SESSION['client_id'];
$client_name = $_SESSION['client_name'] ?? 'User';

// Static subscribed counselors data for prototype
$counselors = [
    [
        'id' => 1,
        'name' => 'Dr. Sarah Johnson',
        'specialization' => 'Clinical Psychologist',
        'experience_years' => 15,
        'rating' => 4.9,
        'availability' => [
            'Monday' => [
                ['start' => '8:00 AM', 'end' => '12:00 PM'],
                ['start' => '2:00 PM', 'end' => '5:00 PM']
            ],
            'Wednesday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM'],
                ['start' => '1:00 PM', 'end' => '4:00 PM']
            ],
            'Friday' => [
                ['start' => '10:00 AM', 'end' => '12:00 PM'],
                ['start' => '3:00 PM', 'end' => '6:00 PM']
            ]
        ]
    ],
    [
        'id' => 2,
        'name' => 'Dr. Maria Locsin',
        'specialization' => 'Trauma & PTSD Specialist',
        'experience_years' => 18,
        'rating' => 4.9,
        'availability' => [
            'Monday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM'],
                ['start' => '2:00 PM', 'end' => '5:00 PM']
            ],
            'Tuesday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM'],
                ['start' => '1:00 PM', 'end' => '4:00 PM']
            ],
            'Thursday' => [
                ['start' => '10:00 AM', 'end' => '1:00 PM'],
                ['start' => '3:00 PM', 'end' => '6:00 PM']
            ]
        ]
    ],
    [
        'id' => 3,
        'name' => 'Dr. Michael Chen',
        'specialization' => 'Marriage & Family Therapist',
        'experience_years' => 12,
        'rating' => 4.8,
        'availability' => [
            'Tuesday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM'],
                ['start' => '2:00 PM', 'end' => '5:00 PM']
            ],
            'Thursday' => [
                ['start' => '10:00 AM', 'end' => '1:00 PM'],
                ['start' => '3:00 PM', 'end' => '6:00 PM']
            ],
            'Saturday' => [
                ['start' => '8:00 AM', 'end' => '11:00 AM']
            ]
        ]
    ],
    [
        'id' => 4,
        'name' => 'Dr. Maria Rodriguez',
        'specialization' => 'Anxiety & Depression Specialist',
        'experience_years' => 14,
        'rating' => 4.8,
        'availability' => [
            'Tuesday' => [
                ['start' => '8:00 AM', 'end' => '12:00 PM'],
                ['start' => '2:00 PM', 'end' => '5:00 PM']
            ],
            'Thursday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM'],
                ['start' => '1:00 PM', 'end' => '4:00 PM']
            ],
            'Saturday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM']
            ]
        ]
    ],
    [
        'id' => 5,
        'name' => 'Dr. James Wilson',
        'specialization' => 'Child & Adolescent Psychologist',
        'experience_years' => 10,
        'rating' => 4.7,
        'availability' => [
            'Tuesday' => [
                ['start' => '8:00 AM', 'end' => '11:00 AM'],
                ['start' => '1:00 PM', 'end' => '4:00 PM']
            ],
            'Thursday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM'],
                ['start' => '2:00 PM', 'end' => '5:00 PM']
            ],
            'Saturday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM']
            ]
        ]
    ],
    [
        'id' => 6,
        'name' => 'Dr. Emily Davis',
        'specialization' => 'Anxiety & Depression Specialist',
        'experience_years' => 14,
        'rating' => 4.8,
        'availability' => [
            'Monday' => [
                ['start' => '9:00 AM', 'end' => '12:00 PM'],
                ['start' => '1:00 PM', 'end' => '4:00 PM']
            ],
            'Wednesday' => [
                ['start' => '10:00 AM', 'end' => '1:00 PM'],
                ['start' => '3:00 PM', 'end' => '6:00 PM']
            ],
            'Friday' => [
                ['start' => '8:00 AM', 'end' => '11:00 AM'],
                ['start' => '2:00 PM', 'end' => '5:00 PM']
            ]
        ]
    ],
    [
        'id' => 7,
        'name' => 'Dr. Robert Martinez',
        'specialization' => 'Addiction & Recovery Counselor',
        'experience_years' => 16,
        'rating' => 4.9,
        'availability' => [
            'Tuesday' => [
                ['start' => '10:00 AM', 'end' => '1:00 PM'],
                ['start' => '3:00 PM', 'end' => '6:00 PM']
            ],
            'Thursday' => [
                ['start' => '8:00 AM', 'end' => '11:00 AM'],
                ['start' => '2:00 PM', 'end' => '5:00 PM']
            ],
            'Saturday' => [
                ['start' => '10:00 AM', 'end' => '1:00 PM']
            ]
        ]
    ]
];

// Counseling types
$counseling_types = [
    'individual' => ['name' => 'Individual Counseling', 'price' => 1500, 'duration' => '60 minutes'],
    'couples' => ['name' => 'Couples Counseling', 'price' => 2000, 'duration' => '90 minutes'],
    'family' => ['name' => 'Family Therapy', 'price' => 2500, 'duration' => '90 minutes'],
    'group' => ['name' => 'Group Therapy', 'price' => 1000, 'duration' => '90 minutes']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Counseling Booking - MindLink</title>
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
            background: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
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

        /* Header Section */
        .booking-header {
            background: var(--gradient);
            padding: 3rem 0;
            text-align: center;
            color: white;
        }

        .booking-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .booking-header p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        /* Progress Bar */
        .progress-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .progress-steps {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            margin-bottom: 3rem;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--border-color);
            z-index: 0;
        }

        .progress-line {
            position: absolute;
            top: 20px;
            left: 0;
            height: 2px;
            background: var(--primary-blue);
            z-index: 1;
            transition: width 0.3s ease;
        }

        .step {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
        }

        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: 2px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        .step.active .step-circle {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            color: white;
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
        }

        .step.completed .step-circle {
            background: var(--soft-green);
            border-color: var(--soft-green);
            color: white;
        }

        .step-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-align: center;
        }

        .step.active .step-label {
            color: var(--primary-blue);
        }

        .step.completed .step-label {
            color: var(--soft-green);
        }

        /* Main Content */
        .booking-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem 3rem;
        }

        .booking-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border-color);
        }

        .step-content {
            display: none;
        }

        .step-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .step-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .step-subtitle {
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }

        /* Counselor Cards */
        .counselors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .counselor-card {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .counselor-card:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.15);
            transform: translateY(-2px);
        }

        .counselor-card.selected {
            border-color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.05);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.2);
        }

        .counselor-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .counselor-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.25rem;
            flex-shrink: 0;
        }

        .counselor-info h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .counselor-info p {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin: 0;
        }

        .counselor-details {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .counselor-details span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .counselor-specialties {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .specialty-tag {
            background: var(--bg-light);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 0.25rem 0.75rem;
            font-size: 0.8rem;
            color: var(--text-primary);
        }

        .availability-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .availability-section h5 {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.75rem;
        }

        .availability-list {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .availability-item {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .availability-item strong {
            color: var(--text-primary);
            min-width: 80px;
            display: inline-block;
        }

        /* Date & Time Selection */
        .date-time-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        /* Counseling Type Selection */
        .counseling-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .type-card {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .type-card:hover {
            border-color: var(--primary-blue);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.15);
        }

        .type-card.selected {
            border-color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.05);
        }

        .type-card h5 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .type-card p {
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-bottom: 0.75rem;
        }

        .type-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-blue);
        }

        /* Time Slots */
        .time-slots-container {
            margin-top: 1rem;
        }

        .date-group {
            margin-bottom: 2rem;
        }

        .date-group h5 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--border-color);
        }

        .time-slots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 0.75rem;
        }

        .time-slot {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            padding: 0.875rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-primary);
        }

        .time-slot:hover {
            border-color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.05);
        }

        .time-slot.selected {
            background: var(--gradient);
            border-color: var(--primary-blue);
            color: white;
        }

        .time-slot.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: var(--bg-light);
        }

        /* Payment Section */
        .payment-summary {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .subsidy-option {
            margin-bottom: 1.5rem;
        }

        .subsidy-discount {
            color: var(--soft-green);
            font-weight: 600;
        }

        /* Payment Verification */
        .payment-verification {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            margin-top: 1.5rem;
            border: 1px solid var(--border-color);
        }

        .verification-content {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
            border-width: 0.3rem;
        }

        /* Payment Modal Styles */
        .payment-modal-content {
            text-align: left;
        }

        .payment-summary-section {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid var(--border-color);
        }

        .payment-summary-section h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .payment-summary-section .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.95rem;
        }

        .payment-summary-section .summary-item:last-child {
            border-bottom: none;
        }

        .payment-summary-section .summary-item.total-amount {
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 2px solid var(--primary-blue);
            font-size: 1.1rem;
        }

        .payment-details-card {
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.5rem;
        }

        .payment-details-card h5 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--border-color);
        }

        .payment-info {
            margin-bottom: 1.5rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .info-value {
            color: var(--text-primary);
            font-weight: 500;
        }

        .reference-number {
            font-family: 'Courier New', monospace;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-blue);
            letter-spacing: 1px;
        }

        .payment-instructions {
            background: var(--bg-light);
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
        }

        .payment-instructions p {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .payment-instructions ol {
            margin: 0;
            padding-left: 1.5rem;
            color: var(--text-secondary);
            font-size: 0.9rem;
            line-height: 1.8;
        }

        .payment-instructions ol li {
            margin-bottom: 0.5rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .summary-row:last-child {
            border-bottom: none;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--text-primary);
        }

        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .payment-method {
            background: white;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 1.25rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }

        .payment-method:hover {
            border-color: var(--primary-blue);
        }

        .payment-method.selected {
            border-color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.05);
        }

        .payment-method i {
            font-size: 2rem;
            color: var(--primary-blue);
            margin-bottom: 0.5rem;
        }

        /* Navigation Buttons */
        .step-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .btn-nav {
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-back {
            background: var(--bg-light);
            color: var(--text-primary);
            border: 1.5px solid var(--border-color);
        }

        .btn-back:hover {
            background: white;
            border-color: var(--primary-blue);
        }

        .btn-next, .btn-submit {
            background: var(--gradient);
            color: white;
        }

        .btn-next:hover, .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
        }

        .btn-nav:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Summary Step */
        .summary-card {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            color: var(--text-secondary);
            font-weight: 600;
        }

        .summary-value {
            color: var(--text-primary);
            font-weight: 600;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 3px solid;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            border-color: #DC3545;
            color: #721c24;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            border-color: #28a745;
            color: #155724;
        }

        .alert-info {
            background: rgba(127, 179, 211, 0.1);
            border-color: var(--primary-blue);
            color: #004085;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .booking-header h1 {
                font-size: 2rem;
            }

            .progress-steps {
                flex-wrap: wrap;
            }

            .step-label {
                font-size: 0.75rem;
            }

            .counselors-grid {
                grid-template-columns: 1fr;
            }

            .date-time-grid {
                grid-template-columns: 1fr;
            }

            .counseling-types {
                grid-template-columns: 1fr;
            }

            .payment-methods {
                grid-template-columns: 1fr;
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

    <!-- Header -->
    <div class="booking-header">
        <h1>Smart Counseling Booking</h1>
        <p>Book your counseling session with our experienced professionals</p>
    </div>

    <!-- Progress Steps -->
    <div class="progress-container">
        <div class="progress-steps">
            <div class="progress-line" id="progressLine" style="width: 0%;"></div>
            <div class="step active" data-step="1">
                <div class="step-circle">1</div>
                <div class="step-label">Select Counselor</div>
            </div>
            <div class="step" data-step="2">
                <div class="step-circle">2</div>
                <div class="step-label">Date & Time</div>
            </div>
            <div class="step" data-step="3">
                <div class="step-circle">3</div>
                <div class="step-label">Counseling Type</div>
            </div>
            <div class="step" data-step="4">
                <div class="step-circle">4</div>
                <div class="step-label">Payment</div>
            </div>
            <div class="step" data-step="5">
                <div class="step-circle">5</div>
                <div class="step-label">Summary</div>
            </div>
        </div>

        <!-- Booking Card -->
        <div class="booking-card">
            <?php
            if (isset($_SESSION['appointment_error'])) {
                echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>' . htmlspecialchars($_SESSION['appointment_error']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
                unset($_SESSION['appointment_error']);
            }
            if (isset($_SESSION['appointment_success'])) {
                echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>' . htmlspecialchars($_SESSION['appointment_success']) . '
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
                unset($_SESSION['appointment_success']);
            }
            ?>
            <form id="bookingForm" action="../php/book_appointment.php" method="POST">
                <!-- Step 1: Select Counselor -->
                <div class="step-content active" id="step1">
                    <h2 class="step-title">Select a Counselor</h2>
                    <p class="step-subtitle">Choose from our experienced counselors:</p>
                    
                    <?php if (empty($counselors)): ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>No subscribed counselors available at the moment.
                        </div>
                    <?php else: ?>
                        <div class="counselors-grid">
                            <?php foreach ($counselors as $counselor): 
                                $initials = '';
                                $nameParts = explode(' ', $counselor['name']);
                                foreach ($nameParts as $part) {
                                    $initials .= strtoupper(substr($part, 0, 1));
                                }
                                $initials = substr($initials, 0, 2);
                            ?>
                                <div class="counselor-card" data-counselor-id="<?php echo $counselor['id']; ?>" data-counselor-name="<?php echo htmlspecialchars($counselor['name'], ENT_QUOTES); ?>">
                                    <div class="counselor-header">
                                        <div class="counselor-avatar"><?php echo $initials; ?></div>
                                        <div class="counselor-info">
                                            <h4><?php echo htmlspecialchars($counselor['name']); ?></h4>
                                            <p><?php echo htmlspecialchars($counselor['specialization']); ?></p>
                                        </div>
                                    </div>
                                    <div class="counselor-details">
                                        <span><i class="bi bi-clock-history"></i> Experience: <?php echo $counselor['experience_years']; ?> years</span>
                                        <span><i class="bi bi-star-fill" style="color: #FFA500;"></i> Rating: <?php echo $counselor['rating']; ?></span>
                                    </div>
                                    <?php if (!empty($counselor['specialization'])): ?>
                                        <div class="counselor-specialties">
                                            <?php 
                                            // Extract specialties from specialization field
                                            $specialization = $counselor['specialization'];
                                            $specialties = [];
                                            
                                            // Common specialties mapping
                                            if (stripos($specialization, 'Clinical') !== false || stripos($specialization, 'Psychologist') !== false) {
                                                $specialties = ['Anxiety', 'Depression', 'Trauma'];
                                            } elseif (stripos($specialization, 'Marriage') !== false || stripos($specialization, 'Family') !== false) {
                                                $specialties = ['Relationships', 'Family Therapy', 'Couples'];
                                            } elseif (stripos($specialization, 'Trauma') !== false || stripos($specialization, 'PTSD') !== false) {
                                                $specialties = ['Trauma', 'PTSD', 'Anxiety'];
                                            } elseif (stripos($specialization, 'Child') !== false || stripos($specialization, 'Adolescent') !== false) {
                                                $specialties = ['Child Therapy', 'Adolescent', 'Family'];
                                            } elseif (stripos($specialization, 'Anxiety') !== false || stripos($specialization, 'Depression') !== false) {
                                                $specialties = ['Anxiety', 'Depression', 'Stress'];
                                            } elseif (stripos($specialization, 'Addiction') !== false || stripos($specialization, 'Recovery') !== false) {
                                                $specialties = ['Addiction', 'Recovery', 'Substance Abuse'];
                                            } else {
                                                $specialties = ['General Counseling', 'Mental Health', 'Wellness'];
                                            }
                                            
                                            foreach ($specialties as $spec): 
                                            ?>
                                                <span class="specialty-tag"><?php echo htmlspecialchars($spec); ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (!empty($counselor['availability'])): ?>
                                        <div class="availability-section">
                                            <h5>Available Schedule:</h5>
                                            <div class="availability-list">
                                                <?php foreach ($counselor['availability'] as $day => $times): ?>
                                                    <div class="availability-item">
                                                        <strong><?php echo $day; ?>:</strong>
                                                        <?php 
                                                        $timeStrings = [];
                                                        foreach ($times as $time) {
                                                            $timeStrings[] = $time['start'] . ' - ' . $time['end'];
                                                        }
                                                        echo implode(', ', $timeStrings);
                                                        ?>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="counselor_id" id="counselor_id" required>
                    <?php endif; ?>
                </div>

                <!-- Step 2: Date & Time -->
                <div class="step-content" id="step2">
                    <h2 class="step-title">Select Date & Time</h2>
                    <p class="step-subtitle">Choose from available time slots for your selected counselor</p>
                    
                    <div id="counselorScheduleInfo" class="alert alert-info" style="display: none; margin-bottom: 1.5rem;">
                        <i class="bi bi-info-circle me-2"></i><span id="scheduleInfoText"></span>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Available Dates & Times <span class="text-danger">*</span></label>
                        <div id="timeSlotsContainer" class="time-slots-container">
                            <p class="text-muted text-center">Please select a counselor first</p>
                        </div>
                    </div>
                    
                    <input type="hidden" id="appointment_date" name="appointment_date" required>
                    <input type="hidden" id="appointment_time" name="appointment_time" required>
                    
                    <div class="form-group">
                        <label class="form-label" for="notes">Additional Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="4" placeholder="Any specific concerns or topics you'd like to discuss?"></textarea>
                    </div>
                </div>

                <!-- Step 3: Counseling Type -->
                <div class="step-content" id="step3">
                    <h2 class="step-title">Select Counseling Type</h2>
                    <p class="step-subtitle">Choose the type of counseling session that best fits your needs</p>
                    
                    <div class="counseling-types">
                        <?php foreach ($counseling_types as $key => $type): ?>
                            <div class="type-card" onclick="selectCounselingType('<?php echo $key; ?>', <?php echo $type['price']; ?>, this)">
                                <h5><?php echo $type['name']; ?></h5>
                                <p><i class="bi bi-clock me-1"></i><?php echo $type['duration']; ?></p>
                                <div class="type-price">₱<?php echo number_format($type['price'], 2); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" name="counseling_type" id="counseling_type" required>
                    <input type="hidden" name="session_price" id="session_price">
                </div>

                <!-- Step 4: Payment -->
                <div class="step-content" id="step4">
                    <h2 class="step-title">Payment Method</h2>
                    <p class="step-subtitle">Select your preferred payment method</p>
                    
                    <div class="payment-summary">
                        <div class="summary-row">
                            <span>Session Fee:</span>
                            <span id="summaryPrice">₱0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Service Fee:</span>
                            <span>₱100.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Total Amount:</span>
                            <span id="summaryTotal">₱0.00</span>
                        </div>
                    </div>
                    
                    <!-- Subsidy Option -->
                    <div class="subsidy-option mb-4">
                        <div class="form-check" style="background: var(--bg-light); padding: 1.25rem; border-radius: 12px; border: 1px solid var(--border-color);">
                            <input class="form-check-input" type="checkbox" id="useSubsidy" onchange="toggleSubsidy()">
                            <label class="form-check-label" for="useSubsidy" style="font-weight: 600; color: var(--text-primary);">
                                <i class="bi bi-building me-2"></i>Use LGU/Institution Subsidy
                            </label>
                            <p class="text-muted mb-0 mt-2" style="font-size: 0.85rem; margin-left: 1.75rem !important;">
                                You have an approved subsidy application. Check this to apply subsidy to this session.
                            </p>
                        </div>
                    </div>
                    
                    <div class="payment-methods">
                        <div class="payment-method" data-method="gcash" onclick="selectPaymentMethod('gcash', this)">
                            <i class="bi bi-phone"></i>
                            <div>GCash</div>
                        </div>
                        <div class="payment-method" data-method="paymaya" onclick="selectPaymentMethod('paymaya', this)">
                            <i class="bi bi-credit-card"></i>
                            <div>PayMaya</div>
                        </div>
                        <div class="payment-method" data-method="bank" onclick="selectPaymentMethod('bank', this)">
                            <i class="bi bi-bank"></i>
                            <div>Bank Transfer</div>
                        </div>
                    </div>
                    
                    <!-- Payment Verification Loading -->
                    <div id="paymentVerification" class="payment-verification" style="display: none;">
                        <div class="verification-content">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3 mb-0">Verifying payment method...</p>
                        </div>
                    </div>
                    
                    <input type="hidden" name="payment_method" id="payment_method" required>
                    <input type="hidden" name="use_subsidy" id="use_subsidy" value="0">
                    <input type="hidden" name="subsidy_amount" id="subsidy_amount" value="0">
                </div>

                <!-- Step 5: Summary -->
                <div class="step-content" id="step5">
                    <h2 class="step-title">Booking Summary</h2>
                    <p class="step-subtitle">Review your appointment details before confirming</p>
                    
                    <div class="summary-card">
                        <div class="summary-item">
                            <span class="summary-label">Counselor:</span>
                            <span class="summary-value" id="summaryCounselor">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Date & Time:</span>
                            <span class="summary-value" id="summaryDateTime">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Counseling Type:</span>
                            <span class="summary-value" id="summaryType">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Payment Method:</span>
                            <span class="summary-value" id="summaryPayment">-</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Total Amount:</span>
                            <span class="summary-value" id="summaryAmount">₱0.00</span>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="step-navigation">
                    <button type="button" class="btn-nav btn-back" id="btnBack" onclick="previousStep()" style="display: none;">Back</button>
                    <button type="button" class="btn-nav btn-next" id="btnNext" onclick="nextStep()">Next</button>
                    <button type="submit" class="btn-nav btn-submit" id="btnSubmit" style="display: none;">Confirm Booking</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let currentStep = 1;
        const totalSteps = 5;
        let selectedCounselor = null;
        let selectedCounselorName = '';
        let selectedCounselorData = null;
        let selectedType = '';
        let selectedTypeName = '';
        let selectedPrice = 0;
        let selectedPayment = '';
        let useSubsidy = false;
        let subsidyAmount = 0; // Static subsidy amount

        const counselingTypes = <?php echo json_encode($counseling_types); ?>;
        const counselorsData = <?php echo json_encode($counselors); ?>;

        function updateProgress() {
            const progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
            document.getElementById('progressLine').style.width = progress + '%';
            
            // Update step circles
            document.querySelectorAll('.step').forEach((step, index) => {
                const stepNum = index + 1;
                if (stepNum < currentStep) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                    step.querySelector('.step-circle').innerHTML = '<i class="bi bi-check"></i>';
                } else if (stepNum === currentStep) {
                    step.classList.add('active');
                    step.classList.remove('completed');
                    step.querySelector('.step-circle').textContent = stepNum;
                } else {
                    step.classList.remove('active', 'completed');
                    step.querySelector('.step-circle').textContent = stepNum;
                }
            });
        }

        function showStep(step) {
            document.querySelectorAll('.step-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById('step' + step).classList.add('active');
            
            // Update navigation buttons
            document.getElementById('btnBack').style.display = step > 1 ? 'block' : 'none';
            document.getElementById('btnNext').style.display = step < totalSteps ? 'block' : 'none';
            document.getElementById('btnSubmit').style.display = step === totalSteps ? 'block' : 'none';
        }

        function nextStep() {
            // Validate current step
            if (currentStep === 1) {
                if (!document.getElementById('counselor_id').value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Select Counselor',
                        text: 'Please select a counselor to continue.',
                        confirmButtonColor: '#7FB3D3'
                    });
                    return;
                }
            } else if (currentStep === 2) {
                if (!selectedCounselor) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Select Counselor',
                        text: 'Please go back and select a counselor first.',
                        confirmButtonColor: '#7FB3D3'
                    });
                    return;
                }
                const date = document.getElementById('appointment_date').value;
                const time = document.getElementById('appointment_time').value;
                if (!date || !time) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Select Date & Time',
                        text: 'Please select an available date and time slot for your appointment.',
                        confirmButtonColor: '#7FB3D3'
                    });
                    return;
                }
            } else if (currentStep === 3) {
                if (!document.getElementById('counseling_type').value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Select Counseling Type',
                        text: 'Please select a counseling type to continue.',
                        confirmButtonColor: '#7FB3D3'
                    });
                    return;
                }
            } else if (currentStep === 4) {
                if (!document.getElementById('payment_method').value) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Select Payment Method',
                        text: 'Please select a payment method to continue.',
                        confirmButtonColor: '#7FB3D3'
                    });
                    return;
                }
                updateSummary();
            }
            
            if (currentStep < totalSteps) {
                currentStep++;
                showStep(currentStep);
                updateProgress();
                
                // Generate time slots when entering step 2
                if (currentStep === 2 && selectedCounselorData) {
                    generateTimeSlots();
                }
            }
        }

        function previousStep() {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
                updateProgress();
            }
        }

        function selectCounselor(id, name, element) {
            selectedCounselor = id;
            selectedCounselorName = name;
            document.getElementById('counselor_id').value = id;
            
            // Find counselor data
            selectedCounselorData = counselorsData.find(c => c.id == id);
            
            // Update UI
            document.querySelectorAll('.counselor-card').forEach(card => {
                card.classList.remove('selected');
            });
            if (element) {
                element.classList.add('selected');
            }
            
            // Generate time slots if on step 2
            if (currentStep >= 2) {
                generateTimeSlots();
            }
        }

        // Add click handlers to counselor cards
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.counselor-card').forEach(card => {
                card.addEventListener('click', function() {
                    const id = this.getAttribute('data-counselor-id');
                    const name = this.getAttribute('data-counselor-name');
                    selectCounselor(id, name, this);
                });
            });
        });

        function selectCounselingType(type, price, element) {
            selectedType = type;
            selectedTypeName = counselingTypes[type].name;
            selectedPrice = price;
            
            document.getElementById('counseling_type').value = type;
            document.getElementById('session_price').value = price;
            
            // Update UI
            document.querySelectorAll('.type-card').forEach(card => {
                card.classList.remove('selected');
            });
            if (element) {
                element.classList.add('selected');
            }
            
            // Update payment summary
            updatePaymentSummary();
        }

        function selectPaymentMethod(method, element) {
            selectedPayment = method;
            document.getElementById('payment_method').value = method;
            
            // Update UI
            document.querySelectorAll('.payment-method').forEach(m => {
                m.classList.remove('selected');
            });
            if (element) {
                element.classList.add('selected');
            }
            
            // Auto-generate payment reference for static prototype
            if (!window.paymentReferenceNumber) {
                window.paymentReferenceNumber = generateReferenceNumber();
            }
            
            // Show verification loading
            showPaymentVerification();
        }

        function showPaymentVerification() {
            const verificationDiv = document.getElementById('paymentVerification');
            verificationDiv.style.display = 'block';
            
            // Simulate verification process
            setTimeout(() => {
                verificationDiv.style.display = 'none';
                showPaymentModal();
            }, 2000);
        }

        function generateReferenceNumber() {
            const prefix = selectedPayment.toUpperCase().substring(0, 2);
            const timestamp = Date.now().toString().slice(-8);
            const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
            return `${prefix}${timestamp}${random}`;
        }

        function showPaymentModal() {
            const referenceNumber = generateReferenceNumber();
            const serviceFee = 100;
            let total = selectedPrice + serviceFee;
            if (useSubsidy && subsidyAmount > 0) {
                total = total - subsidyAmount;
            }
            
            let paymentDetails = '';
            if (selectedPayment === 'gcash') {
                paymentDetails = `
                    <div class="payment-details-card">
                        <h5><i class="bi bi-phone me-2"></i>GCash Payment Details</h5>
                        <div class="payment-info">
                            <div class="info-row">
                                <span class="info-label">GCash Number:</span>
                                <span class="info-value"><strong>0917 123 4567</strong></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Account Name:</span>
                                <span class="info-value">MindLink Mental Health Services</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Reference Number:</span>
                                <span class="info-value reference-number">${referenceNumber}</span>
                            </div>
                        </div>
                        <div class="payment-instructions">
                            <p class="mb-2"><strong>Instructions:</strong></p>
                            <ol class="mb-0">
                                <li>Open your GCash app</li>
                                <li>Go to "Send Money"</li>
                                <li>Enter the GCash number above</li>
                                <li>Enter the amount: <strong>₱${total.toLocaleString('en-US', {minimumFractionDigits: 2})}</strong></li>
                                <li>Add the reference number in the message/notes</li>
                                <li>Complete the transaction</li>
                            </ol>
                        </div>
                    </div>
                `;
            } else if (selectedPayment === 'paymaya') {
                paymentDetails = `
                    <div class="payment-details-card">
                        <h5><i class="bi bi-credit-card me-2"></i>PayMaya Payment Details</h5>
                        <div class="payment-info">
                            <div class="info-row">
                                <span class="info-label">PayMaya Number:</span>
                                <span class="info-value"><strong>0918 765 4321</strong></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Account Name:</span>
                                <span class="info-value">MindLink Mental Health Services</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Reference Number:</span>
                                <span class="info-value reference-number">${referenceNumber}</span>
                            </div>
                        </div>
                        <div class="payment-instructions">
                            <p class="mb-2"><strong>Instructions:</strong></p>
                            <ol class="mb-0">
                                <li>Open your PayMaya app</li>
                                <li>Tap "Send Money"</li>
                                <li>Enter the PayMaya number above</li>
                                <li>Enter the amount: <strong>₱${total.toLocaleString('en-US', {minimumFractionDigits: 2})}</strong></li>
                                <li>Add the reference number in the message</li>
                                <li>Confirm and send</li>
                            </ol>
                        </div>
                    </div>
                `;
            } else if (selectedPayment === 'bank') {
                paymentDetails = `
                    <div class="payment-details-card">
                        <h5><i class="bi bi-bank me-2"></i>Bank Transfer Details</h5>
                        <div class="payment-info">
                            <div class="info-row">
                                <span class="info-label">Bank Name:</span>
                                <span class="info-value"><strong>BDO (Banco de Oro)</strong></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Account Number:</span>
                                <span class="info-value"><strong>1234 5678 9012</strong></span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Account Name:</span>
                                <span class="info-value">MindLink Mental Health Services</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Reference Number:</span>
                                <span class="info-value reference-number">${referenceNumber}</span>
                            </div>
                        </div>
                        <div class="payment-instructions">
                            <p class="mb-2"><strong>Instructions:</strong></p>
                            <ol class="mb-0">
                                <li>Log in to your online banking</li>
                                <li>Go to "Transfer" or "Send Money"</li>
                                <li>Enter the bank account details above</li>
                                <li>Enter the amount: <strong>₱${total.toLocaleString('en-US', {minimumFractionDigits: 2})}</strong></li>
                                <li>Add the reference number in the transaction notes/remarks</li>
                                <li>Complete the transfer</li>
                            </ol>
                        </div>
                    </div>
                `;
            }
            
            Swal.fire({
                title: 'Payment Verification',
                html: `
                    <div class="payment-modal-content">
                        <div class="payment-summary-section">
                            <h6 class="mb-3"><i class="bi bi-receipt me-2"></i>Payment Summary</h6>
                            <div class="summary-item">
                                <span>Session Fee:</span>
                                <span>₱${selectedPrice.toLocaleString('en-US', {minimumFractionDigits: 2})}</span>
                            </div>
                            <div class="summary-item">
                                <span>Service Fee:</span>
                                <span>₱100.00</span>
                            </div>
                            ${useSubsidy && subsidyAmount > 0 ? `
                            <div class="summary-item subsidy-discount">
                                <span><i class="bi bi-tag me-1"></i>Subsidy Discount:</span>
                                <span>-₱${subsidyAmount.toLocaleString('en-US', {minimumFractionDigits: 2})}</span>
                            </div>
                            ` : ''}
                            <div class="summary-item total-amount">
                                <span><strong>Total Amount:</strong></span>
                                <span><strong>₱${total.toLocaleString('en-US', {minimumFractionDigits: 2})}</strong></span>
                            </div>
                        </div>
                        ${paymentDetails}
                    </div>
                `,
                width: '600px',
                showCancelButton: true,
                confirmButtonText: 'I Have Paid',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#7FB3D3',
                cancelButtonColor: '#6c757d',
                didOpen: () => {
                    // Store reference number for form submission
                    window.paymentReferenceNumber = referenceNumber;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Add reference number to form
                    const refInput = document.createElement('input');
                    refInput.type = 'hidden';
                    refInput.name = 'payment_reference';
                    refInput.value = referenceNumber;
                    document.getElementById('bookingForm').appendChild(refInput);
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Confirmed',
                        text: 'Your payment reference has been recorded. You can now proceed to confirm your booking.',
                        confirmButtonColor: '#7FB3D3'
                    });
                }
            });
        }

        function toggleSubsidy() {
            useSubsidy = document.getElementById('useSubsidy').checked;
            document.getElementById('use_subsidy').value = useSubsidy ? '1' : '0';
            
            // Static subsidy amount (50% of session fee)
            subsidyAmount = useSubsidy ? Math.floor(selectedPrice * 0.5) : 0;
            document.getElementById('subsidy_amount').value = subsidyAmount;
            
            updatePaymentSummary();
        }

        function generateTimeSlots() {
            if (!selectedCounselorData || !selectedCounselorData.availability) {
                document.getElementById('timeSlotsContainer').innerHTML = '<p class="text-muted text-center">No availability data for this counselor.</p>';
                return;
            }

            const container = document.getElementById('timeSlotsContainer');
            const scheduleInfo = document.getElementById('counselorScheduleInfo');
            const scheduleInfoText = document.getElementById('scheduleInfoText');
            
            scheduleInfo.style.display = 'block';
            scheduleInfoText.textContent = `Available schedule for ${selectedCounselorName}`;
            
            let html = '';
            const availability = selectedCounselorData.availability;
            
            // Generate next 4 weeks of available dates
            const today = new Date();
            const daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            
            Object.keys(availability).forEach(dayName => {
                const dayIndex = daysOfWeek.indexOf(dayName);
                if (dayIndex === -1) return;
                
                // Find next occurrences of this day in the next 4 weeks
                const dates = [];
                for (let week = 0; week < 4; week++) {
                    const date = new Date(today);
                    const daysUntil = (dayIndex - date.getDay() + 7) % 7;
                    date.setDate(date.getDate() + daysUntil + (week * 7));
                    
                    if (date >= today) {
                        dates.push(new Date(date));
                    }
                }
                
                if (dates.length > 0) {
                    html += `<div class="date-group">`;
                    html += `<h5>${dayName}</h5>`;
                    html += `<div class="time-slots-grid">`;
                    
                    dates.forEach(date => {
                        const dateStr = date.toISOString().split('T')[0];
                        const dateLabel = date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                        
                        availability[dayName].forEach(slot => {
                            const timeValue = convertTo24Hour(slot.start);
                            const slotId = `${dateStr}_${timeValue}`;
                            html += `<div class="time-slot" data-date="${dateStr}" data-time="${timeValue}" onclick="selectTimeSlot('${dateStr}', '${timeValue}', this)">
                                ${dateLabel}<br>
                                <strong>${slot.start} - ${slot.end}</strong>
                            </div>`;
                        });
                    });
                    
                    html += `</div></div>`;
                }
            });
            
            container.innerHTML = html || '<p class="text-muted text-center">No available time slots found.</p>';
        }

        function convertTo24Hour(time12h) {
            const [time, modifier] = time12h.split(' ');
            let [hours, minutes] = time.split(':');
            if (hours === '12') {
                hours = '00';
            }
            if (modifier === 'PM') {
                hours = parseInt(hours, 10) + 12;
            }
            return `${hours.toString().padStart(2, '0')}:${minutes}`;
        }

        function selectTimeSlot(date, time, element) {
            document.getElementById('appointment_date').value = date;
            document.getElementById('appointment_time').value = time;
            
            // Update UI
            document.querySelectorAll('.time-slot').forEach(slot => {
                slot.classList.remove('selected');
            });
            if (element) {
                element.classList.add('selected');
            }
        }

        function updatePaymentSummary() {
            const serviceFee = 100;
            let subtotal = selectedPrice + serviceFee;
            let discount = 0;
            
            if (useSubsidy && subsidyAmount > 0) {
                discount = subsidyAmount;
                subtotal = subtotal - discount;
            }
            
            document.getElementById('summaryPrice').textContent = '₱' + selectedPrice.toLocaleString('en-US', {minimumFractionDigits: 2});
            
            // Update summary with subsidy if applicable
            const paymentSummary = document.querySelector('.payment-summary');
            const existingRows = paymentSummary.querySelectorAll('.summary-row');
            
            // Remove existing subsidy row if any
            existingRows.forEach(row => {
                if (row.classList.contains('subsidy-discount') || row.querySelector('.bi-tag')) {
                    row.remove();
                }
            });
            
            // Add subsidy row if applicable
            if (useSubsidy && discount > 0) {
                const serviceFeeRow = Array.from(existingRows).find(row => row.textContent.includes('Service Fee'));
                if (serviceFeeRow) {
                    const subsidyRow = document.createElement('div');
                    subsidyRow.className = 'summary-row subsidy-discount';
                    subsidyRow.innerHTML = `
                        <span><i class="bi bi-tag me-1"></i>Subsidy Discount:</span>
                        <span>-₱${discount.toLocaleString('en-US', {minimumFractionDigits: 2})}</span>
                    `;
                    serviceFeeRow.insertAdjacentElement('afterend', subsidyRow);
                }
            }
            
            document.getElementById('summaryTotal').textContent = '₱' + Math.max(0, subtotal).toLocaleString('en-US', {minimumFractionDigits: 2});
        }

        function updateSummary() {
            const date = document.getElementById('appointment_date').value;
            const time = document.getElementById('appointment_time').value;
            const dateObj = new Date(date + 'T' + time);
            
            document.getElementById('summaryCounselor').textContent = selectedCounselorName;
            document.getElementById('summaryDateTime').textContent = dateObj.toLocaleString('en-US', {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: 'numeric',
                minute: '2-digit'
            });
            document.getElementById('summaryType').textContent = selectedTypeName;
            
            const paymentMethods = {
                'gcash': 'GCash',
                'paymaya': 'PayMaya',
                'bank': 'Bank Transfer'
            };
            let paymentText = paymentMethods[selectedPayment] || '-';
            if (useSubsidy) {
                paymentText += ' (with Subsidy)';
            }
            document.getElementById('summaryPayment').textContent = paymentText;
            
            const serviceFee = 100;
            let total = selectedPrice + serviceFee;
            if (useSubsidy && subsidyAmount > 0) {
                total = total - subsidyAmount;
            }
            document.getElementById('summaryAmount').textContent = '₱' + Math.max(0, total).toLocaleString('en-US', {minimumFractionDigits: 2});
        }

        // Form submission
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Generate payment reference if not exists (for static prototype)
            if (!window.paymentReferenceNumber && selectedPayment) {
                window.paymentReferenceNumber = generateReferenceNumber();
                const refInput = document.createElement('input');
                refInput.type = 'hidden';
                refInput.name = 'payment_reference';
                refInput.value = window.paymentReferenceNumber;
                document.getElementById('bookingForm').appendChild(refInput);
            }
            
            Swal.fire({
                title: 'Confirm Booking?',
                html: `
                    <p>Are you sure you want to confirm this appointment?</p>
                    ${window.paymentReferenceNumber ? `
                    <p class="text-muted" style="font-size: 0.9rem; margin-top: 0.5rem;">
                        Reference Number: <strong>${window.paymentReferenceNumber}</strong>
                    </p>
                    ` : ''}
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#7FB3D3',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Confirm Booking',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Processing Booking...',
                        html: 'Please wait while we save your appointment.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Submit form
                    const form = document.getElementById('bookingForm');
                    form.submit();
                }
            });
        });

        // Reset form on successful submission
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                // Reset form
                document.getElementById('bookingForm').reset();
                currentStep = 1;
                showStep(1);
                updateProgress();
                selectedCounselor = null;
                selectedCounselorName = '';
                selectedType = '';
                selectedTypeName = '';
                selectedPrice = 0;
                selectedPayment = '';
                document.querySelectorAll('.counselor-card, .type-card, .payment-method').forEach(el => {
                    el.classList.remove('selected');
                });
            }, 5000);
        }

        // Initialize
        updateProgress();
    </script>
</body>
</html>
