<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Group the Animals</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <h1>🦁 Group the Animals</h1>
    <p class="instruction">Drag each animal into the correct group</p>

    <!-- Animals -->
    <div class="animals" id="animals"></div>

    <!-- Groups -->
    <div class="groups">
        <div class="drop-zone" data-group="mammal">Mammals</div>
        <div class="drop-zone" data-group="bird">Birds</div>
        <div class="drop-zone" data-group="fish">Fish</div>
        <div class="drop-zone" data-group="reptile">Reptiles</div>
    </div>

    <div id="feedback"></div>

    <button id="nextBtn">Next</button>
</div>

<script src="game.js"></script>
</body>
</html>
