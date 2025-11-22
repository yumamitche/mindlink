<?php
/**
 * Client Profile Page - Professional Profile Management
 */

session_start();
require_once '../php/config.php';

if (!isset($_SESSION['client_id']) || $_SESSION['user_type'] !== 'client') {
    header("Location: client_login.php");
    exit();
}

$client_id = $_SESSION['client_id'];
$client_name = $_SESSION['client_name'] ?? 'User';

// Get client data
try {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM clients WHERE id = ?");
    $stmt->execute([$client_id]);
    $client = $stmt->fetch();
    if (!$client) {
        header("Location: client_login.php");
        exit();
    }
} catch (PDOException $e) {
    header("Location: client_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - MindLink</title>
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
        .profile-wrapper {
            max-width: 1000px;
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

        /* Profile Card */
        .profile-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
            margin-bottom: 2rem;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 2rem;
            padding-bottom: 2rem;
            border-bottom: 1px solid var(--border-color);
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
        }

        .profile-info h2 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.25rem;
        }

        .profile-info p {
            color: var(--text-secondary);
            margin: 0;
            font-size: 0.95rem;
        }

        .member-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--bg-light);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }

        /* Profile Sections */
        .profile-section {
            margin-bottom: 2rem;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .edit-button {
            background: transparent;
            border: 1.5px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 0.5rem 1.25rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .edit-button:hover {
            background: var(--primary-blue);
            color: white;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .info-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 1rem;
            color: var(--text-primary);
            font-weight: 500;
        }

        .info-value.empty {
            color: var(--text-secondary);
            font-style: italic;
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
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .form-control:disabled {
            background: var(--bg-light);
            cursor: not-allowed;
        }

        .form-select {
            width: 100%;
            padding: 0.875rem 1.25rem;
            border: 1.5px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            background: white;
            transition: all 0.2s ease;
        }

        .form-select:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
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
            transition: all 0.2s ease;
        }

        .form-textarea:focus {
            outline: none;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(127, 179, 211, 0.1);
        }

        .form-textarea:disabled {
            background: var(--bg-light);
            cursor: not-allowed;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .btn-save {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
        }

        .btn-cancel {
            background: var(--bg-light);
            color: var(--text-primary);
            border: 1.5px solid var(--border-color);
            padding: 0.875rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-cancel:hover {
            background: white;
            border-color: var(--primary-blue);
        }

        .btn-back {
            background: transparent;
            color: var(--text-primary);
            border: 1.5px solid var(--border-color);
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            background: var(--bg-light);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 3px solid;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.1);
            border-color: #28a745;
            color: #155724;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.1);
            border-color: #DC3545;
            color: #721c24;
        }

        /* Password Section */
        .password-section {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
            border: 1px solid var(--border-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .profile-wrapper {
                margin: 1rem auto;
            }

            .page-header {
                padding: 1.5rem;
            }

            .page-header h1 {
                font-size: 1.75rem;
            }

            .profile-card {
                padding: 1.5rem;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-save, .btn-cancel {
                width: 100%;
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
    <div class="profile-wrapper">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="bi bi-person me-2"></i>My Profile</h1>
            <p>Manage your account information and preferences</p>
        </div>

        <!-- Profile Card -->
        <div class="profile-card">
            <?php
            if (isset($_SESSION['profile_error'])) {
                echo '<div class="alert alert-error"><i class="bi bi-exclamation-circle me-2"></i>' . htmlspecialchars($_SESSION['profile_error']) . '</div>';
                unset($_SESSION['profile_error']);
            }
            if (isset($_SESSION['profile_success'])) {
                echo '<div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>' . htmlspecialchars($_SESSION['profile_success']) . '</div>';
                unset($_SESSION['profile_success']);
            }
            ?>

            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php 
                    $initials = '';
                    $nameParts = explode(' ', $client['name']);
                    foreach ($nameParts as $part) {
                        $initials .= strtoupper(substr($part, 0, 1));
                    }
                    echo substr($initials, 0, 2);
                    ?>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($client['name']); ?></h2>
                    <p><?php echo htmlspecialchars($client['email']); ?></p>
                    <div class="member-badge">
                        <i class="bi bi-calendar-check"></i>
                        <span>Member since <?php echo date('F Y', strtotime($client['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Profile Form -->
            <form id="profileForm" action="../php/update_profile.php" method="POST">
                <!-- Personal Information -->
                <div class="profile-section">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="bi bi-person"></i>Personal Information
                        </h3>
                        <button type="button" class="edit-button" onclick="toggleEdit('personal')" id="editPersonalBtn">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </button>
                    </div>
                    <div class="info-grid" id="personalInfo">
                        <div class="info-item">
                            <span class="info-label">Full Name</span>
                            <span class="info-value" id="displayName"><?php echo htmlspecialchars($client['name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Age</span>
                            <span class="info-value" id="displayAge"><?php echo htmlspecialchars($client['age']); ?> years old</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Gender</span>
                            <span class="info-value" id="displayGender"><?php echo htmlspecialchars($client['gender']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Contact Number</span>
                            <span class="info-value" id="displayContact"><?php echo htmlspecialchars($client['contact']); ?></span>
                        </div>
                    </div>
                    <div id="personalForm" style="display: none;">
                        <div class="info-grid">
                            <div class="form-group">
                                <label class="form-label" for="name">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($client['name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="age">Age <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="age" name="age" value="<?php echo htmlspecialchars($client['age']); ?>" min="13" max="120" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
                                <select class="form-select" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?php echo $client['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $client['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                    <option value="Other" <?php echo $client['gender'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                                    <option value="Prefer not to say" <?php echo $client['gender'] === 'Prefer not to say' ? 'selected' : ''; ?>>Prefer not to say</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="contact">Contact Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="contact" name="contact" value="<?php echo htmlspecialchars($client['contact']); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="profile-section">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="bi bi-envelope"></i>Contact Information
                        </h3>
                        <button type="button" class="edit-button" onclick="toggleEdit('contact')" id="editContactBtn">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </button>
                    </div>
                    <div class="info-grid" id="contactInfo">
                        <div class="info-item">
                            <span class="info-label">Email Address</span>
                            <span class="info-value"><?php echo htmlspecialchars($client['email']); ?></span>
                        </div>
                    </div>
                    <div id="contactForm" style="display: none;">
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($client['email']); ?>" disabled>
                            <small class="text-muted">Email cannot be changed for security reasons. Contact support if you need to update your email address.</small>
                        </div>
                    </div>
                </div>

                <!-- Mental Health Information -->
                <div class="profile-section">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="bi bi-heart-pulse"></i>Mental Health Information
                        </h3>
                        <button type="button" class="edit-button" onclick="toggleEdit('health')" id="editHealthBtn">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </button>
                    </div>
                    <div id="healthInfo">
                        <div class="info-item">
                            <span class="info-label">Mental Health Concerns</span>
                            <span class="info-value <?php echo empty($client['mental_health_concerns']) ? 'empty' : ''; ?>" id="displayConcerns">
                                <?php echo !empty($client['mental_health_concerns']) ? nl2br(htmlspecialchars($client['mental_health_concerns'])) : 'No concerns specified'; ?>
                            </span>
                        </div>
                    </div>
                    <div id="healthForm" style="display: none;">
                        <div class="form-group">
                            <label class="form-label" for="mental_health_concerns">Mental Health Concerns (Optional)</label>
                            <textarea class="form-textarea" id="mental_health_concerns" name="mental_health_concerns" placeholder="Please share any mental health concerns or conditions you'd like us to be aware of. This information helps us provide better support and is kept confidential."><?php echo htmlspecialchars($client['mental_health_concerns'] ?? ''); ?></textarea>
                            <small class="text-muted">This information is confidential and helps us provide personalized support.</small>
                        </div>
                    </div>
                </div>

                <!-- Password Section -->
                <div class="password-section">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="bi bi-lock"></i>Change Password
                        </h3>
                        <button type="button" class="edit-button" onclick="toggleEdit('password')" id="editPasswordBtn">
                            <i class="bi bi-pencil me-1"></i>Change
                        </button>
                    </div>
                    <div id="passwordForm" style="display: none;">
                        <div class="info-grid">
                            <div class="form-group">
                                <label class="form-label" for="current_password">Current Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter your current password">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="new_password">New Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password (min. 6 characters)">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="confirm_password">Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons" id="actionButtons" style="display: none;">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-circle me-2"></i>Save Changes
                    </button>
                    <button type="button" class="btn-cancel" onclick="cancelEdit()">
                        <i class="bi bi-x-circle me-2"></i>Cancel
                    </button>
                </div>
            </form>

            <!-- Back Button -->
            <div class="text-center mt-4">
                <a href="client_dashboard.php" class="btn-back">
                    <i class="bi bi-arrow-left"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let editMode = {
            personal: false,
            contact: false,
            health: false,
            password: false
        };

        function toggleEdit(section) {
            const infoDiv = document.getElementById(section + 'Info');
            const formDiv = document.getElementById(section + 'Form');
            const editBtn = document.getElementById('edit' + section.charAt(0).toUpperCase() + section.slice(1) + 'Btn');
            const actionButtons = document.getElementById('actionButtons');

            if (editMode[section]) {
                // Cancel edit
                infoDiv.style.display = 'grid';
                formDiv.style.display = 'none';
                editBtn.innerHTML = '<i class="bi bi-pencil me-1"></i>Edit';
                editMode[section] = false;
            } else {
                // Enable edit
                // Hide all other sections
                Object.keys(editMode).forEach(key => {
                    if (key !== section && editMode[key]) {
                        const otherInfo = document.getElementById(key + 'Info');
                        const otherForm = document.getElementById(key + 'Form');
                        const otherBtn = document.getElementById('edit' + key.charAt(0).toUpperCase() + key.slice(1) + 'Btn');
                        if (otherInfo) otherInfo.style.display = 'grid';
                        if (otherForm) otherForm.style.display = 'none';
                        if (otherBtn) otherBtn.innerHTML = '<i class="bi bi-pencil me-1"></i>Edit';
                        editMode[key] = false;
                    }
                });

                infoDiv.style.display = 'none';
                formDiv.style.display = 'block';
                editBtn.innerHTML = '<i class="bi bi-x me-1"></i>Cancel';
                editMode[section] = true;
                actionButtons.style.display = 'flex';
            }

            // Scroll to form
            if (editMode[section]) {
                formDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        function cancelEdit() {
            Object.keys(editMode).forEach(key => {
                if (editMode[key]) {
                    const infoDiv = document.getElementById(key + 'Info');
                    const formDiv = document.getElementById(key + 'Form');
                    const editBtn = document.getElementById('edit' + key.charAt(0).toUpperCase() + key.slice(1) + 'Btn');
                    if (infoDiv) infoDiv.style.display = 'grid';
                    if (formDiv) formDiv.style.display = 'none';
                    if (editBtn) editBtn.innerHTML = '<i class="bi bi-pencil me-1"></i>Edit';
                    editMode[key] = false;
                }
            });
            document.getElementById('actionButtons').style.display = 'none';
        }

        // Form submission
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Validate password fields if password section is being edited
            if (editMode.password) {
                const currentPassword = document.getElementById('current_password').value;
                const newPassword = document.getElementById('new_password').value;
                const confirmPassword = document.getElementById('confirm_password').value;

                if (!currentPassword || !newPassword || !confirmPassword) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Password Fields Required',
                        text: 'Please fill in all password fields to change your password.',
                        confirmButtonColor: '#7FB3D3'
                    });
                    return;
                }

                if (newPassword.length < 6) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Password Too Short',
                        text: 'New password must be at least 6 characters long.',
                        confirmButtonColor: '#7FB3D3'
                    });
                    return;
                }

                if (newPassword !== confirmPassword) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Passwords Do Not Match',
                        text: 'Please make sure your new password and confirmation match.',
                        confirmButtonColor: '#7FB3D3'
                    });
                    return;
                }
            }

            Swal.fire({
                title: 'Save Changes?',
                text: 'Are you sure you want to save the changes to your profile?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#7FB3D3',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Save Changes',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Saving Profile...',
                        html: 'Please wait while we update your profile information.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form
                    this.submit();
                }
            });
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
