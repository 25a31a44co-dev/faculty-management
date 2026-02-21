<?php
require_once 'config.php';

$error = '';
$success = '';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Check for registration success message
if (isset($_GET['registered'])) {
    $success = "Registration successful! Please login with your credentials.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = mysqli_real_escape_string($conn, $_POST['login']);
    $password = $_POST['password'];
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);

    if (empty($login) || empty($password)) {
        $error = "Please enter both username/email and password";
    } else {
        // Query to check user
        $query = "SELECT * FROM users WHERE (email = '$login' OR user_id = '$login') AND user_type = '$user_type'";
        $result = mysqli_query($conn, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_code'] = $user['user_id'];

                // Redirect based on user type
                switch ($user['user_type']) {
                    case 'admin':
                        header("Location: admin_dashboard.php");
                        break;
                    case 'faculty':
                        header("Location: faculty_dashboard.php");
                        break;
                    case 'student':
                        header("Location: student_dashboard.php");
                        break;
                }
                exit();
            } else {
                $error = "Invalid password";
            }
        } else {
            $error = "User not found with these credentials";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Faculty Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --white: #ffffff;
            --black: #000000;
            --yellow: #ffd700;
            --light-yellow: #fff8e0;
            --dark-yellow: #ccac00;
            --gray: #333333;
            --error-red: #ff4444;
            --success-green: #00C851;
        }

        body {
            background: linear-gradient(135deg, var(--light-yellow) 0%, var(--white) 100%);
            min-height: 100vh;
        }

        header {
            background-color: var(--black);
            color: var(--white);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid var(--yellow);
        }

        .logo h1 {
            font-size: 1.8rem;
        }

        .logo span {
            color: var(--yellow);
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        nav ul li a {
            color: var(--white);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
            border-radius: 4px;
        }

        nav ul li a:hover {
            background-color: var(--yellow);
            color: var(--black);
        }

        .register-btn {
            background-color: var(--yellow);
            color: var(--black) !important;
            font-weight: 600;
            padding: 0.5rem 1.5rem !important;
            border-radius: 25px;
        }

        .register-btn:hover {
            background-color: var(--dark-yellow);
            transform: scale(1.05);
        }

        .login-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            min-height: calc(100vh - 150px);
        }

        .login-box {
            background-color: var(--white);
            border: 3px solid var(--black);
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header h2 {
            font-size: 2rem;
            color: var(--black);
            margin-bottom: 0.5rem;
        }

        .login-icon {
            width: 80px;
            height: 80px;
            background-color: var(--yellow);
            border: 3px solid var(--black);
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
        }

        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-error {
            background-color: #ffe0e0;
            border: 2px solid var(--error-red);
            color: var(--error-red);
        }

        .alert-success {
            background-color: #d4edda;
            border: 2px solid var(--success-green);
            color: #155724;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--black);
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            font-size: 1.2rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid var(--black);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--yellow);
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2);
        }

        .login-btn {
            width: 100%;
            padding: 1rem;
            background-color: var(--yellow);
            color: var(--black);
            border: 2px solid var(--black);
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .login-btn:hover {
            background-color: var(--dark-yellow);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
        }

        .register-link a {
            color: var(--black);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 2px solid var(--yellow);
        }

        .register-link a:hover {
            color: var(--dark-yellow);
        }

        .demo-credentials {
            margin-top: 2rem;
            padding: 1rem;
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
        }

        .demo-credentials h4 {
            margin-bottom: 0.5rem;
            color: var(--black);
        }

        .demo-credentials p {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        footer {
            background-color: var(--black);
            color: var(--white);
            text-align: center;
            padding: 1.5rem;
            border-top: 4px solid var(--yellow);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">
            <h1>FMS <span>College</span></h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="faculty.html">Faculty</a></li>
                <li><a href="leaves.html">Leaves</a></li>
                <li><a href="feedback.html">Feedback</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="register.php" class="register-btn">Register</a></li>
            </ul>
        </nav>
    </header>

    <main class="login-container">
        <div class="login-box">
            <div class="login-header">
                <div class="login-icon">🔐</div>
                <h2>Welcome Back</h2>
                <p>Sign in to access your account</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <span>⚠️</span>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <span>✅</span>
                    <span><?php echo $success; ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>User Type</label>
                    <select name="user_type" required>
                        <option value="">Select User Type</option>
                        <option value="faculty">Faculty</option>
                        <option value="admin">Admin</option>
                        <option value="student">Student</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>User ID or Email</label>
                    <div class="input-group">
                        <span class="input-icon">👤</span>
                        <input type="text" name="login" placeholder="Enter your User ID or Email" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-group">
                        <span class="input-icon">🔑</span>
                        <input type="password" name="password" placeholder="Enter your password" required>
                    </div>
                </div>

                <button type="submit" class="login-btn">Sign In</button>

                <div class="register-link">
                    Don't have an account? <a href="register.php">Register here</a>
                </div>

                <div class="demo-credentials">
                    <h4>Demo Credentials:</h4>
                    <p><strong>Admin:</strong> ADMIN001 / admin123</p>
                    <p><strong>Faculty:</strong> FAC001 / faculty123</p>
                    <p><strong>Student:</strong> STU001 / student123</p>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Faculty Management System - College Name. All rights reserved.</p>
    </footer>
</body>
</html>