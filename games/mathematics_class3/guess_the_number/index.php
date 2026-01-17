<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guess the Number</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🔢 Guess the Number</h1>

    <p id="question">
        I have a one in the ones place. <br>
        I am greater than 16 but less than 29. <br>
        What number am I?
    </p>

    <input type="number" id="answer" placeholder="Enter number">

    <button id="submitBtn">Submit</button>

    <div id="feedback"></div>

    <button id="nextBtn">Next</button>
</div>

<script src="game.js"></script>
</body>
</html>
