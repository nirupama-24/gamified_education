<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mathematics - Class 3</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Math Wizards 🧮</h1>
        <p>Standard 3 - Choose a Challenge!</p>
    </div>

    <div class="game-area">
    <div class="games-grid">

        <!-- Game 1: Multiplication Grid -->
        <div class="game-card" onclick="location.href='multiplication_grid/index.php'">
            <div class="icon">✖️</div>
            <h3>Multiplication Grid</h3>
            <p>Count the blocks and master multiplication!</p>
            
        </div>

        <!-- Game 2: Understanding Parentheses -->
        <div class="game-card" onclick="location.href='understanding_parentheses/index.php'">
            <div class="icon">( )</div>
            <h3>Understanding Parentheses</h3>
            <p>See how brackets change the order of operations!</p>
            
        </div>

        <div class="game-card" onclick="location.href='guess_the_number/index.php'">
            <div class="icon">🎯</div>
            <h3>Guess the Number</h3>
            <p>Use clues to guess the secret number!</p>
        </div>

    </div>
</div>


    <a href="../../dashboards/subjects.php?standard=3" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Back to Subjects
    </a>
</div>

<script src="game.js"></script>
</body>
</html>
