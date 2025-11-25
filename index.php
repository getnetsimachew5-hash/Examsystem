<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'Database.php';  // Ensure this path is correct; if not, use absolute: __DIR__ . '/Database.php'

class ExamController {
    private $database;
    private $db;

    public function __construct() {
        try {
            $this->database = new Database();
            $this->db = $this->database->getConnection();
            if (!$this->db) {
                throw new Exception("Failed to connect to database");
            }
        } catch (Exception $e) {
            error_log("Constructor DB Error: " . $e->getMessage());
            die("Database connection failed. Check Database.php credentials.");
        }
    }

    public function handleRequest() {
        $action = isset($_GET['action']) ? trim($_GET['action']) : 'login';
        // Handle logout
        if (isset($_GET['logout'])) {
            session_unset();  // Clear all session vars explicitly
            session_destroy();
            header("Location: index.php");
            exit;
        }

        switch ($action) {
            case 'login':
                $this->login();
                break;
            case 'register':
                $this->register();
                break;
            case 'exam':
                $this->exam();
                break;
            case 'admin_dashboard':
                $this->adminDashboard();
                break;
            case 'navigate':
                $this->navigate();
                break;
            case 'submit':
                $this->submit();
                break;
            case 'log_proctor':
                $this->logProctor();
                break;
            case 'view_results':
                $this->viewResults();
                break;
            default:
                try {
                    $database = new Database();
                    $database->initDB(false);  // Silent init
                } catch (Exception $e) {
                    error_log("Default initDB Error: " . $e->getMessage());
                }
                require 'login.php';
                exit;
        }
    }

