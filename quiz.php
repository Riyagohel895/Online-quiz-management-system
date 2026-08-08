<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Quiz</title>
</head>
<body>

<h2>Online Quiz</h2>

<form action="result.php" method="post">

    <p>1. PHP is a ____ language?</p>
    <input type="radio" name="q1" value="1" required> Server-side<br>
    <input type="radio" name="q1" value="0"> Client-side<br><br>

    <p>2. PHP file extension?</p>
    <input type="radio" name="q2" value="1" required> .php<br>
    <input type="radio" name="q2" value="0"> .html<br><br>

    <button type="submit">Submit Quiz</button>

</form>

</body>
</html>
