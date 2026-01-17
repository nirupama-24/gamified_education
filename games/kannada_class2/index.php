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
    <title>Kannada Games - Standard 2</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Kannada Padagalu 💛</h1>
        <p>Standard 2 - Learn words with fun!</p>
    </div>

    <div class="game-area" style="display: block; min-height: auto; border: none; box-shadow: none; background: transparent;">
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">
            
            <!-- Game Card: Kannada Words -->
            <div class="letter-btn" style="width: 280px; height: 200px; flex-direction: column; gap: 15px; cursor: pointer;" onclick="window.location.href='kannada_words_builder.php'">
                <div style="font-size: 4rem;">📝</div>
                <h3 style="margin: 0; font-size: 1.8rem;">Kannada Words</h3>
                <p style="font-size: 1rem; margin: 0; font-weight: normal; color: #555;">Join letters to make a word</p>
            </div>

        </div>
    </div>

    <a href="../../dashboards/subjects.php?standard=2" class="back-link">⬅ Back to Subjects</a>
</div>

</body>
</html>