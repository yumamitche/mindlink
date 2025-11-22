<?php
/**
 * AI-Powered Screening Page
 */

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
    <title>AI-Powered Screening - MindLink</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="../index.php"><h1>MindLink</h1></a>
            </div>
            <div class="nav-links">
                <a href="client_dashboard.php">Dashboard</a>
                <span>Welcome, <?php echo htmlspecialchars($client_name); ?>!</span>
            </div>
        </div>
    </nav>

    <section class="form-section">
        <div class="container">
            <div class="form-container">
                <h2>AI-Powered Mental Health Screening</h2>
                <p class="form-subtitle">Answer these questions to get personalized insights about your mental wellness</p>

                <?php
                if (isset($_SESSION['screening_error'])) {
                    echo '<div class="alert alert-error">' . htmlspecialchars($_SESSION['screening_error']) . '</div>';
                    unset($_SESSION['screening_error']);
                }
                if (isset($_SESSION['screening_success'])) {
                    echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['screening_success']) . '</div>';
                    unset($_SESSION['screening_success']);
                }
                ?>

                <form action="../php/save_screening.php" method="POST" id="screeningForm">
                    <div class="form-group">
                        <label>1. How often do you feel anxious or worried?</label>
                        <select name="q1" required class="screening-question">
                            <option value="">Select an option</option>
                            <option value="0">Never</option>
                            <option value="1">Rarely</option>
                            <option value="2">Sometimes</option>
                            <option value="3">Often</option>
                            <option value="4">Always</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>2. How is your sleep quality?</label>
                        <select name="q2" required class="screening-question">
                            <option value="">Select an option</option>
                            <option value="0">Excellent</option>
                            <option value="1">Good</option>
                            <option value="2">Fair</option>
                            <option value="3">Poor</option>
                            <option value="4">Very Poor</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>3. How would you rate your overall mood?</label>
                        <select name="q3" required class="screening-question">
                            <option value="">Select an option</option>
                            <option value="0">Very Positive</option>
                            <option value="1">Positive</option>
                            <option value="2">Neutral</option>
                            <option value="3">Negative</option>
                            <option value="4">Very Negative</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>4. How often do you feel overwhelmed?</label>
                        <select name="q4" required class="screening-question">
                            <option value="">Select an option</option>
                            <option value="0">Never</option>
                            <option value="1">Rarely</option>
                            <option value="2">Sometimes</option>
                            <option value="3">Often</option>
                            <option value="4">Always</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>5. How is your energy level?</label>
                        <select name="q5" required class="screening-question">
                            <option value="">Select an option</option>
                            <option value="0">Very High</option>
                            <option value="1">High</option>
                            <option value="2">Moderate</option>
                            <option value="3">Low</option>
                            <option value="4">Very Low</option>
                        </select>
                    </div>

                    <input type="hidden" name="score" id="totalScore">
                    <input type="hidden" name="result_category" id="resultCategory">
                    <input type="hidden" name="recommendations" id="recommendations">

                    <button type="submit" class="btn-primary btn-full">Submit Screening</button>
                </form>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('screeningForm').addEventListener('submit', function(e) {
            const questions = document.querySelectorAll('.screening-question');
            let totalScore = 0;
            
            questions.forEach(q => {
                totalScore += parseInt(q.value) || 0;
            });
            
            document.getElementById('totalScore').value = totalScore;
            
            // Determine category and recommendations
            let category, recommendations;
            if (totalScore <= 5) {
                category = 'Low Risk';
                recommendations = 'Your mental wellness appears to be in good shape. Continue maintaining healthy habits and self-care practices.';
            } else if (totalScore <= 10) {
                category = 'Moderate Risk';
                recommendations = 'Consider incorporating stress management techniques and self-help tools. Regular check-ins with a counselor may be beneficial.';
            } else if (totalScore <= 15) {
                category = 'High Risk';
                recommendations = 'It is recommended to speak with a mental health professional. Consider booking an appointment with a counselor.';
            } else {
                category = 'Very High Risk';
                recommendations = 'Please seek professional help immediately. Book an appointment with a counselor or contact a mental health hotline.';
            }
            
            document.getElementById('resultCategory').value = category;
            document.getElementById('recommendations').value = recommendations;
        });
    </script>
</body>
</html>

