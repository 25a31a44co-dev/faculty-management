<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Faculty Management System</title>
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

        /* Contact Grid */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        /* Contact Info Cards */
        .info-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }

        .info-card {
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateX(5px);
            border-color: var(--yellow);
        }

        .info-icon {
            width: 60px;
            height: 60px;
            background-color: var(--yellow);
            border: 2px solid var(--black);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
        }

        .info-content h3 {
            margin-bottom: 0.3rem;
        }

        .info-content p {
            color: var(--gray);
        }

        /* Map Container */
        .map-container {
            margin-top: 2rem;
            border: 2px solid var(--black);
            border-radius: 8px;
            overflow: hidden;
        }

        .map-placeholder {
            width: 100%;
            height: 300px;
            background-color: var(--light-yellow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--gray);
        }

        /* Contact Form */
        .contact-form-section {
            background-color: var(--light-yellow);
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 2rem;
        }

        .form-header {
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
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--black);
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-group input:focus,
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
        }

        .submit-btn:hover {
            background-color: var(--dark-yellow);
        }

        /* Office Hours */
        .office-hours {
            margin-top: 2rem;
            padding: 1.5rem;
            background-color: var(--white);
            border: 2px solid var(--black);
            border-radius: 8px;
        }

        .office-hours h3 {
            margin-bottom: 1rem;
            color: var(--black);
        }

        .hours-list {
            list-style: none;
        }

        .hours-list li {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #ddd;
        }

        .hours-list li:last-child {
            border-bottom: none;
        }

        .day {
            font-weight: 600;
        }

        .time {
            color: var(--gray);
        }

        /* FAQ Section */
        .faq-section {
            margin-top: 3rem;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .faq-item {
            border: 2px solid var(--black);
            border-radius: 8px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .faq-item:hover {
            border-color: var(--yellow);
        }

        .faq-item h4 {
            margin-bottom: 1rem;
            color: var(--black);
        }

        .faq-item p {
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
                <li><a href="feedback.php">Feedback</a></li>
                <li><a href="contact.php" class="active">Contact</a></li>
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
            <h2 class="section-title">Contact Us</h2>

            <div class="contact-grid">
                <!-- Contact Information -->
                <div>
                    <div class="info-cards">
                        <div class="info-card">
                            <div class="info-icon">📍</div>
                            <div class="info-content">
                                <h3>Visit Us</h3>
                                <p>123 Education Street<br>Knowledge City, KC 12345<br>United States</p>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="info-icon">📞</div>
                            <div class="info-content">
                                <h3>Call Us</h3>
                                <p>Main Office: +1 (555) 123-4567<br>Faculty Office: +1 (555) 123-4568</p>
                            </div>
                        </div>

                        <div class="info-card">
                            <div class="info-icon">✉️</div>
                            <div class="info-content">
                                <h3>Email Us</h3>
                                <p>General: info@college.edu<br>Support: support@college.edu</p>
                            </div>
                        </div>
                    </div>

                    <!-- Office Hours -->
                    <div class="office-hours">
                        <h3>Office Hours</h3>
                        <ul class="hours-list">
                            <li>
                                <span class="day">Monday - Friday</span>
                                <span class="time">9:00 AM - 6:00 PM</span>
                            </li>
                            <li>
                                <span class="day">Saturday</span>
                                <span class="time">10:00 AM - 2:00 PM</span>
                            </li>
                            <li>
                                <span class="day">Sunday</span>
                                <span class="time">Closed</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Map -->
                    <div class="map-container">
                        <div class="map-placeholder">
                            <p>📍 Google Maps Integration - College Location</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-section">
                    <div class="form-header">
                        <h3>Send us a Message</h3>
                        <p>We'll get back to you as soon as possible</p>
                    </div>

                    <form>
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name</label>
                                <input type="text" placeholder="John">
                            </div>
                            <div class="form-group">
                                <label>Last Name</label>
                                <input type="text" placeholder="Doe">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" placeholder="john.doe@example.com">
                        </div>

                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" placeholder="+1 (555) 000-0000">
                        </div>

                        <div class="form-group">
                            <label>Subject</label>
                            <input type="text" placeholder="How can we help you?">
                        </div>

                        <div class="form-group">
                            <label>Message</label>
                            <textarea rows="5" placeholder="Please write your message here..."></textarea>
                        </div>

                        <button type="submit" class="submit-btn">Send Message</button>
                    </form>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="faq-section">
                <h2 class="section-title">Frequently Asked Questions</h2>
                <div class="faq-grid">
                    <div class="faq-item">
                        <h4>How do I access faculty profiles?</h4>
                        <p>You can view all faculty profiles by clicking on the "Faculty" tab in the navigation menu. Login required for contact details.</p>
                    </div>
                    <div class="faq-item">
                        <h4>How do I apply for leave?</h4>
                        <p>Visit the "Leaves" section and fill out the leave application form. You must be logged in as faculty.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Is feedback anonymous?</h4>
                        <p>Yes, you can choose to submit feedback anonymously by checking the anonymous option in the feedback form.</p>
                    </div>
                    <div class="faq-item">
                        <h4>How can I contact a specific faculty member?</h4>
                        <p>Each faculty profile includes contact information. You need to be logged in to view contact details.</p>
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