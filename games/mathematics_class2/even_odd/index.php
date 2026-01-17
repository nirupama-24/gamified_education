<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Even or Odd</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-box">
    <h1>🔢 Even or Odd</h1>
    <p class="instruction">Is the number Even or Odd?</p>

    <div id="numberBox">0</div>

    <div class="buttons">
        <button onclick="checkAnswer('even')">Even</button>
        <button onclick="checkAnswer('odd')">Odd</button>
    </div>

    <div id="feedback"></div>

    <button class="next-btn" onclick="nextNumber()">Next</button>
</div>

<script src="game.js"></script>
</body>
</html>
