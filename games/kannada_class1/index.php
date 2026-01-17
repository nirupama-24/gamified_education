<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="kn">
<head>
    <meta charset="UTF-8">
    <title>Kannada Games - Standard 1</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Kannada Aksharagalu 💛</h1>
        <p>Standard 1 - Select a game to start playing!</p>
    </div>

    <div class="options-grid" style="flex-wrap: wrap; gap: 20px;">

        <!-- Game Card: Identify Kannada Letters -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">ಅ</div>
            <h3>Identify Letters</h3>
            <p>Match the letter to the picture!</p>
            <a href="identify_kannada_letters.php"
               class="game-btn"
               style="text-decoration:none; font-size:1.2rem; display:block; margin-top:10px;">
                Play Now
            </a>
        </div>

        <!-- Game Card: ಚಿತ್ರ–ಪದ ಹೊಂದಾಣಿಕೆ -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">🖼️</div>
            <h3>ಚಿತ್ರ–ಪದ ಹೊಂದಾಣಿಕೆ</h3>
            <p>ಚಿತ್ರಗಳಿಗೆ ಸರಿಯಾದ ಪದಗಳನ್ನು ಹೊಂದಿಸಿ</p>
            <a href="picture_word_match/index.php"
               class="game-btn"
               style="text-decoration:none; font-size:1.2rem; display:block; margin-top:10px;">
                ಆಟ ಆರಂಭಿಸಿ
            </a>
        </div>

    </div>

    <a href="../../dashboards/subjects.php?standard=1" class="back-link">
        ⬅ Back to Subjects
    </a>
</div>

</body>
</html>
