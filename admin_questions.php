<?php
session_start();
include 'db.php';

// Redirect non-admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_and_signup.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Admin Panel | Question Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7f9; /* Light, professional background */
        }
        .container {
            max-width: 1300px;
        }
        /* Custom styles for the scrollbar on the questions list */
        .questions-list::-webkit-scrollbar {
            width: 8px;
        }
        .questions-list::-webkit-scrollbar-track {
            background: #e0e7ff; /* Light blue track */
            border-radius: 10px;
        }
        .questions-list::-webkit-scrollbar-thumb {
            background-color: #6366f1; /* Indigo thumb */
            border-radius: 10px;
            border: 2px solid #f4f7f9;
        }

        /* Custom styles for the animated buttons and cards */
        .btn-hover-transform {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-hover-transform:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
        }
        
        /* New UI: Sidebar for Categories */
        #categories-sidebar {
            min-width: 250px;
            max-width: 250px;
            background-color: #ffffff; /* White sidebar */
            border-right: 1px solid #e5e7eb;
        }
    </style>
</head>
<body class="min-h-screen flex">

    <div id="categories-sidebar" class="p-6 shadow-xl z-10">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3 border-indigo-100">Categories</h2>
        <div id="category-buttons" class="flex flex-col gap-3">
            </div>
    </div>

    <div class="flex-grow p-8">
        <header class="mb-8 border-b pb-4 border-gray-200">
            <h1 class="text-3xl font-bold text-indigo-700">Admin Dashboard</h1>
            <div class="flex space-x-4 mt-4">
                <button id="questions-tab" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Questions</button>
                <button id="results-tab" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg">User Results</button>
            </div>
        </header>

        <div id="questions-section" class="flex flex-col gap-6">
            <div class="flex items-center justify-between mb-4 bg-white p-4 rounded-lg shadow-md">
                <h2 id="category-title" class="text-2xl font-semibold text-gray-700">Select a Category</h2>
                <button id="add-question-btn" class="hidden flex items-center space-x-2 px-5 py-2 text-base font-semibold text-white bg-green-500 rounded-lg shadow-lg hover:bg-green-600 transition-colors duration-200 btn-hover-transform">
                    <i class="fa-solid fa-plus"></i>
                    <span>Add New Question</span>
                </button>
            </div>
            
            <div id="questions-list" class="questions-list space-y-5 max-h-[70vh] overflow-y-auto pr-3">
                <p class="text-center text-gray-500 p-10">Select a category from the sidebar to view and manage questions.</p>
            </div>
        </div>

        <div id="results-section" class="flex flex-col gap-6 hidden">
            <h2 class="text-2xl font-semibold text-gray-700">User Quiz Results</h2>
            <div id="results-list" class="max-h-[70vh] overflow-y-auto pr-3">
                <?php
                $results_query = "SELECT qr.username, u.email, qr.category, qr.score, qr.total_questions, qr.time_taken, qr.completed_at FROM quiz_results qr JOIN users u ON qr.user_id = u.id ORDER BY qr.completed_at DESC";
                $results_result = $conn->query($results_query);
                $results_html = '';
                if ($results_result->num_rows > 0) {
                    $results_html .= '<table class="min-w-full bg-white shadow-md rounded-lg">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">UserName</th>
                                <th class="px-4 py-2 text-left">Email Id</th>
                                <th class="px-4 py-2 text-left">Category</th>
                                <th class="px-4 py-2 text-left">Score</th>
                                <th class="px-4 py-2 text-left">Time</th>
                                <th class="px-4 py-2 text-left">Completed At</th>
                            </tr>
                        </thead>
                        <tbody>';
                    while ($row = $results_result->fetch_assoc()) {
                        $time_formatted = gmdate("i:s", $row['time_taken']);
                        $results_html .= '<tr class="border-t">
                                <td class="px-4 py-2">' . htmlspecialchars($row['username']) . '</td>
                                <td class="px-4 py-2">' . htmlspecialchars($row['email']) . '</td>
                                <td class="px-4 py-2">' . htmlspecialchars($row['category']) . '</td>
                                <td class="px-4 py-2">' . $row['score'] . ' / ' . $row['total_questions'] . '</td>
                                <td class="px-4 py-2">' . $time_formatted . '</td>
                                <td class="px-4 py-2">' . $row['completed_at'] . '</td>
                            </tr>';
                    }
                    $results_html .= '</tbody></table>';
                    echo $results_html;
                } else {
                    echo "<p class='text-center text-gray-500 p-10'>No results found.</p>";
                }
                ?>
            </div>
        </div>

    </div>

    <div id="add-question-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white p-8 rounded-xl shadow-2xl max-w-lg w-full transform transition-all duration-300 scale-95 md:scale-100">
            <div class="flex justify-between items-center mb-6 border-b pb-3">
                <h3 class="text-2xl font-bold text-gray-800">Add New Question</h3>
                <button id="close-modal-btn" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>
            <form id="add-question-form" class="space-y-4">
                <div>
                    <label for="new-question" class="block text-sm font-medium text-gray-700">Question Text</label>
                    <textarea id="new-question" rows="2" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Options</label>
                    <input type="text" id="option-a" placeholder="Option A" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    <input type="text" id="option-b" placeholder="Option B" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    <input type="text" id="option-c" placeholder="Option C" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    <input type="text" id="option-d" placeholder="Option D" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                </div>
                <div>
                    <label for="new-answer" class="block text-sm font-medium text-gray-700">Correct Answer (Must match one of the options exactly)</label>
                    <input type="text" id="new-answer" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 px-3 py-2">
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" id="cancel-form-btn" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors duration-200 btn-hover-transform">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg shadow hover:bg-indigo-700 transition-colors duration-200 btn-hover-transform">
                        Add Question
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="edit-question-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm transition-opacity duration-300">
        <div class="bg-white p-8 rounded-xl shadow-2xl max-w-lg w-full transform transition-all duration-300 scale-95 md:scale-100">
            <div class="flex justify-between items-center mb-6 border-b pb-3">
                <h3 class="text-2xl font-bold text-gray-800">Edit Question</h3>
                <button id="close-edit-modal-btn" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fa-solid fa-xmark text-2xl"></i>
                </button>
            </div>
            <form id="edit-question-form" class="space-y-4">
                <input type="hidden" id="edit-question-index">
                <div>
                    <label for="edit-question" class="block text-sm font-medium text-gray-700">Question Text</label>
                    <textarea id="edit-question" rows="2" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Options</label>
                    <input type="text" id="edit-option-a" placeholder="Option A" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    <input type="text" id="edit-option-b" placeholder="Option B" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    <input type="text" id="edit-option-c" placeholder="Option C" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    <input type="text" id="edit-option-d" placeholder="Option D" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                </div>
                <div>
                    <label for="edit-answer" class="block text-sm font-medium text-gray-700">Correct Answer (Must match one of the options exactly)</label>
                    <input type="text" id="edit-answer" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 px-3 py-2">
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" id="cancel-edit-form-btn" class="px-5 py-2 text-sm font-semibold text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300 transition-colors duration-200 btn-hover-transform">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 text-sm font-semibold text-white bg-purple-600 rounded-lg shadow hover:bg-purple-700 transition-colors duration-200 btn-hover-transform">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>


    <div id="message-box-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm">
        <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full">
            <div class="flex flex-col items-center text-center space-y-4">
                <i class="fa-solid fa-circle-exclamation text-4xl text-yellow-500"></i>
                <h4 id="message-box-text" class="text-lg font-semibold text-gray-800"></h4>
                <button id="message-box-ok-btn" class="px-6 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg shadow hover:bg-indigo-700 transition-colors btn-hover-transform">OK</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Tab elements
            const questionsTab = document.getElementById('questions-tab');
            const resultsTab = document.getElementById('results-tab');
            const questionsSection = document.getElementById('questions-section');
            const resultsSection = document.getElementById('results-section');
            const categoriesSidebar = document.getElementById('categories-sidebar');

            // Tab switching
            questionsTab.addEventListener('click', () => {
                questionsSection.classList.remove('hidden');
                resultsSection.classList.add('hidden');
                categoriesSidebar.style.display = 'block';
                questionsTab.classList.add('bg-indigo-600', 'text-white');
                questionsTab.classList.remove('bg-gray-200', 'text-gray-700');
                resultsTab.classList.add('bg-gray-200', 'text-gray-700');
                resultsTab.classList.remove('bg-indigo-600', 'text-white');
            });

            resultsTab.addEventListener('click', () => {
                resultsSection.classList.remove('hidden');
                questionsSection.classList.add('hidden');
                categoriesSidebar.style.display = 'none';
                resultsTab.classList.add('bg-indigo-600', 'text-white');
                resultsTab.classList.remove('bg-gray-200', 'text-gray-700');
                questionsTab.classList.add('bg-gray-200', 'text-gray-700');
                questionsTab.classList.remove('bg-indigo-600', 'text-white');
            });

            const categoryButtonsContainer = document.getElementById('category-buttons');
            const questionsList = document.getElementById('questions-list');
            const categoryTitle = document.getElementById('category-title');
            const addQuestionBtn = document.getElementById('add-question-btn');
            
            // Add Modal elements
            const addModal = document.getElementById('add-question-modal');
            const closeModalBtn = document.getElementById('close-modal-btn');
            const cancelFormBtn = document.getElementById('cancel-form-btn');
            const addQuestionForm = document.getElementById('add-question-form');
            const questionInput = document.getElementById('new-question');
            const optionAInput = document.getElementById('option-a');
            const optionBInput = document.getElementById('option-b');
            const optionCInput = document.getElementById('option-c');
            const optionDInput = document.getElementById('option-d');
            const answerInput = document.getElementById('new-answer');

            // Edit Modal elements
            const editModal = document.getElementById('edit-question-modal');
            const closeEditModalBtn = document.getElementById('close-edit-modal-btn');
            const cancelEditFormBtn = document.getElementById('cancel-edit-form-btn');
            const editQuestionForm = document.getElementById('edit-question-form');
            const editQuestionInput = document.getElementById('edit-question');
            const editOptionAInput = document.getElementById('edit-option-a');
            const editOptionBInput = document.getElementById('edit-option-b');
            const editOptionCInput = document.getElementById('edit-option-c');
            const editOptionDInput = document.getElementById('edit-option-d');
            const editAnswerInput = document.getElementById('edit-answer');
            const editQuestionIndex = document.getElementById('edit-question-index');

            // Message Box elements
            const messageBoxModal = document.getElementById('message-box-modal');
            const messageBoxText = document.getElementById('message-box-text');
            const messageBoxOkBtn = document.getElementById('message-box-ok-btn');

            let currentCategory = null;

            // Sample quiz data (kept from your original code)
            const quizData = {
                "c++": [
                {
                    "question": "What is the correct file extension for C++ source files?",
                    "options": [".cpp", ".cxx", ".cc", ".c++"],
                    "answer": ".cpp"
                },
                {
                    "question": "Which operator is used to allocate memory dynamically in C++?",
                    "options": ["malloc", "new", "alloc", "calloc"],
                    "answer": "new"
                },
                {
                    "question": "What is the default access specifier for class members in C++?",
                    "options": ["public", "protected", "private", "none"],
                    "answer": "private"
                },
                {
                    "question": "Which concept allows the use of the same function name with different parameters?",
                    "options": ["Inheritance", "Encapsulation", "Polymorphism", "Overloading"],
                    "answer": "Overloading"
                },
                {
                    "question": "Which of the following is a correct comment in C++?",
                    "options": ["# comment", "// comment", "**", "/* comment */"],
                    "answer": "// comment"
                },
                {
                    "question": "Which of these is not a type of constructor in C++?",
                    "options": ["Default", "Parameterized", "Copy", "Super"],
                    "answer": "Super"
                },
                {
                    "question": "Which header file is required to use 'cout' in C++?",
                    "options": ["iostream", "stdio.h", "conio.h", "stdlib.h"],
                    "answer": "iostream"
                },
                {
                    "question": "How many parameters does the main function in C++ have?",
                    "options": ["0", "1", "2", "3"],
                    "answer": "2"
                },
                {
                    "question": "What does STL stand for in C++?",
                    "options": ["Standard Template Library", "Standard Type Library", "System Template Library", "Simple Template Library"],
                    "answer": "Standard Template Library"
                },
                {
                    "question": "Which keyword is used to define a constant in C++?",
                    "options": ["const", "constant", "#define", "final"],
                    "answer": "const"
                }
            ],
                "java": [
                {
                    "question": "Which keyword is used to inherit a class in Java?",
                    "options": ["this", "super", "extends", "implements"],
                    "answer": "extends"
                },
                {
                    "question": "Java is a ___ language.",
                    "options": ["procedural", "object-oriented", "scripting", "markup"],
                    "answer": "object-oriented"
                },
                {
                    "question": "What is the extension of Java bytecode files?",
                    "options": [".java", ".class", ".js", ".jv"],
                    "answer": ".class"
                },
                {
                    "question": "Which of the following is not a Java primitive type?",
                    "options": ["int", "float", "boolean", "string"],
                    "answer": "string"
                },
                {
                    "question": "What is used to run Java bytecode?",
                    "options": ["JVM", "JRE", "JDK", "Compiler"],
                    "answer": "JVM"
                },
                {
                    "question": "Which of the following is used to handle exceptions in Java?",
                    "options": ["try-catch", "catch-try", "if-else", "throw-catch"],
                    "answer": "try-catch"
                },
                {
                    "question": "Which company developed Java?",
                    "options": ["Microsoft", "Sun Microsystems", "Apple", "Google"],
                    "answer": "Sun Microsystems"
                },
                {
                    "question": "Which keyword is used to create objects in Java?",
                    "options": ["class", "new", "create", "object"],
                    "answer": "new"
                },
                {
                    "question": "Which of the following is not a Java feature?",
                    "options": ["Platform Independent", "Object-Oriented", "Memory Management", "Multiple Inheritance"],
                    "answer": "Multiple Inheritance"
                },
                {
                    "question": "What is the entry point of a Java program?",
                    "options": ["main", "start", "begin", "run"],
                    "answer": "main"
                }
            ],
                "php": [
                {
                    "question": "Which PHP superglobal is used to collect data from a form?",
                    "options": ["$_POST", "$_GET", "$_REQUEST", "$_FORM"],
                    "answer": "$_POST"
                },
                {
                    "question": "Which function is used to convert a PHP array to a JSON string?",
                    "options": ["json_decode()", "json_encode()", "array_to_json()", "convert_json()"],
                    "answer": "json_encode()"
                },
                {
                    "question": "Which function is used to count the number of elements in a PHP array?",
                    "options": ["size()", "count()", "length()", "elements()"],
                    "answer": "count()"
                },
                {
                    "question": "What does `.` operator do in PHP?",
                    "options": ["Concatenates strings", "Adds numbers", "Divides numbers", "Assigns a value"],
                    "answer": "Concatenates strings"
                },
                {
                    "question": "Which function is used to output text in PHP?",
                    "options": ["print()", "echo()", "Both of the above", "None of the above"],
                    "answer": "Both of the above"
                },
                {
                    "question": "How do you declare a variable in PHP?",
                    "options": ["var", "let", "$", "const"],
                    "answer": "$"
                },
                {
                    "question": "Which symbol is used for a single-line comment in PHP?",
                    "options": ["//", "#", "/* */", "--"],
                    "answer": "//"
                },
                {
                    "question": "What is the purpose of the `isset()` function in PHP?",
                    "options": ["To check if a variable has a value", "To check if a variable is set and not null", "To check if a variable is empty", "To check if a variable is a string"],
                    "answer": "To check if a variable is set and not null"
                },
                {
                    "question": "Which loop is guaranteed to execute at least once?",
                    "options": ["for", "while", "do-while", "foreach"],
                    "answer": "do-while"
                },
                {
                    "question": "How do you define a constant in PHP?",
                    "options": ["define()", "const", "Both of the above", "None of the above"],
                    "answer": "Both of the above"
                }
            ],
                "javascript": [
                {
                    "question": "Which keyword is used to declare a variable with block scope?",
                    "options": ["var", "let", "const", "local"],
                    "answer": "let"
                },
                {
                    "question": "What is the purpose of the `async` and `await` keywords?",
                    "options": ["To loop through arrays", "To handle synchronous code", "To work with promises in a more readable way", "To define a new variable"],
                    "answer": "To work with promises in a more readable way"
                },
                {
                    "question": "What does JSON stand for?",
                    "options": ["Java Script Object Notation", "JavaScript Object Naming", "JavaScript Object Notation", "Java Sequential Object Notation"],
                    "answer": "JavaScript Object Notation"
                },
                {
                    "question": "Which method is used to add an element to the end of an array?",
                    "options": ["pop()", "shift()", "unshift()", "push()"],
                    "answer": "push()"
                },
                {
                    "question": "How do you write a function in JavaScript?",
                    "options": ["function = myFunction()", "function:myFunction()", "function myFunction()", "new function myFunction()"],
                    "answer": "function myFunction()"
                },
                {
                    "question": "Which built-in method adds and/or removes elements from an array?",
                    "options": ["slice()", "splice()", "push()", "shift()"],
                    "answer": "splice()"
                },
                {
                    "question": "What is the `typeof` operator used for?",
                    "options": ["To check the data type of a variable", "To check if a variable is defined", "To check the value of a variable", "To check if a variable is null"],
                    "answer": "To check the data type of a variable"
                },
                {
                    
                    "question": "In JavaScript, which method would you use to add an element to the beginning of an array?",
                    "options": ["push()", "pop()", "shift()", "unshift()"],
                    "answer": "unshift()"

                },
                {
                    "question": "Which of the following describes the primary function of the `const` keyword in JavaScript?",
                    "options": ["It creates a variable that can't be reassigned to a new value.",
                                    "It declares a variable whose value is an integer.",
                                    "It defines a variable that can be changed only within a specific function.",
                                    "It makes a variable's value completely immutable, including the contents of objects and arrays."],
                    "answer": "It creates a variable that can't be reassigned to a new value."
                },
                {
                    "question": "What is the correct way to select an element by its ID in the DOM?",
                    "options": ["document.getElementByClass('id')", "document.getElementById('id')", "document.querySelector('#id')", "Both B and C"],
                    "answer": "Both B and C"
                }
            ],
                "python": [
                {
                    "question": "Which of the following is not a standard Python data type?",
                    "options": ["int", "float", "double", "complex"],
                    "answer": "double"
                },
                {
                    "question": "Which keyword is used to create a class in Python?",
                    "options": ["class", "def", "object", "type"],
                    "answer": "class"
                },
                {
                    "question": "What is the correct way to comment out multiple lines in Python?",
                    "options": ["#", "/* */", "''' ''', \"\"\" \"\"\"", "//"],
                    "answer": "''' ''', \"\"\" \"\"\""
                },
                {
                    "question": "Which of these is a Python data structure that is ordered and mutable?",
                    "options": ["Tuple", "Set", "Dictionary", "List"],
                    "answer": "List"
                },
                {
                    "question": "What is the purpose of the `pass` statement?",
                    "options": ["To exit a loop", "To skip a line of code", "As a placeholder for a block of code", "To pass arguments to a function"],
                    "answer": "As a placeholder for a block of code"
                },
                {
                    "question": "Which of these is the correct way to declare a function?",
                    "options": ["function my_function():", "def my_function()", "my_function():", "def my_function():"],
                    "answer": "def my_function():"
                },
                {
                    "question": "What is the name of Python's built-in container for key-value pairs?",
                    "options": ["List", "Tuple", "Dictionary", "Set"],
                    "answer": "Dictionary"
                },
                {
                    "question": "Which of these is used for a single-line comment?",
                    "options": ["//", "#", "'''", "--"],
                    "answer": "#"
                },
                {
                    "question": "What is the output of `print(2 ** 3)`?",
                    "options": ["5", "6", "8", "9"],
                    "answer": "8"
                },
                {
                    "question": "Which of the following is a mutable data type?",
                    "options": ["Tuple", "String", "List", "Integer"],
                    "answer": "List"
                }
            ],
                "MySql": [
                {
                    "question": "Which SQL command is used to retrieve data from a database?",
                    "options": ["UPDATE", "DELETE", "SELECT", "INSERT"],
                    "answer": "SELECT"
                },
                {
                    "question": "Which SQL keyword is used to filter data based on a condition?",
                    "options": ["GET", "WHERE", "FILTER", "SEARCH"],
                    "answer": "WHERE"
                },
                {
                    "question": "Which data type is used to store a large amount of text in MySQL?",
                    "options": ["VARCHAR", "INT", "TEXT", "DATE"],
                    "answer": "TEXT"
                },
                {
                    "question": "Which clause is used to sort the result set in ascending or descending order?",
                    "options": ["SORT BY", "ORDER BY", "ARRANGE BY", "GROUP BY"],
                    "answer": "ORDER BY"
                },
                {
                    "question": "Which command is used to change the structure of a table?",
                    "options": ["MODIFY TABLE", "CHANGE TABLE", "ALTER TABLE", "UPDATE TABLE"],
                    "answer": "ALTER TABLE"
                },
                {
                    "question": "Which command is used to add a new record to a table?",
                    "options": ["ADD RECORD", "INSERT INTO", "CREATE RECORD", "ADD ROW"],
                    "answer": "INSERT INTO"
                },
                {
                    "question": "Which clause is used to count the number of rows in a table?",
                    "options": ["SUM()", "COUNT()", "AVG()", "TOTAL()"],
                    "answer": "COUNT()"
                },
                {
                    "question": "Which keyword is used to create a new table in a database?",
                    "options": ["ADD TABLE", "INSERT TABLE", "NEW TABLE", "CREATE TABLE"],
                    "answer": "CREATE TABLE"
                },
                {
                    "question": "What does the `LIKE` operator do?",
                    "options": ["Searches for a specified pattern in a column", "Compares two values", "Checks for equality", "Adds two values"],
                    "answer": "Searches for a specified pattern in a column"
                },
                {
                    "question": "Which of the following is the primary key constraint?",
                    "options": ["UNIQUE", "NOT NULL", "PRIMARY KEY", "FOREIGN KEY"],
                    "answer": "PRIMARY KEY"
                }
            ],
                "history": [
                {
                    "question": "When did World War II begin?",
                    "options": ["1914", "1939", "1945", "1929"],
                    "answer": "1939"
                },
                {
                    "question": "Who was the first emperor of Rome?",
                    "options": ["Julius Caesar", "Augustus", "Nero", "Constantine"],
                    "answer": "Augustus"
                },
                {
                    "question": "What ancient civilization built the pyramids of Giza?",
                    "options": ["Roman", "Greek", "Egyptian", "Mayan"],
                    "answer": "Egyptian"
                },
                {
                    "question": "In which year did the Berlin Wall fall?",
                    "options": ["1985", "1989", "1991", "1993"],
                    "answer": "1989"
                },
                {
                    "question": "The Magna Carta was signed in which year?",
                    "options": ["1066", "1215", "1492", "1776"],
                    "answer": "1215"
                },
                {
                    "question": "Who was the primary author of the U.S. Declaration of Independence?",
                    "options": ["George Washington", "Thomas Jefferson", "Benjamin Franklin", "John Adams"],
                    "answer": "Thomas Jefferson"
                },
                {
                    "question": "The Ottoman Empire was a vast empire that lasted for over 600 years. What city was its capital for most of its history?",
                    "options": ["Constantinople", "Cairo", "Baghdad", "Damascus"],
                    "answer": "Constantinople"
                },
                {
                    "question": "Who was the first president of the United States?",
                    "options": ["Thomas Jefferson", "Abraham Lincoln", "George Washington", "John Adams"],
                    "answer": "George Washington"
                },
                {
                    "question": "Which country did the UK fight in the War of 1812?",
                    "options": ["France", "United States", "Spain", "Russia"],
                    "answer": "United States"
                },
                {
                    "question": "The French Revolution began in which year?",
                    "options": ["1789", "1776", "1812", "1917"],
                    "answer": "1789"
                }
            ],
                "general": [
                {
                    "question": "What is the capital of Australia?",
                    "options": ["Sydney", "Melbourne", "Canberra", "Brisbane"],
                    "answer": "Canberra"
                },
                {
                    "question": "What is the largest ocean on Earth?",
                    "options": ["Atlantic Ocean", "Indian Ocean", "Arctic Ocean", "Pacific Ocean"],
                    "answer": "Pacific Ocean"
                },
                {
                    "question": "How many planets are in our solar system?",
                    "options": ["7", "8", "9", "10"],
                    "answer": "8"
                },
                {
                    "question": "What is the chemical symbol for gold?",
                    "options": ["Au", "Ag", "Fe", "Cu"],
                    "answer": "Au"
                },
                {
                    "question": "Who painted the Mona Lisa?",
                    "options": ["Vincent van Gogh", "Leonardo da Vinci", "Pablo Picasso", "Claude Monet"],
                    "answer": "Leonardo da Vinci"
                },
                {
                    "question": "What is the highest mountain in the world?",
                    "options": ["K2", "Mount Everest", "Mount Kilimanjaro", "Mount Fuji"],
                    "answer": "Mount Everest"
                },
                {
                    "question": "What is the fastest land animal?",
                    "options": ["Lion", "Cheetah", "Gazelle", "Horse"],
                    "answer": "Cheetah"
                },
                {
                    "question": "What is the largest organ in the human body?",
                    "options": ["Heart", "Liver", "Skin", "Lungs"],
                    "answer": "Skin"
                },
                {
                    "question": "What is the smallest country in the world?",
                    "options": ["Monaco", "Nauru", "Vatican City", "San Marino"],
                    "answer": "Vatican City"
                },
                {
                    "question": "Which planet is known as the 'Red Planet'?",
                    "options": ["Jupiter", "Mars", "Venus", "Saturn"],
                    "answer": "Mars"
                }
            ]
            };
            
            // --- CORE FUNCTIONS ---

            // Show custom message box
            const showMessageBox = (message) => {
                messageBoxText.textContent = message;
                messageBoxModal.classList.remove('hidden');
            };

            // Hide custom message box
            const hideMessageBox = () => {
                messageBoxModal.classList.add('hidden');
            };

            // Modal utility functions
            const openAddModal = () => {
                addModal.classList.remove('hidden');
            };

            const closeAddModal = () => {
                addModal.classList.add('hidden');
                addQuestionForm.reset();
            };

            const openEditModal = () => {
                editModal.classList.remove('hidden');
            };
            
            const closeEditModal = () => {
                editModal.classList.add('hidden');
                editQuestionForm.reset();
            };

            // Function to render category buttons
            const renderCategoryButtons = () => {
                categoryButtonsContainer.innerHTML = '';
                Object.keys(quizData).forEach(category => {
                    // Title Case formatting
                    const buttonText = category.replace(/-/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                    const button = document.createElement('button');
                    button.textContent = buttonText;
                    button.className = `w-full text-left px-4 py-3 rounded-lg font-semibold transition-all duration-200 
                                        ${currentCategory === category ? 'bg-indigo-600 text-white shadow-lg hover:bg-indigo-700' : 'bg-white text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 border border-gray-200'}`;
                    button.addEventListener('click', () => {
                        currentCategory = category;
                        renderCategoryButtons();
                        renderQuestions(category);
                        addQuestionBtn.classList.remove('hidden');
                    });
                    categoryButtonsContainer.appendChild(button);
                });
            };

            // Function to render questions for a selected category
            const renderQuestions = (category) => {
                const categoryText = category.replace(/-/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                categoryTitle.textContent = `${categoryText} (${quizData[category] ? quizData[category].length : 0} Questions)`;
                questionsList.innerHTML = '';

                if (quizData[category] && quizData[category].length > 0) {
                    quizData[category].forEach((question, index) => {
                        const optionsHtml = question.options.map(option => `<li class="text-sm text-gray-600 p-2 rounded-md bg-indigo-50 border border-indigo-100">${option}</li>`).join('');
                        const questionHtml = `
                            <div class="relative bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-200 border-l-4 border-indigo-500">
                                <h4 class="text-lg font-bold text-gray-800 mb-3">${index + 1}. ${question.question}</h4>
                                <div class="space-y-2 mb-4">
                                    <p class="text-sm font-semibold text-gray-700 mb-1">Options:</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        ${optionsHtml}
                                    </div>
                                </div>
                                <p class="text-sm font-medium text-gray-700 p-2 bg-green-50 rounded-md border border-green-100">
                                    <span class="font-bold text-green-700">Correct Answer:</span> ${question.answer}
                                </p>
                                
                                <div class="absolute top-3 right-3 flex space-x-2">
                                    <button class="edit-btn text-purple-600 hover:text-purple-800 transition-colors btn-hover-transform p-1 rounded-full bg-purple-100/70" data-index="${index}" title="Edit Question">
                                        <i class="fa-solid fa-pen text-base"></i>
                                    </button>
                                    <button class="delete-btn text-red-600 hover:text-red-800 transition-colors btn-hover-transform p-1 rounded-full bg-red-100/70" data-index="${index}" title="Delete Question">
                                        <i class="fa-solid fa-trash-can text-base"></i>
                                    </button>
                                </div>
                            </div>
                        `;
                        questionsList.insertAdjacentHTML('beforeend', questionHtml);
                    });
                } else {
                    questionsList.innerHTML = `<p class="text-center text-gray-500 p-10 bg-white rounded-lg shadow-md border border-dashed border-gray-300">No questions found for this category. Click 'Add New Question' to create one!</p>`;
                }
                
                // Attach event listeners to all action buttons
                document.querySelectorAll('.delete-btn').forEach(button => {
                    button.addEventListener('click', (e) => {
                        const index = e.currentTarget.dataset.index;
                        deleteQuestion(currentCategory, index);
                    });
                });

                document.querySelectorAll('.edit-btn').forEach(button => {
                    button.addEventListener('click', (e) => {
                        const index = parseInt(e.currentTarget.dataset.index);
                        populateEditModal(currentCategory, index);
                    });
                });
            };

            // Function to delete a question from the quiz data
            const deleteQuestion = (category, index) => {
                if (confirm(`Are you sure you want to delete question #${parseInt(index) + 1} from the ${category} category?`)) {
                    quizData[category].splice(index, 1);
                    renderQuestions(category);
                    showMessageBox("Question successfully deleted! 🗑️");
                }
            };
            
            // Function to populate the Edit Modal
            const populateEditModal = (category, index) => {
                const questionToEdit = quizData[category][index];
                
                editQuestionIndex.value = index; // Store the index for submission
                editQuestionInput.value = questionToEdit.question;
                editOptionAInput.value = questionToEdit.options[0];
                editOptionBInput.value = questionToEdit.options[1];
                editOptionCInput.value = questionToEdit.options[2];
                editOptionDInput.value = questionToEdit.options[3];
                editAnswerInput.value = questionToEdit.answer;

                openEditModal();
            }

            // --- EVENT LISTENERS ---

            messageBoxOkBtn.addEventListener('click', hideMessageBox);

            // Add Modal listeners
            addQuestionBtn.addEventListener('click', openAddModal);
            closeModalBtn.addEventListener('click', closeAddModal);
            cancelFormBtn.addEventListener('click', closeAddModal);

            // Edit Modal listeners
            closeEditModalBtn.addEventListener('click', closeEditModal);
            cancelEditFormBtn.addEventListener('click', closeEditModal);


            // Listener for Add form submission
            addQuestionForm.addEventListener('submit', (e) => {
                e.preventDefault();

                const newQuestion = {
                    question: questionInput.value.trim(),
                    options: [
                        optionAInput.value.trim(),
                        optionBInput.value.trim(),
                        optionCInput.value.trim(),
                        optionDInput.value.trim()
                    ],
                    answer: answerInput.value.trim()
                };
                
                // Simple validation to ensure the answer is one of the options (case-sensitive for simplicity)
                if (!newQuestion.options.includes(newQuestion.answer)) {
                    showMessageBox("Error: The correct answer must be one of the provided options exactly.");
                    return;
                }

                if (currentCategory) {
                    quizData[currentCategory].push(newQuestion);
                    renderQuestions(currentCategory);
                    closeAddModal();
                    showMessageBox("New question successfully added! ✨");
                }
            });

            // Listener for Edit form submission
            editQuestionForm.addEventListener('submit', (e) => {
                e.preventDefault();

                const index = parseInt(editQuestionIndex.value);
                
                const updatedQuestion = {
                    question: editQuestionInput.value.trim(),
                    options: [
                        editOptionAInput.value.trim(),
                        editOptionBInput.value.trim(),
                        editOptionCInput.value.trim(),
                        editOptionDInput.value.trim()
                    ],
                    answer: editAnswerInput.value.trim()
                };
                
                // Simple validation to ensure the answer is one of the options (case-sensitive for simplicity)
                if (!updatedQuestion.options.includes(updatedQuestion.answer)) {
                    showMessageBox("Error: The correct answer must be one of the provided options exactly.");
                    return;
                }

                if (currentCategory && !isNaN(index)) {
                    // Update the quizData
                    quizData[currentCategory][index] = updatedQuestion;
                    
                    // Re-render the questions list
                    renderQuestions(currentCategory);
                    
                    // Close the modal
                    closeEditModal();
                    showMessageBox("Question successfully updated! ✏️");
                }
            });

            // Initial render
            renderCategoryButtons();
        });
    </script>
</body>
</html>