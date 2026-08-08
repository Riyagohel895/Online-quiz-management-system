<?php
session_start();
include 'db.php';

// Redirect non-users (including guests and admins) to the login page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: login_and_signup.php");
    exit;
}

// Ensure the data file path is correct and exists.
$data_file = __DIR__ . '/admin_questions.json';

if (!file_exists($data_file)) {
    die("Error: Data file not found at $data_file. Please make sure the file exists and is in the correct directory.");
}

$content = file_get_contents($data_file);

if ($content === false) {
    die("Error: Unable to read data file. Check file permissions.");
}

$all_questions = json_decode($content, true);

if ($all_questions === null) {
    die("Error decoding JSON: " . json_last_error_msg() . ". Please ensure your JSON file is correctly formatted.");
}

// Initialize session variables if not set
if (!isset($_SESSION['score'])) {
    $_SESSION['score'] = 0;
}
if (!isset($_SESSION['current_index'])) {
    $_SESSION['current_index'] = 0;
}
if (!isset($_SESSION['quiz_questions'])) {
    $_SESSION['quiz_questions'] = [];
}
if (!isset($_SESSION['category'])) {
    $_SESSION['category'] = '';
}

// Start a new quiz based on category selection
if (isset($_POST['start'])) {
    // Check if the selected category exists in the JSON data
    if (isset($_POST['category']) && isset($all_questions[$_POST['category']])) {
        $_SESSION['category'] = $_POST['category'];
        $_SESSION['score'] = 0;
        $_SESSION['current_index'] = 0;
        $_SESSION['quiz_questions'] = $all_questions[$_SESSION['category']];
        $_SESSION['quiz_start_time'] = time();
        unset($_SESSION['quiz_aborted']);
        header("Location: index.php");
        exit;
    }
}

// Process user's answer (Save & Next)
if (isset($_POST['answer'])) {
    $selected = $_POST['answer'];
    $current = $_SESSION['current_index'];

    // Check if the current question exists before comparing
    if (isset($_SESSION['quiz_questions'][$current]) && $_SESSION['quiz_questions'][$current]['answer'] === $selected) {
        $_SESSION['score']++;
    }
    $_SESSION['current_index']++;
    header("Location: index.php");
    exit;
}

// Handle the "Start Over" action
if (isset($_POST['quit_quiz'])) {
    $_SESSION['quiz_aborted'] = true;
    header("Location: index.php");
    exit;
}

// Reset quiz state without logging out
if (isset($_POST['reset_quiz'])) {
    unset($_SESSION['score']);
    unset($_SESSION['current_index']);
    unset($_SESSION['quiz_questions']);
    unset($_SESSION['category']);
    unset($_SESSION['quiz_aborted']);
    header("Location: index.php");
    exit;
}

$current = $_SESSION['current_index'] ?? 0;
$quiz_questions = $_SESSION['quiz_questions'] ?? [];
$total = count($quiz_questions);

// Determine which view to show
$show_category_selection = !isset($_SESSION['category']) || empty($_SESSION['category']);
$quiz_finished = !$show_category_selection && ($current >= $total || isset($_SESSION['quiz_aborted']));
$show_quiz = !$show_category_selection && !$quiz_finished;

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Quiz Master</title>
<style>
    /* Global Styles */
    * {
        box-sizing: border-box;
    }
    body {
        background-image: url('mahi.jpg'); /* Image of a neon-lit circuit board */
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #ffffff;
        margin: 0;
        padding: 16px 20px;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        overflow-y: auto;
        width: 100%;
    }
    .container {
       background: linear-gradient(
        180deg,
        rgba(126, 20, 191, 0.95),
        rgba(72, 12, 130, 0.92)
    ); /* Semi-transparent dark grey */
         backdrop-filter: blur(18px);

    border: 1px solid rgba(255, 120, 230, 0.35);

    box-shadow: 0 10px 25px rgb(252 1 227);
        
        max-width: 650px;
        width: 100%;
        border-radius: 20px;
        padding: 30px 40px;
        0 10px 25px rgb(231 1 213);

    }

    /* Typography */
    h1 {
        text-align: center;
        font-size: 2.8rem;
        margin-bottom: 10px;
        letter-spacing: 3px;
        color: #ffffff; /* Light cyan */
        text-shadow: 0 0 12px rgba(255, 120, 255, 1), 0 0 28px rgba(180, 60, 255, 1);
    }
    h2 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: 500;
        color: #16ffd6;
        text-shadow: 0 0 12px rgb(255 70 255), 0 0 28px rgb(184 117 226);
    }
    .question {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 20px;
    }
    .question-timer {
        text-align: center;
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 20px;
        color: #1ee7ff;
        text-shadow: 0 0 10px rgba(30, 231, 255, 0.8);
    }

    /* Buttons and Forms */
    form {
        margin-top: 20px;
    }
    
