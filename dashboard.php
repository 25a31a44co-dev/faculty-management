<?php
require_once 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get user details
$user_id = $_SESSION['user_id'];
$query = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Faculty Management System</title>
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
            background-color: var(--light-yellow);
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

        .logout-btn {
            background-color: #ff4444;
            color: white !important;
            padding: 0.5rem 1.5rem !important;
            border-radius: 25px;
        }

        .logout-btn:hover {
            background-color: #cc0000;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .welcome-card {
            background-color: var(--white);
            border: 3px solid var(--black);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .welcome-card h2 {
            color: var(--black);
            margin-bottom: 1rem;
        }

        .user-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .detail-item {
            padding: 1rem;
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
        }

        .detail-item strong {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--black);
        }

        .detail-item p {
            color: var(--gray);
            font-size: 1.1rem;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .dashboard-card {
            background-color: var(--white);
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: var(--black);
        }

        .dashboard-card:hover {
            border-color: var(--yellow);
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.2);
        }

        .card-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .dashboard-card h3 {
            margin-bottom: 0.5rem;
        }

        .dashboard-card p {
            color: var(--gray);
        }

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
                <li><a href="index.php">Home</a></li>
                <li><a href="faculty.php">Faculty</a></li>
                <li><a href="leaves.php">Leaves</a></li>
                <li><a href="feedback.php">Feedback</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="logout.php" class="logout-btn">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <div class="welcome-card">
            <h2>Welcome, <?php echo htmlspecialchars($user['full_name']); ?>! 👋</h2>
            <p>You are logged in as <strong><?php echo strtoupper(htmlspecialchars($user['user_type'])); ?></strong></p>
            
            <div class="user-details">
                <div class="detail-item">
                    <strong>User ID</strong>
                    <p><?php echo htmlspecialchars($user['user_id']); ?></p>
                </div>
                <div class="detail-item">
                    <strong>Email</strong>
                    <p><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
                <?php if($user['department']): ?>
                <div class="detail-item">
                    <strong>Department</strong>
                    <p><?php echo htmlspecialchars($user['department']); ?></p>
                </div>
                <?php endif; ?>
                <?php if($user['phone']): ?>
                <div class="detail-item">
                    <strong>Phone</strong>
                    <p><?php echo htmlspecialchars($user['phone']); ?></p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <h2 class="section-title">Quick Access</h2>
        <div class="dashboard-grid">
            <a href="faculty.php" class="dashboard-card">
                <div class="card-icon">👨‍🏫</div>
                <h3>Faculty Profiles</h3>
                <p>View all faculty members</p>
            </a>
            <a href="leaves.php" class="dashboard-card">
                <div class="card-icon">📅</div>
                <h3>Leave Management</h3>
                <p>Apply and track leaves</p>
            </a>
            <a href="feedback.php" class="dashboard-card">
                <div class="card-icon">⭐</div>
                <h3>Feedback System</h3>
                <p>Share your feedback</p>
            </a>
            <a href="profile.php" class="dashboard-card">
                <div class="card-icon">👤</div>
                <h3>My Profile</h3>
                <p>View and edit profile</p>
            </a>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Faculty Management System - College Name. All rights reserved.</p>
    </footer>
</body>
</html>