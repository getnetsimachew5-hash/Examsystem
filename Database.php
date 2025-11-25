<?php
/**
 * Database.php - Enhanced Database Connection and Initialization (Fixed Connection Closure)
 * This class handles MySQLi connection and initializes the database schema.
 * Connection is now persistent; no early close in destruct.
 * When accessed directly, outputs styled HTML for verbose initDB results.
 * Credentials for local XAMPP/MAMP; update as needed.
 */

class Database {
    private $conn;
    private $host = 'localhost';
    private $dbname = 'exam_system';
    private $username = 'root';
    private $password = 'root';  // Matches your setup; change to '' if default empty
    private $port = '8888';  // Matches your setup; change to 3306 if default XAMPP

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, '', $this->port);

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        $createDbQuery = "CREATE DATABASE IF NOT EXISTS `$this->dbname`";
        if ($this->conn->query($createDbQuery) === FALSE) {
            die("Error creating database: " . $this->conn->error);
        }

        if (!$this->conn->select_db($this->dbname)) {
            die("Error selecting database: " . $this->conn->error);
        }

        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection() {
        return $this->conn;
    }

    public function initDB($verbose = false) {
        // Compute hashes
        $pass1_hash = password_hash('pass123', PASSWORD_DEFAULT);
        $pass2_hash = password_hash('1501274', PASSWORD_DEFAULT);
        $pass3_hash = password_hash('pass456', PASSWORD_DEFAULT);
        $pass4_hash = password_hash('pass789', PASSWORD_DEFAULT);
        $admin_hash = password_hash('admin123', PASSWORD_DEFAULT);

        $queries = [
            "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role VARCHAR(20) NOT NULL DEFAULT 'student'
            )",
            "CREATE TABLE IF NOT EXISTS questions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                question TEXT NOT NULL,
                option1 VARCHAR(100) NOT NULL,
                option2 VARCHAR(100) NOT NULL,
                option3 VARCHAR(100) NOT NULL,
                option4 VARCHAR(100) NOT NULL,
                correct_option INT NOT NULL
            )",
            "CREATE TABLE IF NOT EXISTS results (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                score INT NOT NULL,
                grade VARCHAR(2) NOT NULL,
                date DATETIME NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )",
            "CREATE TABLE IF NOT EXISTS proctor_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                event_type VARCHAR(50) NOT NULL,
                details TEXT,
                timestamp DATETIME NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )",
            // Remove "DELETE FROM users" to preserve registrations
            "DELETE FROM questions",
            "DELETE FROM results",
            "DELETE FROM proctor_logs",
        ];

        // Run basic queries
        foreach ($queries as $query) {
            if ($this->conn->query($query) === FALSE) {
                die("Error executing query: " . $this->conn->error . " (Query: $query)");
            }
        }
        if ($verbose) $this->outputMessage("Tables created/cleaned successfully.", "success");

        // Robust: Add role column if missing (for prior runs without it)
        $col_check = $this->conn->query("SHOW COLUMNS FROM users LIKE 'role'");
        if ($col_check->num_rows == 0) {
            $this->conn->query("ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'student'");
            if ($verbose) $this->outputMessage("Added 'role' column to users table.", "info");
        }

        // Prepared INSERT for users (now with role) - 5 users
        $user_stmt = $this->conn->prepare("INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)");
        $user_stmt->bind_param("sss", $username_temp, $password_temp, $role_temp);

        // Students
        $username_temp = 'student1'; $password_temp = $pass1_hash; $role_temp = 'student'; $user_stmt->execute();
        if ($verbose) $this->outputMessage("User 'student1' inserted: " . $user_stmt->affected_rows . " rows affected.", "success");
        $username_temp = 'simachew'; $password_temp = $pass2_hash; $role_temp = 'student'; $user_stmt->execute();
        if ($verbose) $this->outputMessage("User 'simachew' inserted: " . $user_stmt->affected_rows . " rows affected.", "success");
        $username_temp = 'student2'; $password_temp = $pass3_hash; $role_temp = 'student'; $user_stmt->execute();
        if ($verbose) $this->outputMessage("User 'student2' inserted: " . $user_stmt->affected_rows . " rows affected.", "success");
        $username_temp = 'student3'; $password_temp = $pass4_hash; $role_temp = 'student'; $user_stmt->execute();
        if ($verbose) $this->outputMessage("User 'student3' inserted: " . $user_stmt->affected_rows . " rows affected.", "success");
        // Admin
        $username_temp = 'admin'; $password_temp = $admin_hash; $role_temp = 'admin'; $user_stmt->execute();
        if ($verbose) $this->outputMessage("Admin 'admin' inserted: " . $user_stmt->affected_rows . " rows affected.", "success");
        $user_stmt->close();

        // Questions (unchanged)
        $q_stmt = $this->conn->prepare("INSERT IGNORE INTO questions (question, option1, option2, option3, option4, correct_option) VALUES (?, ?, ?, ?, ?, ?)");
        $q_stmt->bind_param("sssssi", $question_temp, $opt1, $opt2, $opt3, $opt4, $correct);

        $q_data = [
            ['What is 2 + 2?', '3', '4', '5', '6', 2],
            ['Capital of France?', 'Paris', 'London', 'Berlin', 'Madrid', 1],
            ['Largest planet in Solar System?', 'Earth', 'Mars', 'Jupiter', 'Saturn', 3],
            ['Who wrote Romeo and Juliet?', 'Dickens', 'Shakespeare', 'Austen', 'Tolstoy', 2],
            ['Chemical symbol for Gold?', 'Ag', 'Au', 'Fe', 'Cu', 2],
            ['Year of World War II start?', '1914', '1939', '1945', '1941', 2],
            ['Fastest land animal?', 'Lion', 'Cheetah', 'Horse', 'Elephant', 2],
            ['HTML stands for?', 'Hyper Text Markup Language', 'High Tech Language', 'Home Tool Markup', 'None', 1],
            ['Square root of 16?', '2', '4', '8', '16', 2],
            ['Inventor of the light bulb?', 'Edison', 'Tesla', 'Einstein', 'Newton', 1]
        ];

        $inserted_count = 0;
        foreach ($q_data as $qd) {
            $question_temp = $qd[0];
            $opt1 = $qd[1];
            $opt2 = $qd[2];
            $opt3 = $qd[3];
            $opt4 = $qd[4];
            $correct = $qd[5];
            if ($q_stmt->execute()) {
                $inserted_count += $q_stmt->affected_rows;
            } else if ($verbose) {
                $this->outputMessage("Error inserting question '" . htmlspecialchars($question_temp) . "': " . $q_stmt->error, "error");
            }
        }
        $q_stmt->close();
        if ($verbose) $this->outputMessage("Questions inserted: $inserted_count", "success");

        // Counts
        $final_q_count = $this->conn->query("SELECT COUNT(*) FROM questions")->fetch_row()[0];
        if ($verbose) $this->outputMessage("Final questions in table: $final_q_count", "info");
        if ($final_q_count == 10) {
            if ($verbose) $this->outputMessage("Database initialized successfully with exactly 10 unique questions!", "success");
        } else if ($verbose) {
            $this->outputMessage("Warning: Expected 10 questions, but only $final_q_count inserted. Check errors above.", "warning");
        }

        $user_count = $this->conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
        if ($verbose) $this->outputMessage("Total users: $user_count", "info");
        if ($user_count == 5) {
            if ($verbose) $this->outputMessage("Successfully added 5 users (including admin)!", "success");
        }
    }

    /**
     * Output styled message for verbose mode (used in direct access)
     * @param string $message The message to display
     * @param string $type Type: success (green), error (red), warning (orange), info (blue)
     */
    private function outputMessage($message, $type = 'info') {
        // In non-verbose or non-direct mode, just echo with <br>
        if (!($this->isDirectAccess() && $verbose)) {  // FIXED: Use $verbose var (was $this->verbose - undefined)
            echo $message . "<br>";
            return;
        }

        // For styled output, collect messages and render at end (but for simplicity, echo styled divs)
        $color = ['success' => '#28a745', 'error' => '#dc3545', 'warning' => '#ffc107', 'info' => '#17a2b8'];
        $bgColor = ['success' => '#d4edda', 'error' => '#f8d7da', 'warning' => '#fff3cd', 'info' => '#d1ecf1'];
        $borderColor = ['success' => '#c3e6cb', 'error' => '#f5c6cb', 'warning' => '#ffeaa7', 'info' => '#bee5eb'];

        echo "<div class='message' style='background-color: {$bgColor[$type]}; color: {$color[$type]}; border-left: 4px solid {$borderColor[$type]}; padding: 1rem; margin: 0.5rem 0; border-radius: 0 5px 5px 0; font-size: 1.1em; text-align: left;'>{$message}</div>";
    }

    /**
     * Check if file is accessed directly
     * @return bool
     */
    private function isDirectAccess() {
        return basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME']);
    }

    /**
     * Manual close (call if needed; PHP auto-closes otherwise)
     */
    public function closeConnection() {
        if ($this->conn) {
            $this->conn->close();
            $this->conn = null;
        }
    }

    public function __destruct() {
        // FIXED: No auto-close; use closeConnection() manually if needed
    }
}

