<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management - Faculty Management System</title>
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .section-title {
            color: var(--black);
            border-left: 5px solid var(--yellow);
            padding-left: 1rem;
            margin: 2rem 0;
            font-size: 2rem;
        }

        /* Leave Stats */
        .leave-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 1rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }

        .stat-card .number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--black);
        }

        /* Login Prompt */
        .login-prompt {
            text-align: center;
            padding: 3rem;
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
            margin: 2rem 0;
        }

        .login-prompt p {
            margin-bottom: 1rem;
            font-size: 1.2rem;
        }

        .login-prompt a {
            display: inline-block;
            padding: 0.8rem 2rem;
            background-color: var(--yellow);
            color: var(--black);
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-prompt a:hover {
            background-color: var(--dark-yellow);
            transform: scale(1.05);
        }

        /* Main Content Layout */
        .leave-content {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 2rem;
        }

        /* Leave Application Form */
        .leave-form {
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 2rem;
        }

        .form-title {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--yellow);
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 600;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--black);
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--yellow);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background-color: var(--yellow);
            color: var(--black);
            border: 2px solid var(--black);
            border-radius: 4px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            background-color: var(--dark-yellow);
        }

        /* Leave Records Table */
        .leave-records {
            background-color: var(--white);
            border: 2px solid var(--black);
            border-radius: 8px;
            overflow: hidden;
        }

        .records-header {
            background-color: var(--black);
            color: var(--yellow);
            padding: 1rem;
            font-weight: 600;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: var(--light-yellow);
            padding: 1rem;
            text-align: left;
            border-bottom: 2px solid var(--black);
        }

        td {
            padding: 1rem;
            border-bottom: 1px solid #ddd;
        }

        .status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
        }

        .status.approved {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status.pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .status.rejected {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
                <li><a href="leaves.php" class="active">Leaves</a></li>
                <li><a href="feedback.php">Feedback</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li class="auth-buttons">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <div class="user-info">
                            <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                            <span class="user-badge"><?php echo strtoupper(htmlspecialchars($_SESSION['user_type'])); ?></span>
                        </div>
                        <a href="dashboard.php" class="login-btn">Dashboard</a>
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
        <div class="container">
            <h2 class="section-title">Leave Management</h2>

            <?php if(!isset($_SESSION['user_id'])): ?>
            <div class="login-prompt">
                <p>🔒 Please login to apply for leave and view leave records</p>
                <a href="login.php">Login to Access Leave Management</a>
            </div>
            <?php else: ?>

            <div class="leave-stats">
                <div class="stat-card">
                    <h3>TOTAL FACULTY</h3>
                    <div class="number">52</div>
                </div>
                <div class="stat-card">
                    <h3>ON LEAVE TODAY</h3>
                    <div class="number">8</div>
                </div>
                <div class="stat-card">
                    <h3>PENDING REQUESTS</h3>
                    <div class="number">12</div>
                </div>
                <div class="stat-card">
                    <h3>APPROVED THIS MONTH</h3>
                    <div class="number">45</div>
                </div>
            </div>

            <div class="leave-content">
                <!-- Leave Application Form -->
                <div class="leave-form">
                    <h3 class="form-title">Apply for Leave</h3>
                    <form>
                        <div class="form-group">
                            <label>Leave Type</label>
                            <select>
                                <option>Select Leave Type</option>
                                <option>Casual Leave</option>
                                <option>Sick Leave</option>
                                <option>Earned Leave</option>
                                <option>Maternity/Paternity Leave</option>
                                <option>Unpaid Leave</option>
                            </select>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>From Date</label>
                                <input type="date">
                            </div>
                            <div class="form-group">
                                <label>To Date</label>
                                <input type="date">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Reason for Leave</label>
                            <textarea rows="4" placeholder="Please provide detailed reason..."></textarea>
                        </div>

                        <div class="form-group">
                            <label>Contact during leave</label>
                            <input type="text" placeholder="Phone number or email">
                        </div>

                        <button type="submit" class="submit-btn">Submit Leave Application</button>
                    </form>
                </div>

                <!-- Recent Leave Records -->
                <div class="leave-records">
                    <div class="records-header">
                        <span>Recent Leave Applications</span>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Faculty</th>
                                    <th>Department</th>
                                    <th>Type</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Dr. Sarah Johnson</td>
                                    <td>Computer Science</td>
                                    <td>Sick Leave</td>
                                    <td>2 days</td>
                                    <td><span class="status approved">Approved</span></td>
                                </tr>
                                <tr>
                                    <td>Prof. Michael Chen</td>
                                    <td>Mathematics</td>
                                    <td>Casual Leave</td>
                                    <td>3 days</td>
                                    <td><span class="status pending">Pending</span></td>
                                </tr>
                                <tr>
                                    <td>Dr. Emily Rodriguez</td>
                                    <td>Physics</td>
                                    <td>Earned Leave</td>
                                    <td>5 days</td>
                                    <td><span class="status approved">Approved</span></td>
                                </tr>
                                <tr>
                                    <td>Dr. James Wilson</td>
                                    <td>Chemistry</td>
                                    <td>Sick Leave</td>
                                    <td>1 day</td>
                                    <td><span class="status rejected">Rejected</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Faculty Management System - College Name. All rights reserved.</p>
    </footer>
</body>
</html>