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
    <title>History Games - Standard 1</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">History Heroes 🇮🇳</h1>
        <p>Standard 1 - Select a game to start playing!</p>
    </div>

    <div class="options-grid" style="flex-wrap: wrap;">
        
        <!-- Game Card: Our Freedom Fighters -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🕊️</div>
            <h3>Our Freedom Fighters</h3>
            <p>Learn about our national heroes!</p>
            <a href="freedom_fighters.php" class="game-btn" style="text-decoration: none; font-size: 1.2rem; display:block; margin-top:10px; min-width: auto; min-height: auto; background: var(--accent); color: white; border: none; box-shadow: 0 5px 0 #000050;">Play Now</a>
        </div>
            <div class="game-area">
    <div style="font-size: 4rem;">🛡️</div>
    <h3>Weapon Names</h3>
    <p>Learn weapons and their names</p>
    <a href="weapon_names/index.php" class="game-btn">
        Play Game
    </a>
</div>

    </div>

    <a href="../../dashboards/subjects.php?standard=1" class="back-link">⬅ Back to Subjects</a>
</div>

</body>
</html>
