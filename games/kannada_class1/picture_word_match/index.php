<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="kn">
<head>
    <meta charset="UTF-8">
    <title>ಚಿತ್ರ–ಪದ ಹೊಂದಾಣಿಕೆ</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🖼️ ಚಿತ್ರ–ಪದ ಹೊಂದಾಣಿಕೆ</h1>
    <p class="instruction">ಚಿತ್ರಕ್ಕೆ ಸರಿಯಾದ ಪದವನ್ನು ಆಯ್ಕೆ ಮಾಡಿ</p>

    <img id="picture" src="images/apple.png" alt="ಚಿತ್ರ">

    <div class="options">
        <button onclick="checkAnswer('ಸೇಬು')">ಸೇಬು</button>
        <button onclick="checkAnswer('ಚೆಂಡು')">ಚೆಂಡು</button>
        <button onclick="checkAnswer('ಬೆಕ್ಕು')">ಬೆಕ್ಕು</button>
    </div>

    <div id="feedback"></div>

    <button class="next-btn" onclick="nextImage()">➡ ಮುಂದಿನದು</button>
</div>

<script src="game.js"></script>
</body>
</html>