// Optional: Run init if accessed directly (with verbose output and styled page)
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    // Start output buffering to capture and style
    ob_start();
    $db = new Database();
    $db->initDB(true);  // Verbose for direct access
    $content = ob_get_clean();

    // Now output full styled HTML page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Database Setup - Online Exam System</title>
        <style>
            /* Delightful Styling: Modern, colorful, spacious design */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Purple-blue gradient for delight */
                color: #333; /* Dark text for readability */
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                font-size: 1.2em; /* Larger base text size */
                line-height: 1.6;
                text-align: center; /* Center align for overall page */
            }
            .container {
                background: rgba(255, 255, 255, 0.95); /* Semi-transparent white for overlay */
                padding: 3rem; /* Generous padding */
                border-radius: 20px; /* Rounded corners */
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); /* Soft shadow for depth */
                border: 2px solid rgba(255, 255, 255, 0.3); /* Subtle white border */
                max-width: 800px;
                width: 100%;
                text-align: left; /* Left align for content readability */
            }
            h1 {
                font-size: 2.5em; /* Extra large title */
                color: #4a5568; /* Dark slate */
                margin-bottom: 1rem;
                text-align: center;
                text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }
            .subtitle {
                font-size: 1.3em;
                color: #718096; /* Medium gray */
                margin-bottom: 2rem;
                text-align: center;
                font-style: italic;
            }
            .content {
                margin-bottom: 2rem;
                font-size: 1.1em; /* Slightly larger body text */
            }
            .message {
                background-color: #f7fafc; /* Light blue-gray default */
                color: #2d3748; /* Dark text */
                border-left: 4px solid #4299e1; /* Blue accent border */
                padding: 1.2rem; /* More padding */
                margin: 1rem 0;
                border-radius: 0 8px 8px 0;
                font-size: 1.15em; /* Larger message text */
                text-align: left;
                box-shadow: 0 2px 4px rgba(0* Subtle shadow */
                transition: transform 0.2s ease; /* Hover effect */
            }
            .message:hover {
                transform: translateY(-1px); /* Subtle lift on hover */
            }
            .footer {
                text-align: center;
                margin-top: 2rem;
                padding-top: 1rem;
                border-top: 1px solid #e2e8f0;
                color: #a0aec0;
                font-size: 1em;
            }
            /* Responsive */
            @media (max-width: 600px) {
                body { padding: 1rem; font-size: 1.1em; }
                .container { padding: 2rem; }
                h1 { font-size: 2em; }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Database Initialized Successfully! 🎉</h1>
            <p class="subtitle">Your Online Exam System backend is ready to go.</p>
            <div class="content">
                <?php echo $content; ?>
            </div>
            <div class="footer">
                <p>Default Credentials: Admin (admin / admin123) | Students (student1 / pass123, etc.)</p>
                <p><a href="../index.php" style="color: #4299e1; text-decoration: none;">← Back to Login</a></p>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>