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
    <title>Weapon Names</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🛡️ Weapon Names</h1>
    <p>Look at the picture and choose the correct name</p>

    <img id="weaponImage" src="images/sword.png" alt="Weapon">

    <div class="options">
        <button onclick="checkAnswer('Sword')">Sword</button>
        <button onclick="checkAnswer('Bow')">Bow</button>
        <button onclick="checkAnswer('Shield')">Shield</button>
    </div>

    <div id="feedback"></div>
    <button onclick="nextWeapon()" class="next-btn">Next</button>
</div>

<script src="game.js"></script>
</body>
</html>
