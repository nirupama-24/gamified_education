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
    <title>Multiplication Grid - Mathematics Game</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Multiplication Grid 🔢</h1>
        <p id="instruction-text">How many blocks are there in total?</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area" id="game-area">
        <!-- Progress Bar -->
        <div class="progress-bar-container">
            <div class="progress-bar" id="progress-bar"></div>
        </div>

        <!-- Question -->
        <div class="multiplication-question-text" id="question-text"></div>

        <!-- Visual Grid -->
        <div class="grid-container" id="grid-container"></div>

        <!-- Options -->
        <div class="options-grid" id="options-container"></div>
    </div>

    <a href="../../../dashboards/subjects.php?standard=3" class="back-link"><i class="fa-solid fa-arrow-left"></i> Exit Game</a>
</div>

<script src="game.js"></script>
</body>
</html>