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
    <title>English Games - Standard 1</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">English Fun Land 🎡</h1>
        <p>Standard 1 - Select a game to start playing!</p>
    </div>

    <div class="options-grid" style="flex-wrap: wrap; gap: 20px;">

        <!-- Game Card: A or An -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🍎</div>
            <h3>A or An</h3>
            <p>Choose the correct article!</p>
            <a href="a_or_an.php"
               class="game-btn"
               style="text-decoration: none; font-size: 1.2rem; display:block; margin-top:10px;">
                Play Now
            </a>
        </div>

        <!-- Game Card: Picture Word Match -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🖼️</div>
            <h3>Picture Word Match</h3>
            <p>Match pictures with correct words.</p>
            <a href="picture_word_match/index.php"
               class="game-btn"
               style="text-decoration: none; font-size: 1.2rem; display:block; margin-top:10px;">
                Play Game
            </a>
        </div>

        <!-- Game Card: Story Engine Lab -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🧪</div>
            <h3>Story Engine Lab</h3>
            <p>Create and balance your own stories.</p>
            <a href="story_engine_lab/index.php"
               class="game-btn"
               style="text-decoration: none; font-size: 1.2rem; display:block; margin-top:10px;">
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
