<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <title>Hindi Games - Standard 1</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Hindi Varnamala 🕉️</h1>
        <p>Standard 1 - Select a game to start playing!</p>
    </div>

    <div class="options-grid" style="flex-wrap: wrap; gap: 20px;">

        <!-- Game Card: Match Hindi Letters -->
        <div class="game-area" style="min-height: 250px; padding: 20px; width: 250px;">
            <div style="font-size: 4rem; margin-bottom: 10px;">अ</div>
            <h3>Match Letters</h3>
            <p>Match the letter to the picture!</p>
            <a href="match_hindi_letters.php"
               class="game-btn"
               style="text-decoration:none; font-size:1.2rem; display:block; margin-top:10px;">
                Play Now
            </a>
        </div>
        <div class="game-area">
    <div style="font-size: 4rem;">🚶‍♂️</div>
    <h3>शब्द सारथी</h3>
    <p>शब्द बनाइए और रास्ता बनाइए</p>
    <a href="shabd_saarthi/index.php" class="game-btn">
        Play Now
    </a>
</div>

       
    </div>

    <a href="../../dashboards/subjects.php?standard=1" class="back-link">
        ⬅ Back to Subjects
    </a>
</div>

</body>
</html>
