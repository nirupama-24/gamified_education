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
    <title>Put the Sentences in Order</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🧩 Put the Sentences in Order</h1>
    <p class="instruction">Drag the sentences to make a correct story.</p>

    <ul id="sentenceList"></ul>

    <div id="feedback"></div>

    <button id="checkBtn">Check Answer</button>
    <button id="nextBtn">Next</button>
</div>

<script src="game.js"></script>
</body>
</html>
