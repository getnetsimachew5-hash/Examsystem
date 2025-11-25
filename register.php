<?php
// register.php - User Registration Form
// Styled similarly to login.php for consistency.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Online Exam System</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Reuse login.php styles, but with orange accent for registration */
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 50%, #fecfef 100%); /* Soft pink-orange gradient */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            color: #333;
            font-size: 1.1em;
        }
        .register-container {
            background: white;
            padding: 3rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            border: 1px solid #e0e0e0;
        }
        .register-header h1 {
            font-size: 2.2em;
            color: #ff6b6b; /* Orange-red accent */
            margin-bottom: 0.5rem;
            text-align: center;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            font-size: 1.2em;
            font-weight: 500;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .form-group input {
            width: 100%;
            padding: 1rem 1.2rem;
            font-size: 1.1em;
            border: 2px solid #ddd;
            border-radius: 8px;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
        }
        .register-btn {
            background: #ff6b6b;
            color: white;
            padding: 1.2rem 2rem;
            font-size: 1.2em;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        .register-btn:hover {
            background: #ff5252;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 1.1em;
            text-align: center;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 1.1em;
            text-align: center;
        }
        .register-footer {
            text-align: center;
            margin-top: 1.5rem;
        }
        .register-footer a {
            color: #ff6b6b;
            text-decoration: none;
        }
        .register-footer a:hover {
            text-decoration: underline;
        }
        @media (max-width: 480px) {
            .register-container { padding: 2rem; }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <h1>Create Account</h1>
            <p>Join the exam system</p>
        </div>
        
        <?php if (isset($register_error) && !empty($register_error)): ?>
            <div class="error-message"><?php echo htmlspecialchars($register_error); ?></div>
        <?php endif; ?>
        
        <?php if (isset($register_success)): ?>
            <div class="success-message"><?php echo $register_success; ?></div>
        <?php else: ?>
            <form method="POST" action="index.php?action=register">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required placeholder="Choose a unique username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="At least 6 characters">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required placeholder="Repeat password">
                </div>
                
                <button type="submit" class="register-btn">Register</button>
            </form>
        <?php endif; ?>
        
        <div class="register-footer">
            <p>Already have an account? <a href="index.php?action=login">Login here</a></p>
        </div>
    </div>
</body>
</html>