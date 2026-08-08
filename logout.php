<?php
// Start a new session or resume an existing one
session_start();

// Unset all of the session variables
$_SESSION = array();

// Destroy the session
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goodbye!</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* A reset to ensure consistent styling */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            /* Match the login page's background */
            background-image: url('back.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            padding: 20px;
            color: #e0f7fa;
        }

        .container {
            /* Match the login page's container */
            background-color: rgba(25, 25, 202, 0.85);
            padding: 40px 50px;
            border-radius: 15px;
            background: linear-gradient(180deg, rgba(126, 20, 191, 0.95), rgba(72, 12, 130, 0.92));
            backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 120, 230, 0.35);
            box-shadow: 0 0 30px rgba(255, 0, 200, 0.45), 0 0 70px rgba(160, 60, 255, 0.6);
            max-width: 500px;
            width: 100%;
            transition: transform 0.3s ease-in-out;
            
        }

        .container:hover {
            transform: scale(1.02);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
        }

        h1 {
            /* Match the login page's heading */
            color: #ffffff;
            text-shadow: 0 0 12px rgba(255, 120, 255, 1), 0 0 28px rgba(180, 60, 255, 1);
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        p {
            /* A readable color for paragraphs */
            color: #d1d1e0;
            font-size: 1.2rem;
            line-height: 1.6;
            margin-top: 15px;
        }

        .cta-button {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            /* Match the login page's button gradient */
            background: linear-gradient(45deg, #4285f4, #673ab7);
            
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 8px;
            
            
            color: #ffffff;
    background: linear-gradient(135deg, #ff4fd8, #8b2cff);
    box-shadow: 0 0 20px rgba(255, 80, 220, 0.9), 0 0 40px rgba(150, 50, 255, 0.8);
    transition: all 0.3s ease;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            /* Match the login page's button hover effect */
            background: linear-gradient(135deg, #ff4fd8, #8b2cff);
            box-shadow: 0 8px 20px rgba(103, 58, 183, 0.6);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Logged Out</h1>
        <p>You have been successfully logged out. Thank you for using QuizeTopia!</p>
        <a href="login_and_signup.php" class="cta-button">Log In Again</a>
    </div>
</body>
</html>