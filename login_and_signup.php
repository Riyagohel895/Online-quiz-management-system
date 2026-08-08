<?php
session_start();
include 'db.php';

// Hardcoded admin credentials for demonstration purposes
$adminUsername = "admin";
$adminPassword = "123";

// Determine which form was submitted (login or signup)
$action = isset($_POST['action']) ? $_POST['action'] : '';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($action === 'signup') {
        // --- Sign-up Logic ---
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];

        // Validate inputs
        if (empty($username) || empty($email) || empty($password)) {
            $error = "All fields are required for sign up.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Invalid email format.";
        } else {
            // Check if username or email already exists
            $query = "SELECT id FROM users WHERE username = ? OR email = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error = "Username or Email already exists. Please choose a different one.";
            } else {
                // Securely hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert new user into the database
                $insert_query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_query);
                $insert_stmt->bind_param("sss", $username, $email, $hashed_password);

                if ($insert_stmt->execute()) {
                    $success = "Registration successful! You can now log in.";
                } else {
                    $error = "Something went wrong. Please try again later.";
                }
            }
        }
    } elseif ($action === 'login') {
        // --- Login Logic ---
        $usernameOrEmail = $_POST['login_username'];
        $password = $_POST['login_password'];

        // Admin login check
        if ($usernameOrEmail === $adminUsername && $password === $adminPassword) {
            session_regenerate_id(true);
            $_SESSION['role'] = 'admin';
            $_SESSION['username'] = 'Admin';
            header("Location: admin_questions.php");
            exit;
        }

        // User login check from database
        $query = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['role'] = 'user';
                $_SESSION['email'] = $row['email'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['user_id'] = $row['id'];
                header("Location: index.php");
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "Username/Email not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login & Sign Up</title>
    <style>
/* ===== GLOBAL RESET ===== */
*/* =========================
   QUIZETOPIA NEON THEME
   (Image Color Matched)
   ========================= */

/* RESET */
* {
    box-sizing: border-box;
}

/* BACKGROUND */
body {
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    background-image: url('back.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;

    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* GLASS AUTH CARD */
.auth-container {
    width: 400px;
    padding: 42px 45px;
    border-radius: 22px;
    text-align: center;
    color: #ffffff;

    /* Purple glass gradient (image matched) */
    background: linear-gradient(
        180deg,
        rgba(126, 20, 191, 0.95),
        rgba(72, 12, 130, 0.92)
    );

    backdrop-filter: blur(18px);

    border: 1px solid rgba(255, 120, 230, 0.35);

    box-shadow:
        0 0 30px rgba(255, 0, 200, 0.45),
        0 0 70px rgba(160, 60, 255, 0.6);
}

/* TITLE */
h1 {
    margin-bottom: 26px;
    font-size: 2.7rem;
    letter-spacing: 1.6px;

    color: #ffffff;

    text-shadow:
        0 0 12px rgba(255, 120, 255, 1),
        0 0 28px rgba(180, 60, 255, 1);
}

/* FORMS */
form {
    display: none;
}

form.active {
    display: block;
}

/* LABELS */
label {
    display: block;
    text-align: left;
    margin-bottom: 6px;
    font-size: 14px;
    font-weight: 600;
    color: #f1d9ff;
}

/* INPUT FIELDS */
input[type="text"],
input[type="password"],
input[type="email"] {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border-radius: 12px;

    border: 1px solid rgba(255, 140, 255, 0.4);
    background: rgba(70, 15, 120, 0.9);

    color: #ffffff;
    font-size: 15px;
}

input::placeholder {
    color: #e3b7ff;
}

input:focus {
    outline: none;
    border-color: #ff4fd8;
    box-shadow: 0 0 14px rgba(255, 80, 220, 0.9);
}

/* BUTTON */
input[type="submit"] {
    width: 100%;
    padding: 14px;
    border-radius: 14px;
    border: none;

    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    color: #ffffff;

    /* Pink → Purple neon gradient */
    background: linear-gradient(
        135deg,
        #ff4fd8,
        #8b2cff
    );

    box-shadow:
        0 0 20px rgba(255, 80, 220, 0.9),
        0 0 40px rgba(150, 50, 255, 0.8);

    transition: all 0.3s ease;
}

input[type="submit"]:hover {
    transform: translateY(-3px);
    box-shadow:
        0 0 30px rgba(255, 80, 220, 1),
        0 0 55px rgba(150, 50, 255, 1);
}

/* TOGGLE LINKS */
.toggle-link {
    display: block;
    margin-top: 18px;
    font-size: 14px;
    color: #ffd1ff;
    text-decoration: none;
}

.toggle-link:hover {
    color: #ffffff;
    text-decoration: underline;
}

/* MESSAGES */
.message {
    margin-bottom: 15px;
    font-weight: bold;
}

.success {
    color: #6dffb2;
}

.error {
    color: #ff7a7a;
}
</style>
</head>
<body>
    <div class="auth-container">
        <h1>QuizeTopia</h1>

        <?php if (!empty($success)): ?>
            <p class="message success"><?= htmlspecialchars($success) ?></p>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <p class="message error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form id="loginForm" method="POST" action="login_and_signup.php" class="active">
            <input type="hidden" name="action" value="login">
            <label for="login_username">Email or Username:</label>
            <input type="text" id="login_username" name="login_username" required>

            <label for="login_password">Password:</label>
            <input type="password" id="login_password" name="login_password" required>

            <input type="submit" value="Log In">
            <a href="#" class="toggle-link" onclick="toggleForm('signupForm')">Don't have an account? Sign Up</a>
        </form>

        <form id="signupForm" method="POST" action="login_and_signup.php">
            <input type="hidden" name="action" value="signup">
            <label for="signup_username">Username:</label>
            <input type="text" id="signup_username" name="username" required>

            <label for="signup_email">Email:</label>
            <input type="email" id="signup_email" name="email" required>

            <label for="signup_password">Password:</label>
            <input type="password" id="signup_password" name="password" required>

            <input type="submit" value="Sign Up">
            <a href="#" class="toggle-link" onclick="toggleForm('loginForm')">Already have an account? Log In</a>
        </form>
    </div>

    <script>
        // Simple function to toggle between login and sign-up forms
        function toggleForm(formId) {
            document.getElementById('loginForm').classList.remove('active');
            document.getElementById('signupForm').classList.remove('active');
            document.getElementById(formId).classList.add('active');
        }
    </script>
</body>
</html>