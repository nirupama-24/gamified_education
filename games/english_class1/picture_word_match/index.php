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
    <title>Picture Word Match</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🖼️ Picture Word Match</h1>
    <p class="instruction">Match the picture with the correct word</p>

    <div class="game-area">
        <div class="pictures">
            <img src="images/apple.png" draggable="true" id="apple" ondragstart="drag(event)">
            <img src="images/ball.png" draggable="true" id="ball" ondragstart="drag(event)">
            <img src="images/cat.png" draggable="true" id="cat" ondragstart="drag(event)">
        </div>

        <div class="words">
            <div class="word-box" data-word="cat" ondrop="drop(event)" ondragover="allowDrop(event)">Cat</div>
            <div class="word-box" data-word="apple" ondrop="drop(event)" ondragover="allowDrop(event)">Apple</div>
            <div class="word-box" data-word="ball" ondrop="drop(event)" ondragover="allowDrop(event)">Ball</div>
        </div>
    </div>

    <p id="feedback"></p>

    <button onclick="resetGame()">🔄 Play Again</button>
</div>

<script src="game.js"></script>
</body>
</html>
