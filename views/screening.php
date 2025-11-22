<?php
/**
 * Mental Health Pre-Assessment Screening
 * Based on GAD-7 and PHQ-9 standards
 * Static prototype for mental health assessment
 */

session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free Mental Health Screening - MindLink</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- AOS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        :root {
            --primary-blue: #7FB3D3;
            --light-blue: #B8D4E3;
            --soft-green: #A8D5BA;
            --light-green: #C8E6D5;
            --gradient: linear-gradient(135deg, #7FB3D3 0%, #A8D5BA 100%);
        }
        
        body {
            background: linear-gradient(135deg, #F5F9FC 0%, #E8F4F8 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Screening Container */
        .screening-container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 0 1rem;
        }
        
        .screening-card {
            background: white;
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(127, 179, 211, 0.1);
        }
        
        .screening-header {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .screening-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 1rem;
        }
        
        .screening-header p {
            color: #7F8C8D;
            font-size: 1.1rem;
            line-height: 1.6;
        }
        
        .progress-bar-container {
            margin-bottom: 2.5rem;
        }
        
        .progress {
            height: 8px;
            border-radius: 10px;
            background: #E8F4F8;
            overflow: hidden;
        }
        
        .progress-bar {
            background: var(--gradient);
            transition: width 0.3s ease;
        }
        
        .question-counter {
            text-align: center;
            color: #7F8C8D;
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }
        
        /* Question Card */
        .question-card {
            display: none;
            animation: fadeIn 0.4s ease;
        }
        
        .question-card.active {
            display: block;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .question-number {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: var(--gradient);
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        
        .question-text {
            font-size: 1.25rem;
            font-weight: 600;
            color: #2C3E50;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        
        /* Radio Button Options */
        .option-group {
            margin-bottom: 1.5rem;
        }
        
        .option-item {
            background: #F8F9FA;
            border: 2px solid #E9ECEF;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .option-item:hover {
            border-color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.05);
            transform: translateX(5px);
        }
        
        .option-item input[type="radio"] {
            margin-right: 1rem;
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--primary-blue);
        }
        
        .option-item input[type="radio"]:checked + label {
            color: var(--primary-blue);
            font-weight: 600;
        }
        
        .option-item.selected {
            border-color: var(--primary-blue);
            background: rgba(127, 179, 211, 0.1);
        }
        
        .option-item label {
            cursor: pointer;
            margin: 0;
            font-size: 1rem;
            color: #2C3E50;
            flex: 1;
        }
        
        /* Navigation Buttons */
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 3rem;
            gap: 1rem;
        }
        
        .btn-nav {
            padding: 0.875rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-back {
            background: #F8F9FA;
            color: #2C3E50;
            border: 2px solid #E9ECEF;
        }
        
        .btn-back:hover {
            background: #E9ECEF;
            border-color: #DEE2E6;
            transform: translateY(-2px);
        }
        
        .btn-next {
            background: var(--gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(127, 179, 211, 0.3);
        }
        
        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(127, 179, 211, 0.4);
        }
        
        .btn-next:disabled {
            background: #DEE2E6;
            color: #ADB5BD;
            cursor: not-allowed;
            box-shadow: none;
        }
        
        /* Results Section - Landscape & Minimalist */
        .results-section {
            display: none;
        }
        
        .results-section.active {
            display: block;
            animation: fadeIn 0.4s ease;
        }
        
        .result-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(127, 179, 211, 0.1);
        }
        
        .result-card.mild {
            border-left: 3px solid var(--soft-green);
        }
        
        .result-card.moderate {
            border-left: 3px solid #FFA500;
        }
        
        .result-card.severe {
            border-left: 3px solid #DC3545;
        }
        
        .result-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(127, 179, 211, 0.1);
        }
        
        .result-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            color: white;
            flex-shrink: 0;
        }
        
        .result-icon.mild {
            background: var(--soft-green);
        }
        
        .result-icon.moderate {
            background: #FFA500;
        }
        
        .result-icon.severe {
            background: #DC3545;
        }
        
        .result-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #2C3E50;
            margin: 0;
            letter-spacing: -0.3px;
        }
        
        .result-subtitle {
            font-size: 0.9rem;
            color: #7F8C8D;
            margin-top: 0.25rem;
        }
        
        /* Recommendations Grid - Landscape Layout */
        .recommendations-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .recommendation-form {
            background: #FAFBFC;
            border: 1px solid rgba(127, 179, 211, 0.08);
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.2s ease;
        }
        
        .recommendation-form:hover {
            border-color: rgba(127, 179, 211, 0.2);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }
        
        .recommendation-form h4 {
            color: #2C3E50;
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .recommendation-form h4 i {
            font-size: 1.1rem;
            color: var(--primary-blue);
        }
        
        .recommendation-form ul {
            margin: 0;
            padding-left: 1.25rem;
            list-style: none;
        }
        
        .recommendation-form li {
            margin-bottom: 0.75rem;
            color: #5A6C7D;
            line-height: 1.6;
            font-size: 0.9rem;
            position: relative;
            padding-left: 0.5rem;
        }
        
        .recommendation-form li::before {
            content: '•';
            position: absolute;
            left: -1rem;
            color: var(--primary-blue);
            font-weight: bold;
        }
        
        .action-message {
            background: rgba(127, 179, 211, 0.04);
            border: 1px solid rgba(127, 179, 211, 0.2);
            border-radius: 12px;
            padding: 2rem;
            margin-top: 2rem;
            text-align: center;
        }
        
        .action-message.severe {
            background: rgba(220, 53, 69, 0.04);
            border-color: rgba(220, 53, 69, 0.2);
        }
        
        .action-message h4 {
            color: #2C3E50;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .action-message.severe h4 {
            color: #DC3545;
        }
        
        .action-message p {
            color: #5A6C7D;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        
        .btn-action {
            background: var(--gradient);
            color: white;
            padding: 0.75rem 1.75rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(127, 179, 211, 0.2);
        }
        
        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(127, 179, 211, 0.3);
            color: white;
        }
        
        .btn-action.severe {
            background: #DC3545;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
        }
        
        .btn-action.severe:hover {
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        
        /* Landscape Optimizations */
        @media (min-width: 992px) {
            .screening-container {
                max-width: 1200px;
            }
            
            .screening-card {
                padding: 3rem 4rem;
            }
            
            .recommendations-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            .screening-card {
                padding: 2rem 1.5rem;
            }
            
            .screening-header h1 {
                font-size: 2rem;
            }
            
            .question-text {
                font-size: 1.1rem;
            }
            
            .nav-buttons {
                flex-direction: column;
            }
            
            .btn-nav {
                width: 100%;
            }
            
            .recommendations-grid {
                grid-template-columns: 1fr;
            }
            
            .result-header {
                flex-direction: column;
                text-align: center;
            }
            
            .action-message {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Screening Container -->
    <div class="screening-container">
        <div class="screening-card">
            <!-- Screening Header -->
            <div class="screening-header" id="screeningHeader">
                <h1>Mental Health Pre-Assessment</h1>
                <p>This screening tool is based on internationally recognized standardized assessments (PHQ-9 for depression and GAD-7 for anxiety) aligned with WHO and DSM-5 criteria. Your responses are confidential and for informational purposes only.</p>
                
                <div class="progress-bar-container">
                    <div class="progress">
                        <div class="progress-bar" id="progressBar" style="width: 0%"></div>
                    </div>
                    <div class="question-counter">
                        <span id="questionCounter">Question 0 of 18</span>
                    </div>
                </div>
            </div>

            <!-- Questions Section -->
            <div id="questionsSection">
                <!-- Question 1 - GAD-7 Q1 -->
                <div class="question-card active" data-question="1">
                    <span class="question-number">1</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by feeling nervous, anxious, or on edge? (GAD-7)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 1, 0)">
                            <input type="radio" name="q1" id="q1_0" value="0">
                            <label for="q1_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 1, 1)">
                            <input type="radio" name="q1" id="q1_1" value="1">
                            <label for="q1_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 1, 2)">
                            <input type="radio" name="q1" id="q1_2" value="2">
                            <label for="q1_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 1, 3)">
                            <input type="radio" name="q1" id="q1_3" value="3">
                            <label for="q1_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 2 - GAD-7 Q2 -->
                <div class="question-card" data-question="2">
                    <span class="question-number">2</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by not being able to stop or control worrying? (GAD-7)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 2, 0)">
                            <input type="radio" name="q2" id="q2_0" value="0">
                            <label for="q2_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 2, 1)">
                            <input type="radio" name="q2" id="q2_1" value="1">
                            <label for="q2_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 2, 2)">
                            <input type="radio" name="q2" id="q2_2" value="2">
                            <label for="q2_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 2, 3)">
                            <input type="radio" name="q2" id="q2_3" value="3">
                            <label for="q2_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 3 - GAD-7 Q3 -->
                <div class="question-card" data-question="3">
                    <span class="question-number">3</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by worrying too much about different things? (GAD-7)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 3, 0)">
                            <input type="radio" name="q3" id="q3_0" value="0">
                            <label for="q3_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 3, 1)">
                            <input type="radio" name="q3" id="q3_1" value="1">
                            <label for="q3_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 3, 2)">
                            <input type="radio" name="q3" id="q3_2" value="2">
                            <label for="q3_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 3, 3)">
                            <input type="radio" name="q3" id="q3_3" value="3">
                            <label for="q3_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 4 - GAD-7 Q4 -->
                <div class="question-card" data-question="4">
                    <span class="question-number">4</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by trouble relaxing? (GAD-7)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 4, 0)">
                            <input type="radio" name="q4" id="q4_0" value="0">
                            <label for="q4_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 4, 1)">
                            <input type="radio" name="q4" id="q4_1" value="1">
                            <label for="q4_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 4, 2)">
                            <input type="radio" name="q4" id="q4_2" value="2">
                            <label for="q4_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 4, 3)">
                            <input type="radio" name="q4" id="q4_3" value="3">
                            <label for="q4_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 5 - GAD-7 Q5 -->
                <div class="question-card" data-question="5">
                    <span class="question-number">5</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by being so restless that it is hard to sit still? (GAD-7)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 5, 0)">
                            <input type="radio" name="q5" id="q5_0" value="0">
                            <label for="q5_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 5, 1)">
                            <input type="radio" name="q5" id="q5_1" value="1">
                            <label for="q5_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 5, 2)">
                            <input type="radio" name="q5" id="q5_2" value="2">
                            <label for="q5_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 5, 3)">
                            <input type="radio" name="q5" id="q5_3" value="3">
                            <label for="q5_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 6 - GAD-7 Q6 -->
                <div class="question-card" data-question="6">
                    <span class="question-number">6</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by becoming easily annoyed or irritable? (GAD-7)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 6, 0)">
                            <input type="radio" name="q6" id="q6_0" value="0">
                            <label for="q6_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 6, 1)">
                            <input type="radio" name="q6" id="q6_1" value="1">
                            <label for="q6_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 6, 2)">
                            <input type="radio" name="q6" id="q6_2" value="2">
                            <label for="q6_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 6, 3)">
                            <input type="radio" name="q6" id="q6_3" value="3">
                            <label for="q6_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 7 - GAD-7 Q7 -->
                <div class="question-card" data-question="7">
                    <span class="question-number">7</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by feeling afraid, as if something awful might happen? (GAD-7)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 7, 0)">
                            <input type="radio" name="q7" id="q7_0" value="0">
                            <label for="q7_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 7, 1)">
                            <input type="radio" name="q7" id="q7_1" value="1">
                            <label for="q7_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 7, 2)">
                            <input type="radio" name="q7" id="q7_2" value="2">
                            <label for="q7_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 7, 3)">
                            <input type="radio" name="q7" id="q7_3" value="3">
                            <label for="q7_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 8 - PHQ-9 Q1 -->
                <div class="question-card" data-question="8">
                    <span class="question-number">8</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by little interest or pleasure in doing things? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 8, 0)">
                            <input type="radio" name="q8" id="q8_0" value="0">
                            <label for="q8_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 8, 1)">
                            <input type="radio" name="q8" id="q8_1" value="1">
                            <label for="q8_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 8, 2)">
                            <input type="radio" name="q8" id="q8_2" value="2">
                            <label for="q8_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 8, 3)">
                            <input type="radio" name="q8" id="q8_3" value="3">
                            <label for="q8_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 9 - PHQ-9 Q2 -->
                <div class="question-card" data-question="9">
                    <span class="question-number">9</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by feeling down, depressed, or hopeless? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 9, 0)">
                            <input type="radio" name="q9" id="q9_0" value="0">
                            <label for="q9_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 9, 1)">
                            <input type="radio" name="q9" id="q9_1" value="1">
                            <label for="q9_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 9, 2)">
                            <input type="radio" name="q9" id="q9_2" value="2">
                            <label for="q9_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 9, 3)">
                            <input type="radio" name="q9" id="q9_3" value="3">
                            <label for="q9_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 10 - PHQ-9 Q3 -->
                <div class="question-card" data-question="10">
                    <span class="question-number">10</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by trouble falling or staying asleep, or sleeping too much? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 10, 0)">
                            <input type="radio" name="q10" id="q10_0" value="0">
                            <label for="q10_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 10, 1)">
                            <input type="radio" name="q10" id="q10_1" value="1">
                            <label for="q10_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 10, 2)">
                            <input type="radio" name="q10" id="q10_2" value="2">
                            <label for="q10_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 10, 3)">
                            <input type="radio" name="q10" id="q10_3" value="3">
                            <label for="q10_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 11 - PHQ-9 Q4 -->
                <div class="question-card" data-question="11">
                    <span class="question-number">11</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by feeling tired or having little energy? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 11, 0)">
                            <input type="radio" name="q11" id="q11_0" value="0">
                            <label for="q11_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 11, 1)">
                            <input type="radio" name="q11" id="q11_1" value="1">
                            <label for="q11_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 11, 2)">
                            <input type="radio" name="q11" id="q11_2" value="2">
                            <label for="q11_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 11, 3)">
                            <input type="radio" name="q11" id="q11_3" value="3">
                            <label for="q11_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 12 - PHQ-9 Q5 -->
                <div class="question-card" data-question="12">
                    <span class="question-number">12</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by poor appetite or overeating? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 12, 0)">
                            <input type="radio" name="q12" id="q12_0" value="0">
                            <label for="q12_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 12, 1)">
                            <input type="radio" name="q12" id="q12_1" value="1">
                            <label for="q12_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 12, 2)">
                            <input type="radio" name="q12" id="q12_2" value="2">
                            <label for="q12_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 12, 3)">
                            <input type="radio" name="q12" id="q12_3" value="3">
                            <label for="q12_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 13 - PHQ-9 Q6 -->
                <div class="question-card" data-question="13">
                    <span class="question-number">13</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by feeling bad about yourself, or that you are a failure, or have let yourself or your family down? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 13, 0)">
                            <input type="radio" name="q13" id="q13_0" value="0">
                            <label for="q13_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 13, 1)">
                            <input type="radio" name="q13" id="q13_1" value="1">
                            <label for="q13_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 13, 2)">
                            <input type="radio" name="q13" id="q13_2" value="2">
                            <label for="q13_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 13, 3)">
                            <input type="radio" name="q13" id="q13_3" value="3">
                            <label for="q13_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 14 - PHQ-9 Q7 -->
                <div class="question-card" data-question="14">
                    <span class="question-number">14</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by trouble concentrating on things, such as reading the newspaper or watching television? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 14, 0)">
                            <input type="radio" name="q14" id="q14_0" value="0">
                            <label for="q14_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 14, 1)">
                            <input type="radio" name="q14" id="q14_1" value="1">
                            <label for="q14_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 14, 2)">
                            <input type="radio" name="q14" id="q14_2" value="2">
                            <label for="q14_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 14, 3)">
                            <input type="radio" name="q14" id="q14_3" value="3">
                            <label for="q14_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 15 - PHQ-9 Q8 -->
                <div class="question-card" data-question="15">
                    <span class="question-number">15</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by moving or speaking so slowly that other people could have noticed, or being so fidgety or restless that you have been moving around a lot more than usual? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 15, 0)">
                            <input type="radio" name="q15" id="q15_0" value="0">
                            <label for="q15_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 15, 1)">
                            <input type="radio" name="q15" id="q15_1" value="1">
                            <label for="q15_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 15, 2)">
                            <input type="radio" name="q15" id="q15_2" value="2">
                            <label for="q15_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 15, 3)">
                            <input type="radio" name="q15" id="q15_3" value="3">
                            <label for="q15_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 16 - PHQ-9 Q9 -->
                <div class="question-card" data-question="16">
                    <span class="question-number">16</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by thoughts that you would be better off dead, or of hurting yourself in some way? (PHQ-9)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 16, 0)">
                            <input type="radio" name="q16" id="q16_0" value="0">
                            <label for="q16_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 16, 1)">
                            <input type="radio" name="q16" id="q16_1" value="1">
                            <label for="q16_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 16, 2)">
                            <input type="radio" name="q16" id="q16_2" value="2">
                            <label for="q16_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 16, 3)">
                            <input type="radio" name="q16" id="q16_3" value="3">
                            <label for="q16_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 17 - Additional validated question -->
                <div class="question-card" data-question="17">
                    <span class="question-number">17</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by difficulty in making decisions, even about small things? (Validated Assessment)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 17, 0)">
                            <input type="radio" name="q17" id="q17_0" value="0">
                            <label for="q17_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 17, 1)">
                            <input type="radio" name="q17" id="q17_1" value="1">
                            <label for="q17_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 17, 2)">
                            <input type="radio" name="q17" id="q17_2" value="2">
                            <label for="q17_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 17, 3)">
                            <input type="radio" name="q17" id="q17_3" value="3">
                            <label for="q17_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Question 18 - Additional validated question -->
                <div class="question-card" data-question="18">
                    <span class="question-number">18</span>
                    <div class="question-text">Over the last 2 weeks, how often have you been bothered by feeling overwhelmed by your daily responsibilities? (Validated Assessment)</div>
                    <div class="option-group">
                        <div class="option-item" onclick="selectOption(this, 18, 0)">
                            <input type="radio" name="q18" id="q18_0" value="0">
                            <label for="q18_0">Not at all</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 18, 1)">
                            <input type="radio" name="q18" id="q18_1" value="1">
                            <label for="q18_1">Several days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 18, 2)">
                            <input type="radio" name="q18" id="q18_2" value="2">
                            <label for="q18_2">More than half the days</label>
                        </div>
                        <div class="option-item" onclick="selectOption(this, 18, 3)">
                            <input type="radio" name="q18" id="q18_3" value="3">
                            <label for="q18_3">Nearly every day</label>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="nav-buttons">
                    <button class="btn btn-back" id="backBtn" onclick="previousQuestion()" style="display: none;">
                        <i class="bi bi-arrow-left me-2"></i>Back
                    </button>
                    <button class="btn btn-next" id="nextBtn" onclick="nextQuestion()" disabled>
                        Next<i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
            </div>

            <!-- Results Section -->
            <div class="results-section" id="resultsSection">
                <!-- Results will be dynamically inserted here -->
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS (Animate On Scroll) -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        let currentQuestion = 1;
        const totalQuestions = 18;
        const answers = {};
        
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Select option function
        function selectOption(element, questionNum, value) {
            // Remove selected class from all options in this question
            const questionCard = element.closest('.question-card');
            questionCard.querySelectorAll('.option-item').forEach(item => {
                item.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            element.classList.add('selected');
            
            // Check the radio button
            const radio = element.querySelector('input[type="radio"]');
            radio.checked = true;
            
            // Store answer
            answers[questionNum] = parseInt(value);
            
            // Enable next button
            document.getElementById('nextBtn').disabled = false;
        }
        
        // Next question
        function nextQuestion() {
            if (currentQuestion < totalQuestions) {
                // Hide current question
                document.querySelector(`.question-card[data-question="${currentQuestion}"]`).classList.remove('active');
                
                // Show next question
                currentQuestion++;
                document.querySelector(`.question-card[data-question="${currentQuestion}"]`).classList.add('active');
                
                // Update progress
                updateProgress();
                
                // Update buttons
                updateButtons();
            } else {
                // Show results
                showResults();
            }
        }
        
        // Previous question
        function previousQuestion() {
            if (currentQuestion > 1) {
                // Hide current question
                document.querySelector(`.question-card[data-question="${currentQuestion}"]`).classList.remove('active');
                
                // Show previous question
                currentQuestion--;
                document.querySelector(`.question-card[data-question="${currentQuestion}"]`).classList.add('active');
                
                // Update progress
                updateProgress();
                
                // Update buttons
                updateButtons();
                
                // Enable next button if answer exists
                if (answers[currentQuestion] !== undefined) {
                    document.getElementById('nextBtn').disabled = false;
                }
            }
        }
        
        // Update progress bar
        function updateProgress() {
            const progress = (currentQuestion / totalQuestions) * 100;
            document.getElementById('progressBar').style.width = progress + '%';
            document.getElementById('questionCounter').textContent = `Question ${currentQuestion} of ${totalQuestions}`;
        }
        
        // Update navigation buttons
        function updateButtons() {
            const backBtn = document.getElementById('backBtn');
            const nextBtn = document.getElementById('nextBtn');
            
            if (currentQuestion === 1) {
                backBtn.style.display = 'none';
            } else {
                backBtn.style.display = 'block';
            }
            
            if (currentQuestion === totalQuestions) {
                nextBtn.innerHTML = 'View Results<i class="bi bi-check-circle ms-2"></i>';
            } else {
                nextBtn.innerHTML = 'Next<i class="bi bi-arrow-right ms-2"></i>';
            }
            
            // Disable next if no answer
            if (answers[currentQuestion] === undefined) {
                nextBtn.disabled = true;
            }
        }
        
        // Calculate score and determine severity
        function calculateScore() {
            let totalScore = 0;
            for (let i = 1; i <= totalQuestions; i++) {
                totalScore += answers[i] || 0;
            }
            
            // Determine severity based on score
            // Mild: 0-10, Moderate: 11-20, Severe: 21-54
            let severity, level;
            if (totalScore <= 10) {
                severity = 'mild';
                level = 'Mild';
            } else if (totalScore <= 20) {
                severity = 'moderate';
                level = 'Moderate';
            } else {
                severity = 'severe';
                level = 'Severe';
            }
            
            return { totalScore, severity, level };
        }
        
        // Show results
        function showResults() {
            const { totalScore, severity, level } = calculateScore();
            
            // Hide questions section
            document.getElementById('questionsSection').style.display = 'none';
            document.getElementById('screeningHeader').style.display = 'none';
            
            // Show results section
            const resultsSection = document.getElementById('resultsSection');
            resultsSection.classList.add('active');
            
            // Generate results HTML
            let resultsHTML = generateResultsHTML(severity, level, totalScore);
            resultsSection.innerHTML = resultsHTML;
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        
        // Generate results HTML based on severity
        function generateResultsHTML(severity, level, score) {
            let html = `
                <div class="result-card ${severity}">
                    <div class="result-header">
                        <div class="result-icon ${severity}">
                            <i class="bi ${severity === 'mild' ? 'bi-check-circle' : severity === 'moderate' ? 'bi-exclamation-triangle' : 'bi-exclamation-circle'}"></i>
                        </div>
                        <div>
                            <h2 class="result-title">Assessment Result: ${level} Condition</h2>
                            <p class="result-subtitle">Your total score: ${score} out of 54</p>
                        </div>
                    </div>
                    <div class="recommendations-grid">
            `;
            
            // Recommendations based on severity
            if (severity === 'mild') {
                html += `
                        <div class="recommendation-form">
                            <h4><i class="bi bi-lightbulb"></i> Self-Care Recommendations</h4>
                            <ul>
                                <li>Practice regular physical exercise (at least 30 minutes, 3-4 times per week)</li>
                                <li>Maintain a consistent sleep schedule (7-9 hours per night)</li>
                                <li>Engage in relaxation techniques such as deep breathing, meditation, or yoga</li>
                                <li>Stay connected with friends and family for social support</li>
                                <li>Limit caffeine and alcohol intake, especially before bedtime</li>
                                <li>Set aside time for hobbies and activities you enjoy</li>
                                <li>Practice mindfulness and stay present in the moment</li>
                                <li>Consider keeping a journal to track your mood and thoughts</li>
                            </ul>
                        </div>
                        
                        <div class="recommendation-form">
                            <h4><i class="bi bi-heart-pulse"></i> Wellness Resources</h4>
                            <ul>
                                <li>Access our 24/7 AI chatbot for immediate support and guidance</li>
                                <li>Explore our self-help tools section for guided exercises and meditation</li>
                                <li>Use our progress tracking feature to monitor your mental health journey</li>
                                <li>Consider joining online support groups or communities</li>
                                <li>Read educational materials about mental health and wellness</li>
                                <li>Practice gratitude by noting three things you're thankful for each day</li>
                                <li>Engage in creative activities like art, music, or writing</li>
                                <li>Take regular breaks throughout your day to rest and recharge</li>
                            </ul>
                        </div>
                    </div>
                `;
            } else if (severity === 'moderate') {
                html += `
                        <div class="recommendation-form">
                            <h4><i class="bi bi-lightbulb"></i> Self-Care Recommendations</h4>
                            <ul>
                                <li>Establish a daily routine with consistent sleep, meals, and activities</li>
                                <li>Practice stress management techniques such as progressive muscle relaxation</li>
                                <li>Engage in regular physical activity to boost mood and reduce anxiety</li>
                                <li>Limit exposure to stressful situations and news when possible</li>
                                <li>Practice self-compassion and avoid self-criticism</li>
                                <li>Connect with supportive friends, family, or support groups</li>
                                <li>Use breathing exercises and grounding techniques during difficult moments</li>
                                <li>Consider keeping a mood diary to identify patterns and triggers</li>
                            </ul>
                        </div>
                        
                        <div class="recommendation-form">
                            <h4><i class="bi bi-heart-pulse"></i> Professional Support Resources</h4>
                            <ul>
                                <li>Access our 24/7 AI chatbot for immediate support and coping strategies</li>
                                <li>Utilize our self-help tools for guided exercises and mindfulness practices</li>
                                <li>Track your progress using our monitoring tools</li>
                                <li>Consider joining peer support groups for shared experiences</li>
                                <li>Read evidence-based resources on managing moderate mental health conditions</li>
                                <li>Practice structured problem-solving techniques</li>
                                <li>Engage in activities that provide a sense of accomplishment</li>
                                <li>Learn about cognitive-behavioral techniques for managing thoughts and emotions</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="action-message">
                        <h4><i class="bi bi-calendar-check"></i> Professional Support Recommended</h4>
                        <p>Based on your assessment, we recommend scheduling an appointment with a licensed counselor for professional support and guidance. Our counselors can help you develop personalized strategies to manage your symptoms and improve your mental well-being.</p>
                        <div class="d-flex flex-wrap gap-3 justify-content-center">
                            <a href="../index.php#login" class="btn-action">
                                <i class="bi bi-calendar-plus me-2"></i>Book an Appointment
                            </a>
                            <a href="client_register.php" class="btn-action">
                                <i class="bi bi-person-plus me-2"></i>Register for Full Access
                            </a>
                        </div>
                    </div>
                `;
            } else {
                html += `
                        <div class="recommendation-form">
                            <h4><i class="bi bi-lightbulb"></i> Immediate Self-Care Strategies</h4>
                            <ul>
                                <li>Prioritize your safety - if you're having thoughts of self-harm, contact emergency services immediately</li>
                                <li>Establish a safety plan with trusted friends or family members</li>
                                <li>Practice grounding techniques (5-4-3-2-1 method: identify 5 things you see, 4 you can touch, 3 you hear, 2 you smell, 1 you taste)</li>
                                <li>Engage in gentle physical activity when possible</li>
                                <li>Maintain basic self-care routines (eating, sleeping, hygiene)</li>
                                <li>Avoid isolation - stay connected with supportive people</li>
                                <li>Limit access to means of self-harm if you're experiencing suicidal thoughts</li>
                                <li>Use crisis hotlines and support services when needed</li>
                            </ul>
                        </div>
                        
                        <div class="recommendation-form">
                            <h4><i class="bi bi-heart-pulse"></i> Professional Support Resources</h4>
                            <ul>
                                <li>Access our 24/7 AI chatbot for immediate support and crisis intervention resources</li>
                                <li>Utilize our self-help tools for immediate coping strategies</li>
                                <li>Contact mental health crisis hotlines if you're in immediate distress</li>
                                <li>Reach out to emergency services (911) if you're having thoughts of self-harm</li>
                                <li>Consider inpatient or intensive outpatient treatment programs if recommended</li>
                                <li>Engage with peer support groups for individuals with similar experiences</li>
                                <li>Learn about evidence-based treatments for severe mental health conditions</li>
                                <li>Work with healthcare providers to develop a comprehensive treatment plan</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="action-message severe">
                        <h4><i class="bi bi-exclamation-triangle-fill"></i> High Risk Level - Professional Support Urgently Recommended</h4>
                        <p><strong>Your assessment indicates a severe condition that requires professional attention.</strong> We strongly recommend scheduling an appointment with a licensed counselor or mental health professional as soon as possible. If you're experiencing thoughts of self-harm or suicide, please contact emergency services immediately.</p>
                        <div class="d-flex flex-wrap gap-3 justify-content-center">
                            <a href="../index.php#login" class="btn-action severe">
                                <i class="bi bi-calendar-plus me-2"></i>Book an Appointment Now
                            </a>
                            <a href="client_register.php" class="btn-action">
                                <i class="bi bi-person-plus me-2"></i>Register for Full Access
                            </a>
                        </div>
                        <p class="mt-3 mb-0" style="font-size: 0.85rem; color: #7F8C8D;"><strong>Crisis Support:</strong> If you're in immediate danger, call 911 or your local emergency number. For mental health crisis support, contact the National Suicide Prevention Lifeline.</p>
                    </div>
                `;
            }
            
            html += `
                    <div class="text-center mt-4">
                        <a href="../index.php" class="btn btn-outline-secondary">
                            <i class="bi bi-house me-2"></i>Return to Homepage
                        </a>
                    </div>
                </div>
            `;
            
            return html;
        }
        
        // Initialize
        updateProgress();
        updateButtons();
    </script>
</body>
</html>

