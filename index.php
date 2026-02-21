<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Management System - Home</title>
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
        }

        body {
            background-color: var(--white);
            color: var(--black);
        }

        /* Header Styles */
        header {
            background-color: var(--black);
            color: var(--white);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 4px solid var(--yellow);
            position: sticky;
            top: 0;
            z-index: 1000;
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
            align-items: center;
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

        nav ul li a.active {
            background-color: var(--yellow);
            color: var(--black);
        }

        /* Auth Buttons */
        .auth-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .login-btn, .register-btn, .logout-btn {
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .login-btn {
            background-color: var(--yellow);
            color: var(--black) !important;
        }

        .register-btn {
            background-color: transparent;
            color: var(--white) !important;
            border: 2px solid var(--yellow);
        }

        .logout-btn {
            background-color: #ff4444;
            color: white !important;
        }

        .login-btn:hover {
            background-color: var(--dark-yellow);
            transform: scale(1.05);
        }

        .register-btn:hover {
            background-color: var(--yellow);
            color: var(--black) !important;
            transform: scale(1.05);
        }

        .logout-btn:hover {
            background-color: #cc0000;
            transform: scale(1.05);
        }

        .user-info {
            color: var(--yellow);
            margin-right: 1rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .user-badge {
            background-color: var(--yellow);
            color: var(--black);
            padding: 0.2rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        /* Welcome Banner */
        .welcome-banner {
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 1.5rem 2rem;
            margin: 2rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-banner p {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .welcome-banner span {
            color: var(--black);
            background-color: var(--yellow);
            padding: 0.3rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
        }

        .dashboard-link {
            background-color: var(--black);
            color: var(--white) !important;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .dashboard-link:hover {
            background-color: var(--yellow);
            color: var(--black) !important;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--black) 0%, #222 100%);
            color: var(--white);
            padding: 4rem 2rem;
            text-align: center;
            margin-bottom: 3rem;
        }

        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero h2 span {
            color: var(--yellow);
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            color: #ccc;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title {
            color: var(--black);
            border-left: 5px solid var(--yellow);
            padding-left: 1rem;
            margin: 2rem 0;
            font-size: 2rem;
        }

        /* Stats Section */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin: 3rem 0;
        }

        .stat-item {
            background-color: var(--light-yellow);
            padding: 2rem;
            text-align: center;
            border: 2px solid var(--black);
            border-radius: 8px;
            transition: transform 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            border-color: var(--yellow);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--black);
        }

        .stat-label {
            color: var(--black);
            font-size: 1.1rem;
            margin-top: 0.5rem;
        }

        /* Features Section */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin: 2rem 0 4rem;
        }

        .feature-card {
            background: var(--white);
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            border-color: var(--yellow);
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            color: var(--black);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .feature-card p {
            color: var(--gray);
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background-color: var(--yellow);
            color: var(--black);
            text-decoration: none;
            border: none;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn:hover {
            background-color: var(--dark-yellow);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        /* Footer */
        footer {
            background-color: var(--black);
            color: var(--white);
            text-align: center;
            padding: 1.5rem;
            border-top: 4px solid var(--yellow);
            margin-top: 3rem;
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="faculty.php">Faculty</a></li>
                <li><a href="leaves.php">Leaves</a></li>
                <li><a href="feedback.php">Feedback</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li class="auth-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <div class="user-info">
                            <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <span class="user-badge"><?php echo strtoupper(htmlspecialchars($_SESSION['user_type'])); ?></span>
                        </div>
                        <a href="dashboard.php" class="dashboard-link">Dashboard</a>
                        <a href="logout.php" class="logout-btn">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="login-btn">Login</a>
                        <a href="register.php" class="register-btn">Register</a>
                    <?php endif; ?>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h2>Welcome to <span>Faculty Management System</span></h2>
            <p>Streamlining faculty management with efficiency and transparency for better educational outcomes</p>
        </section>

        <div class="container">
            <?php if(isset($_SESSION['user_id'])): ?>
            <div class="welcome-banner">
                <p>👋 Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! Ready to manage your academic activities?</p>
                <span><?php echo strtoupper(htmlspecialchars($_SESSION['user_type'])); ?> ACCESS</span>
            </div>
            <?php endif; ?>

            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Faculty Members</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">15+</div>
                    <div class="stat-label">Departments</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <div class="stat-label">Students</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfaction Rate</div>
                </div>
            </div>

            <h2 class="section-title">Key Features</h2>
            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon">👨‍🏫</div>
                    <h3>Faculty Profiles</h3>
                    <p>Complete profiles of all faculty members with their qualifications, expertise, and achievements</p>
                    <a href="faculty.php" class="btn">View Faculty</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3>Leave Management</h3>
                    <p>Efficient leave tracking and approval system for faculty members with real-time updates</p>
                    <a href="leaves.php" class="btn">Manage Leaves</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>Feedback System</h3>
                    <p>Anonymous feedback system for continuous improvement and better teaching quality</p>
                    <a href="feedback.php" class="btn">Give Feedback</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Faculty Management System - College Name. All rights reserved.</p>
    </footer>
</body>
</html>