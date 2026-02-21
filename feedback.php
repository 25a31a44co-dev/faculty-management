<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Faculty Management System</title>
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

        /* Feedback Container */
        .feedback-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        /* Feedback Form */
        .feedback-form {
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 2rem;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-header h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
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

        /* Rating Stars */
        .rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
            gap: 0.5rem;
        }

        .rating input {
            display: none;
        }

        .rating label {
            font-size: 2rem;
            color: #ddd;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .rating label:hover,
        .rating label:hover ~ label,
        .rating input:checked ~ label {
            color: var(--yellow);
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
        }

        .submit-btn:hover {
            background-color: var(--dark-yellow);
        }

        .anonymous-notice {
            margin-top: 1rem;
            padding: 1rem;
            background-color: var(--white);
            border: 2px solid var(--black);
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .anonymous-notice input {
            width: auto;
        }

        /* Feedback List */
        .feedback-list {
            border: 2px solid var(--black);
            border-radius: 8px;
            overflow: hidden;
        }

        .list-header {
            background-color: var(--black);
            color: var(--yellow);
            padding: 1rem;
            font-weight: 600;
        }

        .feedback-items {
            max-height: 500px;
            overflow-y: auto;
        }

        .feedback-item {
            padding: 1.5rem;
            border-bottom: 1px solid #ddd;
        }

        .feedback-item:last-child {
            border-bottom: none;
        }

        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .faculty-name {
            font-weight: 600;
            color: var(--black);
        }

        .feedback-rating {
            color: var(--yellow);
            font-weight: 600;
        }

        .feedback-date {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .feedback-comment {
            color: var(--gray);
            line-height: 1.6;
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
                <li><a href="feedback.php" class="active">Feedback</a></li>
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
            <h2 class="section-title">Faculty Feedback</h2>

            <?php if(!isset($_SESSION['user_id'])): ?>
            <div class="login-prompt">
                <p>🔒 Please login to submit feedback and view all comments</p>
                <a href="login.php">Login to Give Feedback</a>
            </div>
            <?php endif; ?>

            <div class="feedback-container">
                <!-- Feedback Form -->
                <div class="feedback-form">
                    <div class="form-header">
                        <h3>Share Your Feedback</h3>
                        <p>Your feedback helps us improve teaching quality</p>
                    </div>

                    <form>
                        <div class="form-group">
                            <label>Select Faculty Member</label>
                            <select <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                                <option>Choose faculty member</option>
                                <option>Dr. Sarah Johnson (Computer Science)</option>
                                <option>Prof. Michael Chen (Mathematics)</option>
                                <option>Dr. Emily Rodriguez (Physics)</option>
                                <option>Dr. James Wilson (Chemistry)</option>
                                <option>Prof. Lisa Thompson (English)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Rating</label>
                            <div class="rating">
                                <input type="radio" name="rating" id="star5" value="5" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                                <label for="star5">★</label>
                                <input type="radio" name="rating" id="star4" value="4" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                                <label for="star4">★</label>
                                <input type="radio" name="rating" id="star3" value="3" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                                <label for="star3">★</label>
                                <input type="radio" name="rating" id="star2" value="2" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                                <label for="star2">★</label>
                                <input type="radio" name="rating" id="star1" value="1" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                                <label for="star1">★</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Your Feedback</label>
                            <textarea rows="5" placeholder="Please share your experience..." <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>></textarea>
                        </div>

                        <div class="anonymous-notice">
                            <input type="checkbox" id="anonymous" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                            <label for="anonymous">Submit anonymously</label>
                        </div>

                        <button type="submit" class="submit-btn" <?php if(!isset($_SESSION['user_id'])) echo 'disabled'; ?>>
                            <?php echo isset($_SESSION['user_id']) ? 'Submit Feedback' : 'Login to Submit'; ?>
                        </button>
                    </form>
                </div>

                <!-- Recent Feedback List -->
                <div class="feedback-list">
                    <div class="list-header">
                        <span>Recent Feedback</span>
                    </div>
                    <div class="feedback-items">
                        <div class="feedback-item">
                            <div class="feedback-header">
                                <span class="faculty-name">Dr. Sarah Johnson</span>
                                <span class="feedback-rating">★★★★★</span>
                            </div>
                            <div class="feedback-date">Submitted 2 days ago</div>
                            <div class="feedback-comment">
                                Excellent teaching style! Very clear explanations and always willing to help students. 
                                The way she explains complex topics is amazing.
                            </div>
                        </div>

                        <div class="feedback-item">
                            <div class="feedback-header">
                                <span class="faculty-name">Prof. Michael Chen</span>
                                <span class="feedback-rating">★★★★☆</span>
                            </div>
                            <div class="feedback-date">Submitted 3 days ago</div>
                            <div class="feedback-comment">
                                Good at explaining mathematical concepts. Sometimes goes too fast, but overall very effective.
                            </div>
                        </div>

                        <div class="feedback-item">
                            <div class="feedback-header">
                                <span class="faculty-name">Dr. Emily Rodriguez</span>
                                <span class="feedback-rating">★★★★★</span>
                            </div>
                            <div class="feedback-date">Submitted 5 days ago</div>
                            <div class="feedback-comment">
                                Best physics teacher I've ever had! Makes quantum mechanics actually understandable.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Faculty Management System - College Name. All rights reserved.</p>
    </footer>
</body>
</html>