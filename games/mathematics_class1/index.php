<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Math Games - Standard 1</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Math Magic Land 🔢</h1>
        <p>Standard 1 - Select a game to start playing!</p>
    </div>

    <div class="options-grid" style="flex-wrap: wrap; gap: 20px;">

        <!-- Game 1: Count the Fruits -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🍎</div>
            <h3>Count the Fruits</h3>
            <p>Classic counting game using numbers.</p>
            <a href="count_the_fruits.php"
               class="game-btn"
               style="text-decoration: none; font-size: 1.2rem; display: block; margin-top: 10px;">
                Play Classic
            </a>
        </div>

        <!-- Game 2: Fruit Count Pop -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🍇</div>
            <h3>Fruit Count Pop</h3>
            <p>Pop the fruits and choose the correct count!</p>
            <a href="fruit_count_pop/index.php"
               class="game-btn"
               style="text-decoration: none; font-size: 1.2rem; display: block; margin-top: 10px;">
                Play Pop Game
            </a>
        </div>

        <!-- Game 3: Big or Small (MATCHED STYLE) -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🔢</div>
            <h3>Big or Small</h3>
            <p>Choose which number is bigger or smaller.</p>
            <a href="big_or_small/index.php"
               class="game-btn"
               style="text-decoration: none; font-size: 1.2rem; display: block; margin-top: 10px;">
                Play Game
            </a>
        </div>

    </div>
</div>

<a href="../../dashboards/subjects.php?standard=1" class="back-link">
    ⬅ Back to Subjects
</a>

</body>
</html>
