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
    <title>Geography Games - Standard 2</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Geography Journeys 🗺️</h1>
        <p>Standard 2 - Explore the World!</p>
    </div>

    <div class="game-area" style="display: block; min-height: auto; border: none; box-shadow: none; background: transparent;">
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">
            
            <!-- Game Card: Weather and Seasons -->
            <div class="option-btn" style="width: 280px; height: auto; flex-direction: column; gap: 15px; cursor: pointer;" onclick="window.location.href='weather_and_seasons.php'">
                <div style="font-size: 4rem;">☀️</div>
                <h3 style="margin: 0; font-size: 1.8rem;">Weather & Seasons</h3>
                <p style="font-size: 1rem; margin: 0; font-weight: normal; color: #555;">Match the images of seasons</p>
            </div>

        </div>
    </div>

    <a href="../../dashboards/subjects.php?standard=2" class="back-link">⬅ Back to Subjects</a>
</div>

</body>
</html>