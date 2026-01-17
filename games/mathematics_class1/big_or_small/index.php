<?php
// Simple session start if you later want to track score
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Big or Small</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🔢 Big or Small</h1>
    <p class="instruction">Click the BIGGER number</p>

    <div class="numbers">
        <div class="number-box" id="num1" onclick="checkAnswer(1)"></div>
        <div class="number-box" id="num2" onclick="checkAnswer(2)"></div>
    </div>

    <p id="feedback"></p>

    <button onclick="newRound()">Next ➡️</button>
</div>

<script src="game.js"></script>
</body>
</html>
