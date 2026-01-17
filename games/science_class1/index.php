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
    <title>Science Games - Standard 1</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Science Explorers 🔬</h1>
        <p>Standard 1 - Select a game to start playing!</p>
    </div>

    <div class="options-grid" style="flex-wrap: wrap; gap: 20px;">

        <!-- Game Card: Living vs Non-Living -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🌱</div>
            <h3>Living vs Non-Living</h3>
            <p>Is it alive or not?</p>
            <a href="living_vs_nonliving.php"
               class="game-btn"
               style="text-decoration: none; font-size: 1.2rem; display:block; margin-top:10px;">
                Play Now
            </a>
        </div>

        <!-- Game Card: Good Habits Hero -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🦸</div>
            <h3>Good Habits Hero</h3>
            <p>Choose good and bad habits.</p>
            <a href="good_habits_hero/index.php"
               class="game-btn"
               style="text-decoration:none; font-size:1.2rem; display:block; margin-top:10px;">
                Play Game
            </a>
        </div>

    </div>

    <a href="../../dashboards/subjects.php?standard=1" class="back-link">
        ⬅ Back to Subjects
    </a>
</div>

</body>
</html>
