<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <title>शब्द सारथी</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🚶‍♂️ शब्द सारथी</h1>
    <p class="instruction">
        सही शब्द बनाइए और रास्ता बनाइए!
    </p>

    <canvas id="world" width="500" height="260"></canvas>

    <div class="word-builder">
        <button onclick="addLetter('क')">क</button>
        <button onclick="addLetter('म')">म</button>
        <button onclick="addLetter('ल')">ल</button>
        <button onclick="resetWord()">⟲</button>
    </div>
    

    <div id="currentWord">शब्द:</div>
    <div class="movement-controls">
    <button onclick="moveLeft()">⬅</button>
    <button onclick="moveRight()">➡</button>
</div>

</div>

<script src="game.js"></script>
</body>
</html>