    private function login() {
        $login_error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            if (empty($username) || empty($password)) {
                $login_error = "Username and password required!";
            } else {
                try {
                    $stmt = $this->db->prepare("SELECT id, password, role FROM users WHERE username = ?");
                    if (!$stmt) throw new Exception("Prepare failed: " . $this->db->error);
                    $stmt->bind_param("s", $username);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $user = $result->fetch_assoc();
                    $stmt->close();

                    if ($user && password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $username;
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['answers'] = [];
                        unset($_SESSION['questions']);
                        // Clear previous logs
                        $clear_logs = $this->db->prepare("DELETE FROM proctor_logs WHERE user_id = ?");
                        $clear_logs->bind_param("i", $_SESSION['user_id']);
                        $clear_logs->execute();
                        $clear_logs->close();
                        header("Location: index.php?action=exam");
                        exit;
                    } else {
                        $login_error = "Invalid credentials!";
                    }
                } catch (Exception $e) {
                    error_log("Login DB Error: " . $e->getMessage());
                    $login_error = "Database connection issue. Please try again.";
                }
            }
        }
        // Pass error to login.php
        if (isset($login_error)) extract(['login_error' => $login_error]);
        require 'login.php';
    }

    private function register() {
        $register_error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            if (empty($username) || empty($password) || empty($confirm_password)) {
                $register_error = "All fields are required!";
            } elseif ($password !== $confirm_password) {
                $register_error = "Passwords do not match!";
            } elseif (strlen($password) < 6) {
                $register_error = "Password must be at least 6 characters!";
            } else {
                try {
                    // Check if username exists
                    $check_stmt = $this->db->prepare("SELECT id FROM users WHERE username = ?");
                    if (!$check_stmt) throw new Exception("Prepare failed: " . $this->db->error);
                    $check_stmt->bind_param("s", $username);
                    $check_stmt->execute();
                    $result = $check_stmt->get_result();
                    if ($result->num_rows > 0) {
                        $register_error = "Username already exists!";
                    } else {
                        // Insert new user
                        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                        $insert_stmt = $this->db->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'student')");
                        if (!$insert_stmt) throw new Exception("Prepare failed: " . $this->db->error);
                        $insert_stmt->bind_param("ss", $username, $hashed_password);
                        if ($insert_stmt->execute()) {
                            $register_success = "Registration successful! Please <a href='index.php?action=login'>login</a>.";
                        } else {
                            throw new Exception("Insert failed: " . $insert_stmt->error);
                        }
                        $insert_stmt->close();
                    }
                    $check_stmt->close();
                } catch (Exception $e) {
                    error_log("Register DB Error: " . $e->getMessage());
                    $register_error = "Database error. Please try again.";
                }
            }
        }
        // Pass to register.php
        if (isset($register_error)) extract(['register_error' => $register_error]);
        if (isset($register_success)) extract(['register_success' => $register_success]);
        require 'register.php';
        exit;
    }

    private function exam() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        if ($_SESSION['role'] === 'admin') {
            header("Location: index.php?action=admin_dashboard");
            exit;
        }

        // Check if already taken
        try {
            $check_stmt = $this->db->prepare("SELECT COUNT(*) as count FROM results WHERE user_id = ?");
            if (!$check_stmt) throw new Exception("Prepare failed: " . $this->db->error);
            $check_stmt->bind_param("i", $_SESSION['user_id']);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();
            $has_taken = $check_result->fetch_assoc()['count'] > 0;
            $check_stmt->close();
        } catch (Exception $e) {
            error_log("Exam check DB Error: " . $e->getMessage());
            $has_taken = true;  // Fail safe: redirect to results
        }

        if ($has_taken) {
            header("Location: index.php?action=view_results");
            exit;
        }

        // Load 10 unique random questions
        $query = "SELECT * FROM questions ORDER BY RAND() LIMIT 10";  // Removed DISTINCT; handle uniqueness in PHP
        $result = $this->db->query($query);
        if (!$result) die("Query failed: " . $this->db->error . " (SQL: $query)");
        $questions = [];
        while ($row = $result->fetch_assoc()) $questions[] = $row;
        // Dedupe by question text
        $unique_questions = [];
        foreach ($questions as $q) {
            $q_key = md5($q['question']);
            if (!isset($unique_questions[$q_key])) $unique_questions[$q_key] = $q;
        }
        $questions = array_values($unique_questions);
        if (count($questions) < 10) {  // Pad if needed, but ideally fix DB
            error_log("Warning: Only " . count($questions) . " unique questions loaded");
        }
        $_SESSION['questions'] = $questions;

        if (empty($questions)) die("No questions available. Run Database.php init!");
        $current_question = isset($_GET['q']) ? (int)$_GET['q'] : 0;
        if ($current_question < 0 || $current_question >= count($questions)) $current_question = 0;
        extract(['questions' => $questions, 'current_question' => $current_question]);
        require 'exam.php';
    }

    private function adminDashboard() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header("Location: index.php?action=login");
            exit;
        }
        $all_results = []; $all_logs = [];
        try {
            $stmt_all_results = $this->db->prepare("
                SELECT u.username, u.role, r.score, r.grade, r.date
                FROM users u
                LEFT JOIN results r ON u.id = r.user_id
                ORDER BY r.date DESC
            ");
            if (!$stmt_all_results) throw new Exception("Prepare failed: " . $this->db->error);
            $stmt_all_results->execute();
            $result_all = $stmt_all_results->get_result();
            while ($row = $result_all->fetch_assoc()) $all_results[] = $row;
            $stmt_all_results->close();

            $stmt_all_logs = $this->db->prepare("
                SELECT u.username, pl.event_type, pl.details, pl.timestamp
                FROM proctor_logs pl
                JOIN users u ON pl.user_id = u.id
                ORDER BY pl.timestamp DESC
            ");
            if (!$stmt_all_logs) throw new Exception("Prepare failed: " . $this->db->error);
            $stmt_all_logs->execute();
            $result_logs = $stmt_all_logs->get_result();
            while ($row = $result_logs->fetch_assoc()) $all_logs[] = $row;
            $stmt_all_logs->close();
        } catch (Exception $e) {
            error_log("AdminDashboard DB Error: " . $e->getMessage());
        }
        extract(['all_results' => $all_results, 'all_logs' => $all_logs]);
        require 'admin_dashboard.php';
    }

    private function navigate() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?action=login");
            exit;
        }
        $question_id = (int)($_POST['question_id'] ?? 0);
        $answer = isset($_POST['answer']) ? (int)$_POST['answer'] : null;
        if ($answer !== null && $answer > 0 && $answer <= 4) {  // Validate option range
            $_SESSION['answers'][$question_id] = $answer;
        }
        $next_q = isset($_POST['q']) ? (int)$_POST['q'] : 0;  // ← FIXED: Use $_POST['q'] (current index from form)
        $direction = $_POST['direction'] ?? '';  // From form
        $total_questions = count($_SESSION['questions'] ?? []);
        if ($direction === 'prev' && $next_q > 0) {
            $next_q = max(0, $next_q - 1);  // Go back, but not below 0
        } elseif ($direction === 'next' && $next_q < $total_questions - 1) {
            $next_q = min($total_questions - 1, $next_q + 1);  // Go forward, but not beyond
        }
        // Bounds check
        if ($next_q < 0 || $next_q >= $total_questions) $next_q = 0;
        // Handle final submit flag
        if ($direction === 'submit') {
            header("Location: index.php?action=submit");
            exit;
        }
        header("Location: index.php?action=exam&q=$next_q");
        exit;
    }

    private function submit() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            header("Location: index.php?action=login");
            exit;
        }
        $questions = $_SESSION['questions'] ?? [];
        $answers = $_SESSION['answers'] ?? [];
        $score = 0;
        $answer_details = [];

        if (empty($questions)) {
            $answer_details = [['question' => 'No questions loaded', 'user_answer' => 'N/A', 'correct_answer' => 'N/A', 'is_correct' => false]];
            $total = 0; $percentage = 0; $grade = 'F';
        } else {
            foreach ($questions as $q) {
                $user_answer = $answers[$q['id']] ?? 0;
                $is_correct = ($user_answer == $q['correct_option']);
                if ($is_correct) $score++;
                $answer_details[] = [
                    'question' => $q['question'],
                    'user_answer' => $user_answer ? ($q['option' . $user_answer] ?? 'Invalid option') : 'Not answered',
                    'correct_answer' => $q['option' . $q['correct_option']],
                    'is_correct' => $is_correct
                ];
            }
            $total = count($questions);
            $percentage = ($total > 0) ? round(($score / $total) * 100, 2) : 0;
            $grade = $this->assignGrade($percentage);
        }

        try {
            $stmt = $this->db->prepare("INSERT INTO results (user_id, score, grade, date) VALUES (?, ?, ?, NOW())");
            if (!$stmt) throw new Exception("Prepare failed: " . $this->db->error);
            $stmt->bind_param("iis", $_SESSION['user_id'], $score, $grade);
            $stmt->execute();
            $stmt->close();
        } catch (Exception $e) {
            error_log("Submit DB Error: " . $e->getMessage());
            die("Error saving results: " . $e->getMessage());
        }

        // Log exam end
        try {
            $log_stmt = $this->db->prepare("INSERT INTO proctor_logs (user_id, event_type, details, timestamp) VALUES (?, 'exam_end', ?, NOW())");
            $log_details = "Score: $score/$total ({$percentage}%), Grade: $grade. Exam completed successfully.";
            $log_stmt->bind_param("is", $_SESSION['user_id'], $log_details);
            $log_stmt->execute();
            $log_stmt->close();
        } catch (Exception $e) {
            error_log("Exam end log Error: " . $e->getMessage());
        }

        unset($_SESSION['answers'], $_SESSION['questions']);  // Clean up session
        $result_data = [
            'score' => $score,
            'total' => $total,
            'percentage' => $percentage,
            'grade' => $grade,
            'answers' => $answer_details
        ];
        extract(['result_data' => $result_data]);
        require 'result.php';
    }

    private function assignGrade($percentage) {
        if ($percentage >= 80) return 'A';
        elseif ($percentage >= 70) return 'B';
        elseif ($percentage >= 60) return 'C';
        elseif ($percentage >= 50) return 'D';
        else return 'F';
    }

    private function logProctor() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }
        header('Content-Type: application/json');
        $event_type = trim($_POST['event_type'] ?? '');
        $details = trim($_POST['details'] ?? '');
        $response = ['status' => 'logged'];

        // Log to DB for all events
        try {
            $stmt = $this->db->prepare("INSERT INTO proctor_logs (user_id, event_type, details, timestamp) VALUES (?, ?, ?, NOW())");
            if (!$stmt) throw new Exception("Prepare failed: " . $this->db->error);
            $stmt->bind_param("iss", $_SESSION['user_id'], $event_type, $details);
            $stmt->execute();
            $stmt->close();
        } catch (Exception $e) {
            error_log("Proctor log DB Error: " . $e->getMessage());
            $response['status'] = 'error';
            $response['message'] = 'Log failed';
        }

        // Handle snapshot if present
        if ($event_type === 'snapshot' && isset($_POST['image'])) {
            $image_data = $_POST['image'] ?? '';
            if (preg_match('/^data:image\/png;base64,/', $image_data)) {  // Validate base64 prefix
                $image_data = str_replace('data:image/png;base64,', '', $image_data);
                $image_data = str_replace(' ', '+', $image_data);
                if (strlen($image_data) > 1000000) {  // Limit size ~1MB
                    $response['message'] = 'Image too large';
                } else {
                    $file_name = 'proctor_images/' . $_SESSION['user_id'] . '_' . date('Y-m-d_H-i-s') . '.png';
                    if (!is_dir('proctor_images')) mkdir('proctor_images', 0755, true);
                    if (file_put_contents($file_name, base64_decode($image_data))) {
                        $response['status'] = 'snapshot_saved';
                        $response['filename'] = $file_name;  // For admin view if needed
                        $details .= " Snapshot saved: $file_name";  // Append to details if re-logging
                    } else {
                        $response['status'] = 'error';
                        $response['message'] = 'Save failed';
                    }
                }
            } else {
                $response['status'] = 'error';
                $response['message'] = 'Invalid image data';
            }
        }

        echo json_encode($response);  // Single response now
        exit;
    }

    private function viewResults() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
        if ($_SESSION['role'] === 'admin') {
            header("Location: index.php?action=admin_dashboard");
            exit;
        }
        $results = []; $logs = []; $data = [];
        try {
            $stmt_results = $this->db->prepare("
                SELECT u.username, r.score, r.grade, r.date
                FROM users u
                JOIN results r ON u.id = r.user_id
                WHERE u.id = ?
                ORDER BY r.date DESC
            ");
            if (!$stmt_results) throw new Exception("Prepare failed: " . $this->db->error);
            $stmt_results->bind_param("i", $_SESSION['user_id']);
            $stmt_results->execute();
            $result_results = $stmt_results->get_result();
            while ($row = $result_results->fetch_assoc()) $results[] = $row;
            $stmt_results->close();

            $stmt_logs = $this->db->prepare("
                SELECT event_type, details, timestamp
                FROM proctor_logs
                WHERE user_id = ? AND event_type = 'exam_end'
                ORDER BY timestamp DESC
                LIMIT 1
            ");
            if (!$stmt_logs) throw new Exception("Prepare failed: " . $this->db->error);
            $stmt_logs->bind_param("i", $_SESSION['user_id']);
            $stmt_logs->execute();
            $result_logs = $stmt_logs->get_result();
            while ($row = $result_logs->fetch_assoc()) $logs[] = $row;
            $stmt_logs->close();

            $data = array_merge($results, $logs);
        } catch (Exception $e) {
            error_log("ViewResults DB Error: " . $e->getMessage());
        }
        extract(['results' => $results, 'logs' => $logs, 'data' => $data]);
        require 'view_results.php';
    }
}

$controller = new ExamController();
$controller->handleRequest();
?>