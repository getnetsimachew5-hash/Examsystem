<?php
// login.php - Enhanced with modern CSS styling and registration link
// This file is required by index.php for the login action.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Online Exam System</title>
    <link rel="stylesheet" href="styles.css"> <!-- Assuming existing styles.css; override/add as needed -->
    <style>
        /* Global Reset and Base Styles - Enhanced for larger text and better spacing */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); /* Modern gradient background */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem; /* Generous outer padding for mobile */
            color: #333; /* Dark text for readability */
            font-size: 1.1em; /* Base font size increased for all text */
            line-height: 1.6; /* Better readability */
        }

        /* Login Container - Card-like with shadow, padding, and border radius */
        .login-container {
            background: white;
            padding: 3rem; /* Increased padding for breathing room */
            border-radius: 12px; /* Soft rounded corners */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); /* Subtle depth shadow */
            width: 100%;
            max-width: 400px; /* Responsive width */
            border: 1px solid #e0e0e0; /* Light border for definition */
            margin: 1rem auto; /* Centered with margin */
        }

        /* Header - Larger, bold title with margin */
        .login-header {
            text-align: center;
            margin-bottom: 2rem; /* Increased margin below */
        }
        .login-header h1 {
            font-size: 2.2em; /* Larger heading */
            color: #007BFF; /* Primary blue */
            margin-bottom: 0.5rem;
            font-weight: 600; /* Semi-bold for modern feel */
        }
        .login-header p {
            font-size: 1.1em; /* Matches body, but explicit */
            color: #6c757d; /* Subtle gray */
            margin: 0;
        }

        /* Form Elements - Enhanced inputs with padding, borders, and focus states */
        .login-form {
            display: flex;
            flex-direction: column;
        }
        .form-group {
            margin-bottom: 1.5rem; /* Increased spacing between fields */
        }
        .form-group label {
            display: block;
            font-size: 1.2em; /* Larger label text */
            font-weight: 500;
            color: #333;
            margin-bottom: 0.5rem; /* Small margin below label */
        }
        .form-group input[type="text"],
        .form-group input[type="password"] {
            width: 100%;
            padding: 1rem 1.2rem; /* Generous padding inside inputs */
            font-size: 1.1em; /* Larger input text */
            border: 2px solid #ddd; /* Soft border */
            border-radius: 8px; /* Rounded inputs */
            transition: border-color 0.3s ease, box-shadow 0.3s ease; /* Smooth transitions */
        }
        .form-group input:focus {
            outline: none;
            border-color: #007BFF; /* Blue focus border */
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1); /* Subtle glow */
        }

        /* Submit Button - Larger, with hover effects */
        .login-btn {
            background: #007BFF; /* Primary blue */
            color: white;
            padding: 1.2rem 2rem; /* Increased padding for larger button */
            font-size: 1.2em; /* Larger button text */
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s ease, transform 0.2s ease;
            margin-top: 1rem; /* Margin above button */
        }
        .login-btn:hover {
            background: #0056b3; /* Darker blue on hover */
            transform: translateY(-2px); /* Subtle lift effect */
        }
        .login-btn:active {
            transform: translateY(0);
        }

        /* Error Message - Styled alert with color and padding */
        .error-message {
            background: #f8d7da; /* Light red background */
            color: #721c24; /* Dark red text */
            padding: 1rem; /* Padding inside alert */
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            margin-bottom: 1.5rem; /* Space below error */
            font-size: 1.1em; /* Matches body size */
            text-align: center;
        }

        /* Footer Links - Subtle styling for additional actions */
        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #e0e0e0; /* Subtle divider */
        }
        .login-footer a {
            color: #007BFF;
            text-decoration: none;
            font-size: 1em;
            transition: color 0.3s ease;
        }
        .login-footer a:hover {
            color: #0056b3;
            text-decoration: underline;
        }

        /* Responsive Design - Adjustments for mobile */
        @media (max-width: 480px) {
            body {
                padding: 1rem;
                font-size: 1.05em; /* Slightly smaller base on tiny screens */
            }
            .login-container {
                padding: 2rem;
                margin: 0.5rem;
            }
            .login-header h1 {
                font-size: 1.8em;
            }
        }

        /* Accessibility Improvements */
        /* High contrast mode support */
        @media (prefers-contrast: high) {
            .login-container {
                border: 2px solid #000;
                box-shadow: 0 0 0 2px #000;
            }
            .form-group input {
                border: 2px solid #000;
            }
        }
        /* Reduced motion for users who prefer it */
        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Welcome Back</h1>
            <p>Please sign in to your account</p>
        </div>
        
        <form class="login-form" method="POST" action="index.php?action=login">
            <?php if (isset($login_error) && !empty($login_error)): ?>
                <div class="error-message"><?php echo htmlspecialchars($login_error); ?></div>
            <?php endif; ?>
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required placeholder="Enter your username" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter your password">
            </div>
            
            <button type="submit" class="login-btn">Sign In</button>
        </form>
        
        <div class="login-footer">
            <p>Don't have an account? <a href="index.php?action=register">Register here</a></p>
        </div>
    </div>
</body>
</html>