/* ===== LOGIN & LOGOUT BUTTON ===== */
button,
.logout-btn {
    width: 100%;
    padding: 16px 20px;

    border-radius: 30px; /* pill shape */
    border: none;

    font-size: 1.15rem;
    font-weight: 600;
    letter-spacing: 0.5px;

    cursor: pointer;
    color: #ffffff;
    text-align: center;
    text-decoration: none;
    display: block;

    /* Pink → Purple Neon Gradient */
    background: linear-gradient(135deg, #ff23cc, #7300ff);

    /* Neon Glow like image */
    box-shadow: 0 0 20px rgb(196 91 190), 0 0 45px rgba(139, 44, 255, 0.8);

    transition: all 0.3s ease-in-out;
}

/* ===== HOVER EFFECT ===== */
button:hover,
.logout-btn:hover {
    transform: translateY(-2px) scale(1.02);

    box-shadow:
        0 0 30px rgba(255, 90, 217, 1),
        0 0 60px rgba(139, 44, 255, 1);
}

/* ===== ACTIVE (CLICK) EFFECT ===== */
button:active,
.logout-btn:active {
    transform: translateY(0) scale(0.98);
    box-shadow:
        0 0 15px rgba(255, 90, 217, 0.8),
        0 0 30px rgba(139, 44, 255, 0.6);
}


    .options {
    margin-top: 20px;
}

/* Hide radio buttons */
.options input[type="radio"] {
    display: none;
}

/* Option container */
.options label {
    display: block;
    margin: 12px 0;
    padding: 14px 22px;
    border-radius: 14px;
    cursor: pointer;

    /* Dark glassy card – matches background */
    background: rgba(75, 60, 140, 0.85);
    backdrop-filter: blur(6px);

    color: #ffffff;
    font-size: 1.05rem;
    font-weight: 500;

    border: 1px solid rgba(180, 150, 255, 0.25);

    box-shadow:
        inset 0 0 8px rgba(255, 255, 255, 0.05),
        0 8px 20px rgba(120, 80, 220, 0.45);

    transition:
        background 0.25s ease,
        box-shadow 0.25s ease,
        border 0.25s ease;
}

/* Hover – subtle highlight */
.options label:hover {
    background: rgba(100, 75, 180, 0.9);

    box-shadow:
        0 10px 24px rgba(150, 110, 255, 0.55);
}

/* Selected state */
.options input[type="radio"]:checked + label {
    background: linear-gradient(
        135deg,
        #ff6ec7,
        #8f5bff
    );

    color: #ffffff;
    font-weight: 600;

    border-color: rgba(239, 35, 35, 0.35);

    box-shadow:
        0 10px 28px rgba(200, 100, 255, 0.55);
}



    /* Progress Bar */
    /* Progress bar container (track) */
.progress-bar {
    height: 14px;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 30px;

    background: rgba(60, 45, 110, 0.85);

    box-shadow:
        inset 0 0 6px rgba(0, 0, 0, 0.6),
        0 4px 10px rgba(120, 80, 200, 0.35);
}

/* Progress fill */
.progress-bar-inner {
    height: 100%;
    width: 0%;
    border-radius: 20px;

    background: linear-gradient(
        90deg,
        #1ee7ff,
        #00c9ff
    );

    box-shadow:
        0 0 12px rgba(0, 201, 255, 0.75);

    transition: width 0.4s ease;
}


    /* Results and Actions */
    .result {
        text-align: center;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 30px;
    }
    .restart-btn {
    background: linear-gradient(
        135deg,
        #ff7a9e,
        #ff5fcf
    );
    color: #ffffff;

    padding: 16px 20px;
    border-radius: 12px;
    border: none;
    width: 100%;

    font-size: 0.95rem;
    font-weight: 600;
    letter-spacing: 0.3px;

    box-shadow:
        0 6px 16px rgba(255, 95, 207, 0.45),
        inset 0 0 6px rgba(255, 255, 255, 0.2);

    cursor: pointer;
    transition: all 0.25s ease;
}

/* Hover – subtle, professional */
.restart-btn:hover {
    background: linear-gradient(
        135deg,
        #ff8bb0,
        #ff6fe0
    );

    box-shadow:
        0 8px 20px rgba(255, 120, 220, 0.55);
}

/* Active / click */
.restart-btn:active {
    transform: translateY(1px);
    box-shadow:
        0 4px 12px rgba(255, 95, 207, 0.45);
}

    .logout-btn {
        margin-top: 15px;
        
    }
   
    
    .action-buttons-container {
        display: flex;
        gap: 15px;
        margin-top: 25px;
    }
    .action-buttons-container .form-flex {
        flex-grow: 1;
    }

    /* Category Cards */
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }
    .category-card {
       
        padding: 20px;
        border-radius: 16px;
        text-align: center;
        font-size: 1.2rem;
        font-weight: 600;
        color: #ffffff;
        cursor: pointer;
        transition: transform 0.2s ease, background 0.3s ease;
        background: linear-gradient(135deg, #ff4fd8, #8b2cff);
        box-shadow: 0 0 20px rgb(13 4 12 / 90%), 0 0 40px rgb(183 133 237 / 80%);
            transition: all 0.3s ease;

    }
    .category-card:hover {
    background: linear-gradient(
        135deg,
        rgba(140, 90, 255, 0.95),
        rgba(255, 110, 200, 0.95)
    );

    color: #ffffff;

    transform: scale(1.04);

    box-shadow:
        0 10px 24px rgba(160, 100, 255, 0.55),
        0 0 30px rgba(255, 120, 220, 0.45);

    transition: all 0.3s ease;
}

    .category-card.selected {
    background: linear-gradient(
        135deg,
        #ff6ec7,
        #8f5bff
    );

    color: #ffffff;

    border: 2px solid rgba(255, 255, 255, 0.35);

    box-shadow:
        0 12px 28px rgba(200, 100, 255, 0.65),
        inset 0 0 8px rgba(255, 255, 255, 0.12);

    transform: scale(1.04);
}


    /* Responsive */
    @media (max-width: 480px) {
        .container {
            padding: 25px 20px;
        }
        h1 {
            font-size: 2rem;
        }
        .question {
            font-size: 1.2rem;
        }
        .action-buttons-container {
            flex-direction: column;
        }
    }

    .countdown-overlay {
    position: fixed;
    inset: 0;
    
    backdrop-filter: blur(10px);
    z-index: 9999;

    display: flex;
    align-items: center;
    justify-content: center;
}

.countdown-text {
    font-size: 6rem;
    font-weight: 900;
    color: #ffffff;
    text-shadow:
        0 0 20px #ff4fd8,
        0 0 40px #8b2cff,
        0 0 80px #ff23cc;
    animation: pop 1s ease-in-out forwards;
}

@keyframes pop {
    0% {
        transform: scale(0.3);
        opacity: 0;
    }
    60% {
        transform: scale(1.2);
        opacity: 1;
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

</style>
</head>
<body>
    <div class="container">
        <h1>QuizeTopia</h1>

        <?php if ($show_category_selection): ?>
            <h2>Select a Category to Start</h2>
            <form method="POST" action="index.php" id="categoryForm">
                <input type="hidden" name="category" id="selectedCategory">
                <input type="hidden" name="start" value="1">
                
                <div class="category-grid">
                    <?php foreach (array_keys($all_questions) as $cat): ?>
                        <div class="category-card" data-value="<?= htmlspecialchars($cat) ?>">
                            <?= ucfirst($cat) ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div id="startBtnWrapper" style="margin-top: 30px; display: none;">
                    <button type="submit">Start Quiz</button>
                </div>

                <div id="countdown" class="countdown-overlay" style="display:none;">
                <div class="countdown-text" id="countText">3</div>
        </div>
            </form>
            <a href="logout.php" class="logout-btn">Logout</a>
            
            <script>
                const cards = document.querySelectorAll('.category-card');
                const input = document.getElementById('selectedCategory');
                const startBtn = document.getElementById('startBtnWrapper');

                cards.forEach(card => {
                    card.addEventListener('click', () => {
                        cards.forEach(c => c.classList.remove('selected'));
                        card.classList.add('selected');
                        input.value = card.dataset.value;
                        startBtn.style.display = 'block';
                    });
                });
                
                document.addEventListener("DOMContentLoaded", () => {

    const form = document.getElementById("categoryForm");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const overlay = document.getElementById("countdown");
        const text = document.getElementById("countText");

        let count = 3;
        overlay.style.display = "flex";
        text.textContent = count;

        const timer = setInterval(() => {
            count--;

            if (count > 0) {
                text.textContent = count;
                text.style.animation = "none";
                void text.offsetWidth; // reset animation
                text.style.animation = "pop 1s ease-in-out forwards";
            } else if (count === 0) {
                text.textContent = "GO!";
                text.style.animation = "none";
                void text.offsetWidth;
                text.style.animation = "pop 1s ease-in-out forwards";
            } else {
                clearInterval(timer);
                form.submit(); // continue quiz normally
            }
        }, 1000);
    });

});
            </script>

        <?php elseif ($show_quiz): ?>
            <h2><?= ucfirst($_SESSION['category']) ?> Quiz</h2>
            <div class="progress-bar" aria-label="Quiz progress">
                <div class="progress-bar-inner" style="width: <?= intval(($current / $total) * 100) ?>%;"></div>
            </div>
            <div class="question-timer">
                ⏰ Time Left: <span id="questionTimeLeft">30</span>s
            </div>
            
            <div class="action-buttons-container">
                <form class="form-flex" method="POST" action="index.php" aria-live="polite" aria-atomic="true" id="quizForm">
                    <p class="question">Question <?= $current + 1 ?> of <?= $total ?>: <br><strong><?= htmlspecialchars($quiz_questions[$current]['question']) ?></strong></p>
                    <div class="options">
                        <?php foreach ($quiz_questions[$current]['options'] as $idx => $option): ?>
                            <input type="radio" id="opt<?= $idx ?>" name="answer" value="<?= htmlspecialchars($option) ?>" required />
                            <label for="opt<?= $idx ?>"><?= htmlspecialchars($option) ?></label>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit">Save & Next</button>
                </form>
                <form class="form-flex" method="POST" action="index.php">
                    <input type="hidden" name="quit_quiz" value="1">
                    <button type="submit" class="restart-btn">Start Over</button>
                </form>
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>

            <script>
                // Per-question timer
                let timeLeft = 30;
                const timerElement = document.getElementById('questionTimeLeft');
                const quizForm = document.getElementById('quizForm');
                const radios = quizForm.querySelectorAll('input[type="radio"]');

                const countdown = setInterval(() => {
                    timeLeft--;
                    timerElement.textContent = timeLeft;

                    if (timeLeft <= 10) {
                        timerElement.style.color = '#ff4fd8'; // Change color when low
                    }

                    if (timeLeft <= 0) {
                        clearInterval(countdown);
                        // Remove required to allow submission without selection
                        radios.forEach(radio => radio.required = false);
                        quizForm.submit();
                    }
                }, 1000);
            </script>

        <?php else: ?>
            <div class="result">
                <?php 
                if (!isset($_SESSION['quiz_aborted'])) {
                    $_SESSION['total_time'] = time() - $_SESSION['quiz_start_time'];
                    // Insert result into database
                    $stmt = $conn->prepare("INSERT INTO quiz_results (user_id, username, category, score, total_questions, time_taken) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("issiii", $_SESSION['user_id'], $_SESSION['username'], $_SESSION['category'], $_SESSION['score'], $total, $_SESSION['total_time']);
                    $stmt->execute();
                    $stmt->close();
                }
                ?>
                <?php if(isset($_SESSION['quiz_aborted'])): ?>
                    <p>You quit the <?= ucfirst($_SESSION['category']) ?> quiz early.</p>
                <?php else: ?>
                    <p>🎉 You completed the <?= ucfirst($_SESSION['category']) ?> quiz!</p>
                    <p>Thank you, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong></p>
                <?php endif; ?>
                Your final score: <strong><?= $_SESSION['score'] ?> / <?= $total ?></strong><br>
                
                Time taken: <strong><?= isset($_SESSION['total_time']) ? gmdate("i:s", $_SESSION['total_time']) : 'N/A' ?></strong>
                 <?php if(!isset($_SESSION['quiz_aborted'])): ?>
                <a href="certificate.php" class="certificate-btn" style="display: inline-block; background-color: #f601de;
    color: #291818; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin: 10px 0;">Download Certificate</a>
            <?php endif; ?>
            </div>
            <form method="POST" action="index.php">
                <input type="hidden" name="reset_quiz" value="1">
                <button type="submit" class="restart-btn">Restart Quiz</button>
            </form>
            <a href="logout.php" class="logout-btn">Logout</a>
        <?php endif; ?>
    </div>
</body>
</html>