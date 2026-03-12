<?php
session_start();
require_once 'db.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: /dashboard.php');
    exit;
}

$errors = [];
$oldData = ['username' => '', 'email' => ''];

// Process registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $oldData = ['username' => $username, 'email' => $email];

    // Validation
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // If no validation errors, check if email already exists
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $errors[] = "This email is already registered. Please log in.";
            }
        } catch (PDOException $e) {
            error_log("Registration check error: " . $e->getMessage());
            $errors[] = "An error occurred. Please try again later.";
        }
    }

    // If still no errors, insert the new user
    if (empty($errors)) {
        try {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword]);

            // Set success message and redirect to login
            $_SESSION['signup_success'] = "Account created successfully! You can now log in.";
            header('Location: login.php');
            exit;
        } catch (PDOException $e) {
            error_log("User insertion error: " . $e->getMessage());
            $errors[] = "Registration failed. Please try again later.";
        }
    }

    // If errors, we'll display them below (no redirect, just show form again)
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Climate Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            min-height: 100vh;
            display: flex;
        }
        /* Left side - image and branding */
        .signup-left {
            flex: 1;
            background: linear-gradient(rgba(27, 94, 32, 0.8), rgba(21, 101, 192, 0.8)), 
                        url('https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 40px;
            text-align: center;
        }
        .signup-left h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
        }
        .signup-left p {
            font-size: 1.2rem;
            max-width: 400px;
            line-height: 1.6;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
        }
        .signup-left .quote {
            margin-top: 30px;
            font-style: italic;
            font-size: 1.1rem;
            background: rgba(255,255,255,0.2);
            padding: 15px 25px;
            border-radius: 50px;
            backdrop-filter: blur(5px);
        }
        /* Right side - signup form */
        .signup-right {
            flex: 1;
            background: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        .signup-form {
            background: white;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,40,0,0.2);
            width: 100%;
            max-width: 450px;
            border-top: 5px solid #2e7d32;
        }
        .signup-form h2 {
            font-size: 2.2rem;
            color: #1b5e20;
            margin-bottom: 10px;
            text-align: center;
        }
        .signup-form .subtitle {
            text-align: center;
            color: #1565c0;
            margin-bottom: 30px;
            font-weight: 500;
        }
        .error-box {
            background: #ffebee;
            color: #d32f2f;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #d32f2f;
        }
        .error-box ul {
            margin-left: 20px;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #2e7d32;
            font-weight: 600;
            font-size: 0.95rem;
        }
        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        .input-group input:focus {
            border-color: #2e7d32;
            outline: none;
        }
        .signup-btn {
            width: 100%;
            background: #2e7d32;
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 10px;
        }
        .signup-btn:hover {
            background: #1b5e20;
        }
        .login-prompt {
            text-align: center;
            margin-top: 25px;
            color: #555;
        }
        .login-prompt a {
            color: #1b5e20;
            font-weight: 600;
            text-decoration: none;
        }
        .login-prompt a:hover {
            text-decoration: underline;
        }
        /* Responsive */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .signup-left { padding: 60px 20px; }
            .signup-left h1 { font-size: 2.5rem; }
        }
    </style>
</head>
<body>
    <div class="signup-left">
        <h1>ClimatePortal</h1>
        <p>Join our community and take action for a sustainable future.</p>
        <div class="quote">
            "The Earth is what we all have in common." — Wendell Berry
        </div>
    </div>
    <div class="signup-right">
        <div class="signup-form">
            <h2>Create Account</h2>
            <div class="subtitle">Sign up to get started</div>

            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="input-group">
                    <label for="username">Username</label>
                    <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($oldData['username']); ?>" placeholder="Choose a username" required>
                </div>
                <div class="input-group">
                    <label for="email">Email Address</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($oldData['email']); ?>" placeholder="you@example.com" required>
                </div>
                <div class="input-group">
                    <label for="password">Password (min. 6 characters)</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" required>
                </div>
                <div class="input-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password" placeholder="••••••••" required>
                </div>
                <button type="submit" class="signup-btn">Sign Up</button>
                <p class="login-prompt">
                    Already have an account? <a href="login.php">Log in</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>