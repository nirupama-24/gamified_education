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
    <title>Match Causes and Effects</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🔗 Match Causes and Effects</h1>
    <p class="instruction">
        Click a cause, then click the correct effect
    </p>

    <div class="game-board">
        <div class="column">
            <h3>Causes</h3>
            <div id="causes"></div>
        </div>

        <div class="column">
            <h3>Effects</h3>
            <div id="effects"></div>
        </div>
    </div>

    <div id="feedback"></div>

    <button id="nextBtn">Next ➡️</button>
</div>

<script src="game.js"></script>
</body>
</html>
