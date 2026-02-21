<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $user_type = mysqli_real_escape_string($conn, $_POST['user_type']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Validation
    if (empty($full_name) || empty($email) || empty($password) || empty($user_type)) {
        $error = "Please fill in all required fields";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match";
    } elseif (strlen($password) < 6) {
        $error = "Password must be at least 6 characters long";
    } else {
        // Check if email already exists
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if (mysqli_num_rows($check_email) > 0) {
            $error = "Email already registered";
        } else {
            // Generate unique user_id
            $prefix = '';
            switch ($user_type) {
                case 'faculty':
                    $prefix = 'FAC';
                    break;
                case 'student':
                    $prefix = 'STU';
                    break;
                case 'admin':
                    $prefix = 'ADMIN';
                    break;
            }
            
            // Get last user ID for this type
            $result = mysqli_query($conn, "SELECT user_id FROM users WHERE user_id LIKE '$prefix%' ORDER BY id DESC LIMIT 1");
            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $last_id = intval(substr($row['user_id'], strlen($prefix)));
                $new_id = $prefix . str_pad($last_id + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $new_id = $prefix . '001';
            }

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user
            $insert_query = "INSERT INTO users (user_id, full_name, email, password, user_type, department, phone) 
                            VALUES ('$new_id', '$full_name', '$email', '$hashed_password', '$user_type', '$department', '$phone')";
            
            if (mysqli_query($conn, $insert_query)) {
                $user_id = mysqli_insert_id($conn);
                
                // Insert into specific details table based on user type
                if ($user_type == 'faculty') {
                    $designation = mysqli_real_escape_string($conn, $_POST['designation']);
                    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
                    $experience = intval($_POST['experience']);
                    
                    mysqli_query($conn, "INSERT INTO faculty_details (user_id, designation, qualification, experience_years) 
                                        VALUES ('$user_id', '$designation', '$qualification', '$experience')");
                    
                    $_SESSION['success'] = "Faculty registration successful! Your Faculty ID is: " . $new_id;
                    
                } elseif ($user_type == 'student') {
                    $course = mysqli_real_escape_string($conn, $_POST['course']);
                    $semester = intval($_POST['semester']);
                    $batch = intval($_POST['batch_year']);
                    
                    mysqli_query($conn, "INSERT INTO student_details (user_id, course, semester, batch_year) 
                                        VALUES ('$user_id', '$course', '$semester', '$batch')");
                    
                    $_SESSION['success'] = "Student registration successful! Your Student ID is: " . $new_id;
                } else {
                    $_SESSION['success'] = "Admin registration successful! Your Admin ID is: " . $new_id;
                }
                
                // Redirect to login page after successful registration
                header("Location: login.php?registered=1");
                exit();
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Faculty Management System</title>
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

        .login-btn {
            background-color: var(--yellow);
            color: var(--black) !important;
            font-weight: 600;
            padding: 0.5rem 1.5rem !important;
            border-radius: 25px;
        }

        .login-btn:hover {
            background-color: var(--dark-yellow);
            transform: scale(1.05);
        }

        .register-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
        }

        .register-box {
            background-color: var(--white);
            border: 3px solid var(--black);
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .register-header h2 {
            font-size: 2rem;
            color: var(--black);
            margin-bottom: 0.5rem;
        }

        .register-icon {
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

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid var(--black);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--yellow);
            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.2);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .register-btn {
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
            margin: 1rem 0;
        }

        .register-btn:hover {
            background-color: var(--dark-yellow);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }

        .login-link {
            text-align: center;
            margin-top: 1rem;
        }

        .login-link a {
            color: var(--black);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 2px solid var(--yellow);
        }

        .login-link a:hover {
            color: var(--dark-yellow);
        }

        .required::after {
            content: " *";
            color: var(--error-red);
        }

        .user-type-section {
            display: none;
            padding: 1rem;
            margin-top: 1rem;
            border: 2px dashed var(--yellow);
            border-radius: 8px;
            background-color: var(--light-yellow);
        }

        .user-type-section.active {
            display: block;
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
                <li><a href="index.html">Home</a></li>
                <li><a href="faculty.html">Faculty</a></li>
                <li><a href="leaves.html">Leaves</a></li>
                <li><a href="feedback.html">Feedback</a></li>
                <li><a href="contact.html">Contact</a></li>
                <li><a href="login.php" class="login-btn">Login</a></li>
            </ul>
        </nav>
    </header>

    <main class="register-container">
        <div class="register-box">
            <div class="register-header">
                <div class="register-icon">📝</div>
                <h2>Create Account</h2>
                <p>Join the Faculty Management System</p>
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

            <form method="POST" action="" onsubmit="return validateForm()">
                <div class="form-group">
                    <label class="required">Full Name</label>
                    <input type="text" name="full_name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label class="required">Email Address</label>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="required">Password</label>
                        <input type="password" name="password" id="password" placeholder="Minimum 6 characters" required>
                    </div>
                    <div class="form-group">
                        <label class="required">Confirm Password</label>
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="Re-enter password" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="required">User Type</label>
                    <select name="user_type" id="user_type" required onchange="toggleUserTypeSection()">
                        <option value="">Select User Type</option>
                        <option value="faculty">Faculty</option>
                        <option value="student">Student</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Department</label>
                    <input type="text" name="department" placeholder="Enter your department">
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" placeholder="Enter your phone number">
                </div>

                <!-- Faculty Section -->
                <div class="user-type-section" id="faculty_section">
                    <h3 style="margin-bottom: 1rem;">Faculty Details</h3>
                    <div class="form-group">
                        <label>Designation</label>
                        <select name="designation">
                            <option value="">Select Designation</option>
                            <option value="Professor">Professor</option>
                            <option value="Associate Professor">Associate Professor</option>
                            <option value="Assistant Professor">Assistant Professor</option>
                            <option value="Lecturer">Lecturer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Qualifications</label>
                        <textarea name="qualification" rows="2" placeholder="Enter your qualifications"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Years of Experience</label>
                        <input type="number" name="experience" min="0" placeholder="Years of experience">
                    </div>
                </div>

                <!-- Student Section -->
                <div class="user-type-section" id="student_section">
                    <h3 style="margin-bottom: 1rem;">Student Details</h3>
                    <div class="form-group">
                        <label>Course</label>
                        <input type="text" name="course" placeholder="Enter your course">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Semester</label>
                            <input type="number" name="semester" min="1" max="8" placeholder="Semester">
                        </div>
                        <div class="form-group">
                            <label>Batch Year</label>
                            <input type="number" name="batch_year" min="2000" max="2030" placeholder="Batch year">
                        </div>
                    </div>
                </div>

                <button type="submit" class="register-btn">Register Now</button>

                <div class="login-link">
                    Already have an account? <a href="login.php">Login here</a>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Faculty Management System - College Name. All rights reserved.</p>
    </footer>

    <script>
        function toggleUserTypeSection() {
            const userType = document.getElementById('user_type').value;
            
            // Hide all sections
            document.querySelectorAll('.user-type-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            if (userType === 'faculty') {
                document.getElementById('faculty_section').classList.add('active');
            } else if (userType === 'student') {
                document.getElementById('student_section').classList.add('active');
            }
        }

        function validateForm() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 6) {
                alert('Password must be at least 6 characters long!');
                return false;
            }
            
            return true;
        }
    </script>
</body>
</html>