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
    <title>English Games - Standard 3</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">English Champions 🏆</h1>
        <p>Standard 3 - Master Your Grammar!</p>
    </div>

    <div class="game-area" style="display: block; min-height: auto; border: none; box-shadow: none; background: transparent;">
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">
            
            <!-- Game Card: Nouns and Verbs -->
            <div class="word-card" style="width: 280px; height: auto; padding: 30px; cursor: pointer;" onclick="window.location.href='nouns_and_verbs.php'">
                <div style="font-size: 3rem; margin-bottom: 15px;">🟦🟩</div>
                <h3 style="margin: 0; font-size: 1.8rem;">Nouns and Verbs</h3>
                <p style="font-size: 1rem; margin: 0; font-weight: normal; color: #555;">Sort the words into the correct box!</p>
            </div>

            <div class="word-card" style="width: 280px; height: auto; padding: 30px; cursor: pointer;" onclick="window.location.href='nouns_and_verbs.php'">
                <div style="font-size: 3rem; margin-bottom: 15px;">🔗</div>
                <h3 style="margin: 0; font-size: 1.8rem;">Match Causes & Effects</h3>
                <p style="font-size: 1rem; margin: 0; font-weight: normal; color: #555;">Find the correct result for each action!</p>
                
            </div>


        </div>
    </div>

    <a href="../../dashboards/subjects.php?standard=3" class="back-link">⬅ Back to Subjects</a>
</div>

</body>
</html>