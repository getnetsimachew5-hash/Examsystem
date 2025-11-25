<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Exam - Question <?php echo $current_question + 1; ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Enhanced Global Styles for Better Layout and Readability */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); /* Subtle gradient for modern feel */
            min-height: 100vh;
            color: #2c3e50; /* Darker gray for better contrast */
            font-size: 1.1em; /* Base font size increased */
            line-height: 1.6;
            padding: 1rem; /* Outer padding for breathing room */
        }

        /* Proctor Status - Enhanced with better positioning and style */
        .proctor-status {
            position: fixed;
            top: 1rem;
            right: 1rem;
            background: #dc3545; /* Red for warning */
            color: white;
            padding: 0.8rem 1.2rem;
            border-radius: 20px;
            font-size: 1em;
            font-weight: 600;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
            animation: pulse 2s infinite; /* Subtle pulse for attention */
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Exam Container - Card-like with shadow and better margins */
        .exam-container {
            max-width: 800px;
            margin: 2rem auto; /* Centered with generous top/bottom margin */
            background: white;
            border-radius: 16px; /* Softer rounded corners */
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1); /* Deeper shadow for depth */
            overflow: hidden; /* Ensures rounded corners on children */
            padding: 0; /* No inner padding; handled by children */
        }

        /* Exam Header - Improved layout and sizing */
        .exam-header {
            background: linear-gradient(135deg, #007BFF 0%, #0056b3 100%); /* Blue gradient */
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .exam-title {
            font-size: 2.5em; /* Larger title */
            margin-bottom: 1rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .progress-bar {
            width: 100%;
            height: 8px; /* Thicker bar */
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
            overflow: hidden;
            margin: 1rem 0;
        }
        .progress-fill {
            height: 100%;
            background: #28a745; /* Green for progress */
            transition: width 0.3s ease; /* Smooth animation */
            border-radius: 4px;
        }
        #timer {
            font-size: 1.4em; /* Larger timer text */
            font-weight: 600;
            margin-top: 1rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* Question Section - Better layout with padding and borders */
        .question-section {
            padding: 3rem; /* Generous padding */
            border-bottom: 1px solid #e9ecef; /* Subtle divider */
        }
        .question-number {
            font-size: 1.2em;
            color: #6c757d;
            margin-bottom: 1rem;
            font-weight: 500;
        }
        .question-text {
            font-size: 1.8em; /* Significantly larger question text */
            color: #2c3e50; /* Dark blue-gray for emphasis */
            margin-bottom: 2rem;
            line-height: 1.5;
            font-weight: 600;
            text-align: justify; /* Better text flow */
        }

        /* Options List - Enhanced with better spacing and hover effects */
        .options-list {
            list-style: none;
            margin-bottom: 2.5rem;
        }
        .option-item {
            margin-bottom: 1.2rem; /* More space between options */
        }
        .option-label {
            display: block;
            padding: 1.5rem; /* Larger clickable area */
            background: #f8f9fa; /* Light gray background */
            border: 2px solid #dee2e6;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease; /* Smooth transitions */
            font-size: 1.15em; /* Slightly larger option text */
            line-height: 1.5;
        }
        .option-label:hover {
            background: #e9ecef;
            border-color: #007BFF;
            transform: translateY(-2px); /* Subtle lift on hover */
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.15);
        }
        .option-label.selected {
            background: #007BFF;
            color: white;
            border-color: #0056b3;
            font-weight: 600;
        }
        .letter {
            display: inline-block;
            width: 2rem;
            height: 2rem;
            background: #007BFF;
            color: white;
            border-radius: 50%;
            text-align: center;
            line-height: 2rem;
            font-weight: bold;
            margin-right: 1rem;
            font-size: 1em;
        }
        .option-label.selected .letter {
            background: white;
            color: #007BFF;
        }

        /* Navigation Buttons - Enhanced with sizes, colors, and effects */
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            gap: 1rem; /* Space between buttons */
            margin-top: 2rem;
            padding: 0 3rem 3rem; /* Padding around buttons */
            background: #f8f9fa; /* Light background for footer */
        }
        .btn {
            padding: 1.2rem 2.5rem; /* Larger buttons */
            font-size: 1.2em; /* Larger text */
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-transform: uppercase; /* Uppercase for emphasis */
            letter-spacing: 0.5px;
        }
        .btn:disabled {
            background: #6c757d !important; /* Gray disabled state */
            cursor: not-allowed;
            opacity: 0.6;
            transform: none;
        }
        .btn-secondary { /* Previous Button */
            background: #6c757d; /* Gray */
            color: white;
        }
        .btn-secondary:hover:not(:disabled) {
            background: #545b62;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
        }
        .btn-primary { /* Next Button */
            background: #007BFF; /* Blue */
            color: white;
        }
        .btn-primary:hover:not(:disabled) {
            background: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }
        /* Submit Button - Special green styling */
        #submitBtn {
            background: #28a745 !important; /* Green override */
            border-color: #28a745 !important;
            width: 100%; /* Full width for emphasis */
            margin-top: 1rem;
        }
        #submitBtn:hover:not(:disabled) {
            background: #218838 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }

        /* Debug Text - Styled subtly */
        small {
            color: #6c757d;
            font-size: 0.9em;
            display: block;
            text-align: center;
            margin: 1rem 0;
            padding: 0.5rem;
            background: #e9ecef;
            border-radius: 4px;
        }

        /* Webcam Elements - Enhanced positioning and styling */
        #webcamPreview {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 200px;
            height: 150px;
            border-radius: 10px;
            border: 2px solid #007BFF;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            display: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        #toggleWebcam {
            position: fixed;
            bottom: 180px;
            right: 20px;
            padding: 0.8rem 1.2rem;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            z-index: 1001;
            font-size: 1em;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        #toggleWebcam:hover { 
            background: #0056b3; 
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .exam-container {
                margin: 1rem;
                border-radius: 12px;
            }
            .question-section, .exam-header {
                padding: 2rem 1.5rem;
            }
            .nav-buttons {
                flex-direction: column; /* Stack buttons on mobile */
                padding: 0 1.5rem 2rem;
            }
            .btn {
                width: 100%; /* Full width on mobile */
            }
            .question-text {
                font-size: 1.5em; /* Slightly smaller on mobile */
            }
        }

        /* Accessibility */
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; }
        }
    </style>
