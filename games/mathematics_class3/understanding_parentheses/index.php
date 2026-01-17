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
    <title>Understanding Parentheses</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🔢 Understanding Parentheses</h1>
    <p class="instruction">Choose the correct parentheses to match the target result!</p>

    <div id="expression-area">
        <span id="expr-a">?</span>
        <span id="op1">+</span>
        <span id="expr-b">?</span>
        <span id="op2">×</span>
        <span id="expr-c">?</span>
    </div>

    <div class="options">
        <button class="paren-btn" data-choice="none">
            No parentheses
        </button>

        <button class="paren-btn" data-choice="ab">
            (a b) c
        </button>

        <button class="paren-btn" data-choice="bc">
            a (b c)
        </button>

        <button class="paren-btn" data-choice="abc">
            ((a b) c)
        </button>

        <button class="paren-btn" data-choice="a_bc">
            a (b c)
        </button>
    </div>

    <div id="target"></div>
    <div id="feedback"></div>

    <button id="nextBtn">Next</button>
    
    <br><br>
    <a href="../index.php" style="text-decoration:none; color:#777;">&larr; Back to Math Games</a>
</div>

<script src="game.js"></script>
</body>
</html>
