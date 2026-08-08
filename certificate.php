<?php
session_start();

// Redirect non-users to login
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login_and_signup.php");
    exit;
}

// Check if quiz is completed
if (!isset($_SESSION['category']) || empty($_SESSION['category']) || !isset($_SESSION['score']) || !isset($_SESSION['quiz_questions'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'] ?? 'User';
$category = ucfirst($_SESSION['category']);
$score = $_SESSION['score'];
$total = count($_SESSION['quiz_questions']);
$percentage = round(($score / $total) * 100, 2);
$total_time = $_SESSION['total_time'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate of Completion - QuizeTopia</title>
    <style>
        body {
            background: #000000;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #e0f7fa;
            margin: 0;
            padding: 40px 10px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
        }
        .certificate {
            background: url('certificate.jpg') no-repeat center center / cover;
            background-color: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(255, 120, 230, 0.35);
            box-shadow: 0 10px 25px rgb(255 174 0);
            color: #354648;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            max-width: 1300px;
            width: 400%;
            position: relative;
        }
        .certificate::before {
            content: '';
            position: absolute;
            top: -5px;
            left: -5px;
            right: -5px;
            bottom: -5px;
            
            border-radius: 25px;
            z-index: -1;
            opacity: 0.7;
        }
        .certificate h1 {
    font-size: 3.5em;
    margin-bottom: 20px;
    text-shadow: 0 0 20px rgb(255 255 255 / 80%);
    color: #103262;
}
        .certificate p {
            font-size: 1.4em;
            margin: 15px 0;
            line-height: 1.6;
        }
        .certificate .highlight {
            font-size: 1.8em;
            font-weight: bold;
            color: #fde768;
    text-shadow: 0 0 10px rgb(255 255 255 / 80%);
        }
        .certificate .score {
            font-size: 1.6em;
            color: #ff7a9e;
            text-shadow: 0 0 10px rgba(255, 122, 158, 0.8);
        }
        .certificate .date {
            font-size: 1.2em;
            margin-top: 30px;
            color: #ffd700;
        }
        .print-btn {
            background: linear-gradient(135deg, #ff7a9e, #ff5fcf);
            color: #ffffff;
            padding: 15px 30px;
            border-radius: 12px;
            border: none;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            margin-top: 40px;
            box-shadow: 0 6px 16px rgba(255, 95, 207, 0.45);
            transition: all 0.25s ease;
        }
        .print-btn:hover {
            background: linear-gradient(135deg, #ff8bb0, #ff6fe0);
            box-shadow: 0 8px 20px rgba(255, 120, 220, 0.55);
            transform: translateY(-2px);
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            color: #1a1c1c;
    text-decoration: none;
    font-size: 1em;
    padding: 10px 20px;
    border: 1px solid #0c2a53;
        }
        .back-btn:hover {
            background: linear-gradient(135deg, #ff8bb0, #ff6fe0);
            color: #0b0a0a;
        }
        @media print {
            body {
                background: white !important;
                -webkit-print-color-adjust: exact;
                margin: 0;
                padding: 0;
            }
            .certificate {
                box-shadow: none;
                border: 3px solid #dfd6d6;
                background: url('certificate.jpg') no-repeat center center / cover !important;
                color: black !important;
                -webkit-print-color-adjust: exact;
                width: 180%;
                max-width: none;
                page-break-inside: avoid;
                margin: 0;
                padding: 100px;
            }
            .certificate::before {
                display: none;
            }
            .certificate h1 {
                color: #333 !important;
                text-shadow: none;
            }
            .certificate .highlight {
                color: #007bff !important;
                text-shadow: none;
            }
            .certificate .score {
                color: #28a745 !important;
                text-shadow: none;
            }
            .certificate .date {
                color: #6c757d !important;
            }
            .print-btn, .back-btn {
                display: none;
            }
        }
        @media (max-width: 480px) {
            .certificate {
                padding: 30px;
            }
            .certificate h1 {
                font-size: 2.5em;
            }
            .certificate p {
                font-size: 1.2em;
            }
            .certificate .highlight {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>
    <div class="certificate">
        <h1>Certificate of QuizeTopia</h1>
        <p>This certificate is proudly presented to</p>
        <p class="highlight"><?php echo htmlspecialchars($username); ?></p>
        <p>for successfully completing the</p>
        <p class="highlight"><?php echo htmlspecialchars($category); ?> Quiz</p>
        <p>with an outstanding score of</p>
        <p class="score"><?php echo $score; ?> out of <?php echo $total; ?> (<?php echo $percentage; ?>%)</p>
        <p>Completed in <?php echo floor($total_time / 60); ?> minutes and <?php echo $total_time % 60; ?> seconds</p>
        <p class="date">Awarded on <?php echo date('F j, Y'); ?></p>
        <button class="print-btn" onclick="window.print()">Print Certificate</button>
        <br>
        <a href="index.php" class="back-btn">Back to Quiz</a>
    </div>
</body>
</html>