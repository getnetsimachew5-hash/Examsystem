<?php
// result.php - Enhanced Result Page with Modern CSS
// Displays exam score, grade, and detailed answer review after submission.
// Assumes $result_data from index.php: ['score', 'total', 'percentage', 'grade', 'answers']
// Different from login: Soft teal-pink gradient background for celebratory feel.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exam Results - Online Exam System</title>
    <link rel="stylesheet" href="styles.css"> <!-- Shared styles if any -->
    <style>
        /* Global Styles - Larger text, delightful colors */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); /* Teal-pink gradient - different from login's purple-blue */
            min-height: 100vh;
            color: #2d3748; /* Dark slate for readability */
            font-size: 1.2em; /* Larger base text */
            line-height: 1.6;
            padding: 2rem;
            text-align: center; /* Center align for welcoming feel */
        }

        /* Main Container - Card with shadow and border */
        .result-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px; /* Rounded corners */
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); /* Soft shadow */
            border: 2px solid rgba(255, 255, 255, 0.4); /* Subtle border */
            overflow: hidden;
            text-align: left; /* Left align content for details */
        }

        /* Header - Large, colorful title */
        .result-header {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); /* Green gradient for success */
            color: white;
            padding: 3rem;
            text-align: center;
        }
        .result-header h1 {
            font-size: 2.8em; /* Extra large title */
            margin-bottom: 0.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .result-header .subtitle {
            font-size: 1.4em;
            opacity: 0.9;
        }

        /* Score Summary - Highlighted section */
        .score-summary {
            padding: 2.5rem;
            background: #f7fafc; /* Light blue-gray */
            text-align: center;
            border-bottom: 3px solid #e2e8f0; /* Subtle divider */
        }
        .score-circle {
            display: inline-block;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            line-height: 150px;
            font-size: 2.2em; /* Large score number */
            font-weight: bold;
            margin-bottom: 1rem;
            box-shadow: 0 8px 20px rgba(72, 187, 120, 0.3);
        }
        .score-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .score-item {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            font-size: 1.3em;
            font-weight: 600;
        }
        .grade {
            color: #48bb78; /* Green for positive */
        }

        /* Answer Review Table - Striped, bordered, larger text */
        .review-section {
            padding: 2.5rem;
        }
        .review-section h2 {
            font-size: 2.2em; /* Large heading */
            color: #2d3748;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            font-size: 1.15em; /* Larger table text */
            text-align: left;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        th, td {
            padding: 1.2rem; /* Generous padding */
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        th {
            background: #f7fafc;
            font-weight: 600;
            color: #4a5568;
            border-top: 1px solid #e2e8f0;
        }
        tr:nth-child(even) {
            background: #f7fafc; /* Striped rows */
        }
        .correct {
            color: #48bb78;
            font-weight: bold;
        }
        .incorrect {
            color: #e53e3e;
            font-weight: bold;
        }
        .not-answered {
            color: #a0aec0;
            font-style: italic;
        }

        /* Footer - Navigation link */
        .result-footer {
            padding: 2rem;
            background: #f7fafc;
            text-align: center;
            border-top: 1px solid #e2e8f0;
        }
        .result-footer a {
            display: inline-block;
            padding: 1rem 2rem;
            background: #48bb78;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-size: 1.2em;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        .result-footer a:hover {
            background: #38a169;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 1rem; font-size: 1.1em; }
            .result-container { margin: 0.5rem; }
            .score-circle { width: 120px; height: 120px; line-height: 120px; font-size: 1.8em; }
            table { font-size: 1em; }
            th, td { padding: 0.8rem; }
        }
    </style>
</head>
<body>
    <div class="result-container">
        <div class="result-header">
            <h1>Exam Completed! 🎓</h1>
            <p class="subtitle">Here's your performance summary</p>
        </div>
        
        <div class="score-summary">
            <div class="score-circle"><?php echo $result_data['score']; ?> / <?php echo $result_data['total']; ?></div>
            <div class="score-details">
                <div class="score-item">
                    Percentage: <strong><?php echo $result_data['percentage']; ?>%</strong>
                </div>
                <div class="score-item">
                    Grade: <strong class="grade"><?php echo $result_data['grade']; ?></strong>
                </div>
            </div>
        </div>
        
        <div class="review-section">
            <h2>Detailed Answer Review</h2>
            <table>
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Your Answer</th>
                        <th>Correct Answer</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($result_data['answers'] as $detail): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($detail['question']); ?></td>
                            <td><?php echo htmlspecialchars($detail['user_answer']); ?></td>
                            <td><?php echo htmlspecialchars($detail['correct_answer']); ?></td>
                            <td class="<?php echo $detail['is_correct'] ? 'correct' : ($detail['user_answer'] === 'Not answered' ? 'not-answered' : 'incorrect'); ?>">
                                <?php echo $detail['is_correct'] ? '✅ Correct' : ($detail['user_answer'] === 'Not answered' ? '❌ Not Answered' : '❌ Incorrect'); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="result-footer">
            <a href="index.php?action=view_results">View Past Results</a> | 
            <a href="index.php?logout=1">Logout</a>
        </div>
    </div>
</body>
</html>