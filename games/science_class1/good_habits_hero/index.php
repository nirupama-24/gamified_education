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
    <title>Good Habits Hero</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🦸 Good Habits Hero</h1>
    <p class="instruction">Choose whether the habit is GOOD or BAD</p>

    <div class="habit-card">
        <div id="habitText">Brushing teeth every day</div>
    </div>

    <div class="buttons">
        <button class="good-btn" onclick="checkAnswer(true)">✅ Good Habit</button>
        <button class="bad-btn" onclick="checkAnswer(false)">❌ Bad Habit</button>
    </div>

    <div id="feedback"></div>

    <button class="next-btn" onclick="nextHabit()">➡ Next</button>
</div>

<script src="game.js"></script>
</body>
</html>