</head>
<body>
    <div class="proctor-status" id="proctorStatus">Proctoring Active - Stay Focused</div>
    
    <div class="exam-container">
        <div class="exam-header">
            <h1 class="exam-title">General Knowledge Quiz</h1>
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>
            <div id="timer">Time Left for this Question: 1:00</div>
        </div>
        
        <div class="question-section">
            <div class="question-number">Question <?php echo $current_question + 1; ?> of <?php echo count($questions); ?></div>
            <h2 class="question-text"><?php echo htmlspecialchars($questions[$current_question]['question']); ?></h2>
            
            <form id="examForm" method="POST" action="index.php?action=navigate">
                <ul class="options-list">
                    <?php 
                    $letters = ['A', 'B', 'C', 'D'];
                    $q_id = $questions[$current_question]['id'];
                    $selected_option = isset($_SESSION['answers'][$q_id]) ? $_SESSION['answers'][$q_id] : null;
                    for ($i = 1; $i <= 4; $i++): 
                        $letter = $letters[$i - 1];
                        $is_selected = ($selected_option == $i);
                    ?>
                        <li class="option-item">
                            <label class="option-label <?php echo $is_selected ? 'selected' : ''; ?>" data-option="<?php echo $i; ?>">
                                <span class="letter"><?php echo $letter; ?></span>
                                <span><?php echo htmlspecialchars($questions[$current_question]['option' . $i]); ?></span>
                            </label>
                        </li>
                    <?php endfor; ?>
                </ul>
                <input type="hidden" id="selectedAnswer" name="answer" value="<?php echo $selected_option ?: ''; ?>">
                <input type="hidden" name="question_id" value="<?php echo $q_id; ?>">
                <input type="hidden" id="directionInput" name="direction" value=""> <!-- JS sets this -->
                <input type="hidden" name="q" value="<?php echo $current_question; ?>"> <!-- Current q for reference -->
                
                <div class="nav-buttons">
                    <?php if ($current_question > 0): ?>
                        <button type="button" id="prevBtn" class="btn btn-secondary">Previous</button>
                    <?php endif; ?>
                    <?php if ($current_question < count($questions) - 1): ?>
                        <button type="button" id="nextBtn" class="btn btn-primary" disabled>Next</button> <!-- Disabled initially -->
                    <?php else: ?>
                        <!-- Submit Button - Always shows on last question, disabled initially -->
                        <button type="button" id="submitBtn" class="btn btn-primary" disabled>Submit Exam</button>
                        <!-- Debug: Show current question index -->
                        <small>(Debug: Current Q Index: <?php echo $current_question; ?>, Total: <?php echo count($questions); ?>)</small>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Webcam Elements -->
    <button id="toggleWebcam">Toggle Webcam Preview</button>
    <video id="webcamPreview" autoplay muted playsinline></video>
    <video id="webcam" width="320" height="240" style="display: none; position: fixed; top: 0; left: 0; z-index: -1;"></video>

    <!-- JS for Buttons, Options, Progress, Webcam + Answer Validation -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const totalQuestions = <?php echo count($questions); ?>;
            const currentQ = <?php echo $current_question; ?>;
            const progressFill = document.getElementById('progressFill');
            progressFill.style.width = ((currentQ + 1) / totalQuestions * 100) + '%';

            const form = document.getElementById('examForm');
            const selectedInput = document.getElementById('selectedAnswer');
            const directionInput = document.getElementById('directionInput');
            let currentSelected = <?php echo $selected_option ?: 'null'; ?>;

            // Function to toggle button state based on selection
            function toggleButtons() {
                const nextBtn = document.getElementById('nextBtn');
                const submitBtn = document.getElementById('submitBtn');
                const hasSelection = currentSelected !== null && currentSelected > 0;

                if (nextBtn) {
                    nextBtn.disabled = !hasSelection;
                }
                if (submitBtn) {
                    submitBtn.disabled = !hasSelection;
                }
            }

            // Initial check (e.g., if pre-selected from session)
            toggleButtons();

            // Option clicks
            document.querySelectorAll('.option-label').forEach((label) => {
                const optionIndex = parseInt(label.dataset.option);
                label.addEventListener('click', () => {
                    if (currentSelected === optionIndex) {
                        label.classList.remove('selected');
                        currentSelected = null;
                        selectedInput.value = '';
                    } else {
                        document.querySelectorAll('.option-label').forEach(l => l.classList.remove('selected'));
                        label.classList.add('selected');
                        currentSelected = optionIndex;
                        selectedInput.value = optionIndex;
                    }
                    console.log('Selected option:', currentSelected); // Debug: Check selection
                    toggleButtons(); // Enable/disable buttons
                });
            });

            // Previous Button (always enabled)
            const prevBtn = document.getElementById('prevBtn');
            if (prevBtn) {
                prevBtn.addEventListener('click', () => {
                    if (currentSelected) {
                        console.log('Saving answer before Previous:', currentSelected); // Debug
                    }
                    directionInput.value = 'prev';
                    form.submit();
                    console.log('Previous submitted - direction=prev'); // Debug
                });
            }

            // Next Button (with validation)
            const nextBtn = document.getElementById('nextBtn');
            if (nextBtn) {
                nextBtn.addEventListener('click', () => {
                    if (currentSelected === null || currentSelected <= 0) {
                        alert('Please select an answer before proceeding to the next question!');
                        return; // Prevent submit
                    }
                    if (currentSelected) {
                        console.log('Saving answer before Next:', currentSelected); // Debug
                    }
                    directionInput.value = 'next';
                    form.submit();
                    console.log('Next submitted - direction=next'); // Debug
                });
            }

            // Submit Button (with validation)
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.addEventListener('click', () => {
                    if (currentSelected === null || currentSelected <= 0) {
                        alert('Please select an answer for this question before submitting the exam!');
                        return; // Prevent submit
                    }
                    if (confirm('Are you sure? This will submit your exam and calculate your score!')) {
                        if (currentSelected) {
                            console.log('Saving final answer before Submit:', currentSelected); // Debug
                        } else {
                            console.log('No answer selected on final question - proceeding anyway'); // Debug
                        }
                        directionInput.value = 'submit'; // Flag to trigger submit redirect
                        form.submit();
                        console.log('Submit submitted - direction=submit'); // Debug
                    }
                });
            }

            // Webcam Toggle
            const webcamPreview = document.getElementById('webcamPreview');
            const toggleBtn = document.getElementById('toggleWebcam');
            let previewVisible = false;
            toggleBtn.addEventListener('click', () => {
                previewVisible = !previewVisible;
                webcamPreview.style.display = previewVisible ? 'block' : 'none';
                toggleBtn.textContent = previewVisible ? 'Hide Webcam Preview' : 'Toggle Webcam Preview';
                if (previewVisible && window.videoStream) {
                    webcamPreview.srcObject = window.videoStream;
                }
                console.log('Webcam preview toggled:', previewVisible); // Debug
            });

            console.log('Exam loaded: Q' + (currentQ + 1) + ' of ' + totalQuestions); // Debug: Page load
        });
    </script>

    <!-- Proctor JS -->
    <script src="proctor.js"></script>
</body>
</html>