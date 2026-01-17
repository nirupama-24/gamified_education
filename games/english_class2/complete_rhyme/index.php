<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Complete the Rhyme</title>
<link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-box">
    <h1>🎵 Complete the Rhyme</h1>
    <p id="question"></p>

    <div id="choices"></div>
    <div id="feedback"></div>

    <button onclick="next()">Next</button>
</div>

<script src="game.js"></script>
</body>
</html>
