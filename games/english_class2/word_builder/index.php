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
    <title>Word Builder</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🔤 Word Builder</h1>
    <p>Rearrange the letters to make a word</p>

    <div id="targetWord">Word: _ _ _</div>

    <div class="letters" id="letters"></div>

    <div id="feedback"></div>

    <button onclick="resetWord()" class="reset-btn">⟲ Try Again</button>
</div>

<script src="game.js"></script>
</body>
</html>
