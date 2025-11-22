<?php
/**
 * LGU Fund Sponsorship Application
 * For clients who cannot afford counseling services
 */

require_once '../php/config.php';
require_once '../php/admin_helper.php';

// Check if client is logged in (optional)
$client_id = isset($_SESSION['client_id']) && $_SESSION['user_type'] === 'client' ? $_SESSION['client_id'] : null;
$client_name = isset($_SESSION['client_name']) ? $_SESSION['client_name'] : '';
$client_email = isset($_SESSION['client_email']) ? $_SESSION['client_email'] : '';

// Handle form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name'] ?? ($client_name ?: ''));
    $email = trim($_POST['email'] ?? ($client_email ?: ''));
    $contact = trim($_POST['contact'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $barangay = trim($_POST['barangay'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $monthly_income = trim($_POST['monthly_income'] ?? '');
    $household_size = trim($_POST['household_size'] ?? '');
    $reason = trim($_POST['reason'] ?? '');
    $status = 'pending';
    
    // Validation
    if (empty($full_name) || empty($email) || empty($contact) || empty($city) || empty($barangay) || empty($address)) {
        $error_message = 'Please fill in all required fields.';
    } else {
        try {
            $conn = getDBConnection();
            
            // Check if lgu_applications table exists, create if not
            try {
                $conn->exec("CREATE TABLE IF NOT EXISTS lgu_applications (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    client_id INT,
                    lgu_id INT,
                    full_name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL,
                    contact VARCHAR(20) NOT NULL,
                    city VARCHAR(100) NOT NULL,
                    barangay VARCHAR(100) NOT NULL,
                    address TEXT NOT NULL,
                    monthly_income DECIMAL(10, 2),
                    household_size INT,
                    reason TEXT,
                    status ENUM('pending', 'approved', 'rejected', 'expired') DEFAULT 'pending',
                    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    reviewed_at DATETIME NULL,
                    reviewed_by INT NULL,
                    notes TEXT NULL,
                    subsidy_amount DECIMAL(10, 2) DEFAULT 0.00,
                    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            } catch (PDOException $e) {
                // Table might already exist, try to add missing columns
                try {
                    $conn->exec("ALTER TABLE lgu_applications ADD COLUMN client_id INT");
                } catch (PDOException $e2) {}
                try {
                    $conn->exec("ALTER TABLE lgu_applications ADD COLUMN lgu_id INT");
                } catch (PDOException $e2) {}
                try {
                    $conn->exec("ALTER TABLE lgu_applications ADD COLUMN reviewed_by INT NULL");
                } catch (PDOException $e2) {}
                try {
                    $conn->exec("ALTER TABLE lgu_applications ADD COLUMN subsidy_amount DECIMAL(10, 2) DEFAULT 0.00");
                } catch (PDOException $e2) {}
            }
            
            // Insert application (with client_id if logged in)
            $stmt = $conn->prepare("INSERT INTO lgu_applications (client_id, full_name, email, contact, city, barangay, address, monthly_income, household_size, reason, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$client_id, $full_name, $email, $contact, $city, $barangay, $address, $monthly_income ?: null, $household_size ?: null, $reason, $status]);
            
            $application_id = $conn->lastInsertId();
            
            // Log subsidy application
            logSubsidyApplication($application_id, $client_id);
            
            $success_message = 'Your subsidy application has been submitted successfully! We will review your application and contact you within 3-5 business days.';
            
            // Clear form data
            $_POST = [];
            
        } catch (PDOException $e) {
            $error_message = 'Failed to submit application. Please try again or contact support.';
            error_log("LGU Application Error: " . $e->getMessage());
        }
    }
}

// Get list of participating cities (static list for prototype)
$participating_cities = [
    'Manila', 'Quezon City', 'Makati', 'Pasig', 'Mandaluyong',
    'Taguig', 'Marikina', 'Las Piñas', 'Parañaque', 'Muntinlupa',
    'Caloocan', 'Valenzuela', 'Malabon', 'Navotas', 'San Juan'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LGU Sponsorship Application - MindLink</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .application-header {
            background: linear-gradient(135deg, #FFA500 0%, #FF8C00 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 3rem;
        }
        
        .form-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border-left: 5px solid #FFA500;
        }
        
        .info-box {
            background: #FFF5E6;
            border-left: 4px solid #FFA500;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }
        
        .required {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.php">MindLink</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="client_dashboard.php">Back</a>
            </div>
        </div>
    </nav>

    <div class="application-header">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="bi bi-building me-3"></i>LGU Fund Sponsorship Application
            </h1>
            <p class="lead">Apply for financial assistance for mental health counseling services</p>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="info-box">
                    <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Application Information</h5>
                    <ul class="mb-0">
                        <li>This program is available only for residents of participating cities/municipalities</li>
                        <li>Applications are reviewed within 3-5 business days</li>
                        <li>Approved applicants will receive up to 5 free counseling sessions</li>
                        <li>You will be notified via email or phone once your application is reviewed</li>
                    </ul>
                </div>

                <?php if ($error_message): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success_message): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($success_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="form-card">
                    <form method="POST" action="" id="lguForm">
                        <h4 class="fw-bold mb-4">Personal Information</h4>
                        
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="full_name" class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name" required 
                                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address <span class="required">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="contact" class="form-label">Contact Number <span class="required">*</span></label>
                                <input type="tel" class="form-control" id="contact" name="contact" required
                                       placeholder="09XX XXX XXXX" value="<?php echo htmlspecialchars($_POST['contact'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="city" class="form-label">City/Municipality <span class="required">*</span></label>
                                <select class="form-select" id="city" name="city" required>
                                    <option value="">Select City</option>
                                    <?php foreach ($participating_cities as $city): ?>
                                        <option value="<?php echo htmlspecialchars($city); ?>" 
                                                <?php echo (isset($_POST['city']) && $_POST['city'] === $city) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($city); ?>
                                        </option>
                                    <?php endforeach; ?>
                                    <option value="other" <?php echo (isset($_POST['city']) && $_POST['city'] === 'other') ? 'selected' : ''; ?>>Other (Please specify)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3" id="otherCityDiv" style="display: none;">
                            <label for="other_city" class="form-label">Specify City/Municipality</label>
                            <input type="text" class="form-control" id="other_city" name="other_city"
                                   value="<?php echo htmlspecialchars($_POST['other_city'] ?? ''); ?>">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="barangay" class="form-label">Barangay <span class="required">*</span></label>
                                <input type="text" class="form-control" id="barangay" name="barangay" required
                                       value="<?php echo htmlspecialchars($_POST['barangay'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="household_size" class="form-label">Household Size</label>
                                <input type="number" class="form-control" id="household_size" name="household_size" min="1"
                                       value="<?php echo htmlspecialchars($_POST['household_size'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Complete Address <span class="required">*</span></label>
                            <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        </div>

                        <hr class="my-4">

                        <h4 class="fw-bold mb-4">Financial Information</h4>

                        <div class="mb-3">
                            <label for="monthly_income" class="form-label">Monthly Household Income (PHP)</label>
                            <input type="number" class="form-control" id="monthly_income" name="monthly_income" min="0" step="0.01"
                                   placeholder="0.00" value="<?php echo htmlspecialchars($_POST['monthly_income'] ?? ''); ?>">
                            <small class="text-muted">This information helps us assess your eligibility for the program.</small>
                        </div>

                        <div class="mb-3">
                            <label for="reason" class="form-label">Reason for Application</label>
                            <textarea class="form-control" id="reason" name="reason" rows="4" 
                                      placeholder="Please explain why you need financial assistance for mental health services..."><?php echo htmlspecialchars($_POST['reason'] ?? ''); ?></textarea>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-shield-check me-2"></i>
                            <strong>Privacy Notice:</strong> All information provided will be kept confidential and used solely for the purpose of processing your LGU sponsorship application.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="bi bi-send me-2"></i>Submit Application
                            </button>
                            <a href="../index.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Show/hide other city input
        document.getElementById('city').addEventListener('change', function() {
            const otherDiv = document.getElementById('otherCityDiv');
            if (this.value === 'other') {
                otherDiv.style.display = 'block';
                document.getElementById('other_city').required = true;
            } else {
                otherDiv.style.display = 'none';
                document.getElementById('other_city').required = false;
            }
        });

        // Form validation
        document.getElementById('lguForm').addEventListener('submit', function(e) {
            const city = document.getElementById('city').value;
            if (city === 'other') {
                const otherCity = document.getElementById('other_city').value.trim();
                if (!otherCity) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Information',
                        text: 'Please specify your city/municipality.',
                        confirmButtonColor: '#FFA500'
                    });
                    return false;
                }
            }
        });

        // Show success message with SweetAlert if form was submitted successfully
        <?php if ($success_message): ?>
        Swal.fire({
            icon: 'success',
            title: 'Application Submitted!',
            html: '<?php echo addslashes($success_message); ?>',
            confirmButtonColor: '#FFA500',
            confirmButtonText: 'OK'
        }).then(() => {
            // Reset form
            document.getElementById('lguForm').reset();
        });
        <?php endif; ?>
    </script>
</body>
</html>

