<?php
// view_results.php - Enhanced Past Results Page
// Displays list of previous exam results for the user.
// Assumes $results and $logs from index.php.
// Same styling theme as result.php for consistency.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Past Results - Online Exam System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Reuse most styles from result.php - Add/override for list view */
        /* (Include all body, .result-container, .result-header styles from above, but adapt) */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); /* Consistent teal-pink */
            min-height: 100vh;
            color: #2d3748;
            font-size: 1.2em;
            line-height: 1.6;
            padding: 2rem;
            text-align: center;
        }
        .result-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.4);
            overflow: hidden;
            text-align: left;
        }
        .result-header {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            padding: 3rem;
            text-align: center;
        }
        .result-header h1 {
            font-size: 2.8em;
            margin-bottom: 0.5rem;
            font-weight: 700;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .result-header .subtitle {
            font-size: 1.4em;
            opacity: 0.9;
        }

        /* Results List - Card-based for each result */
        .results-list {
            padding: 2.5rem;
        }
        .results-list h2 {
            font-size: 2.2em;
            color: #2d3748;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .result-card {
            background: white;
            margin-bottom: 1.5rem;
            padding: 2rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease;
        }
        .result-card:hover {
            transform: translateY(-2px);
        }
        .result-card h3 {
            font-size: 1.6em;
            color: #48bb78;
            margin-bottom: 1rem;
        }
        .result-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 1.2em;
        }
        .result-meta span {
            font-weight: 600;
        }
        .logs-section {
            margin-top: 1rem;
            padding: 1rem;
            background: #f7fafc;
            border-radius: 8px;
            border-left: 4px solid #4299e1;
        }
        .logs-section p {
            font-size: 1.1em;
            color: #4a5568;
        }

        /* Empty State */
        .no-results {
            text-align: center;
            padding: 3rem;
            font-size: 1.3em;
            color: #a0aec0;
        }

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
            margin: 0 0.5rem;
            transition: background 0.3s ease;
        }
        .result-footer a:hover {
            background: #38a169;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 1rem; font-size: 1.1em; }
            .result-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="result-container">
        <div class="result-header">
            <h1>Your Past Results 📊</h1>
            <p class="subtitle">Review your exam history</p>
        </div>
        
        <div class="results-list">
            <?php if (empty($results)): ?>
                <div class="no-results">
                    <h2>No results yet!</h2>
                    <p>Take an exam to see your performance here.</p>
                </div>
            <?php else: ?>
                <h2>Exam Attempts</h2>
                <?php foreach ($results as $result): ?>
                    <div class="result-card">
                        <h3><?php echo htmlspecialchars($result['username']); ?>'s Exam</h3>
                        <div class="result-meta">
                            <span>Score: <?php echo $result['score']; ?></span>
                            <span>Grade: <?php echo $result['grade']; ?></span>
                            <span>Date: <?php echo date('M j, Y', strtotime($result['date'])); ?></span>
                        </div>
                        <?php if (!empty($logs)): ?>
                            <div class="logs-section">
                                <strong>Exam Log:</strong>
                                <?php foreach ($logs as $log): ?>
                                    <p><?php echo htmlspecialchars($log['details']); ?> (<?php echo date('M j, Y g:i A', strtotime($log['timestamp'])); ?>)</p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="result-footer">
            <a href="index.php?action=exam">Take Another Exam</a> | 
            <a href="index.php?logout=1">Logout</a>
        </div>
    </div>
</body>
</html>