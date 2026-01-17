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
    <title>Geography Games - Standard 1</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">World Explorer 🌍</h1>
        <p>Standard 1 - Select a game to start playing!</p>
    </div>

    <div class="options-grid" style="flex-wrap: wrap;">
        
        <!-- Game Card: Types of Houses -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🏠</div>
            <h3>Types of Houses</h3>
            <p>Match pictures with house types!</p>
            <a href="types_of_houses.php" class="game-btn" style="text-decoration: none; font-size: 1.2rem; display:block; margin-top:10px; min-width: auto; min-height: auto; background: var(--secondary); color: white; border: none; box-shadow: 0 5px 0 #1a5276;">Play Now</a>
        </div>

    </div>

    <a href="../../dashboards/subjects.php?standard=1" class="back-link">⬅ Back to Subjects</a>
</div>

</body>
</html>