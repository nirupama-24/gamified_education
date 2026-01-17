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
    <title>Math Games - Standard 2</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Math Kingdom 🏰</h1>
        <p>Standard 2 - Fun with Numbers!</p>
    </div>

    <div class="game-area" style="display: block; min-height: auto;">
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">
            
            <!-- Game Card: Add the Blocks -->
            <div class="option-btn" style="max-width: 300px; padding: 30px; display: flex; flex-direction: column; align-items: center; gap: 15px;" onclick="window.location.href='add_the_blocks.php'">
                <div style="font-size: 4rem;">🧱</div>
                <h3 style="margin: 0; font-size: 1.8rem;">Add the Blocks</h3>
                <p style="font-size: 1rem; margin: 0; font-weight: normal; color: #666;">Simple addition with visuals</p>
            </div>

            <div class="option-btn" style="max-width: 300px; padding: 30px; display: flex; flex-direction: column; align-items: center; gap: 15px;" onclick="window.location.href='even_odd/index.php'">
                <div style="font-size: 4rem;">🔢</div>
                <h3 style="margin: 0; font-size: 1.8rem;">Even or Odd</h3>
                <p style="font-size: 1rem; margin: 0; font-weight: normal; color: #666;">Identify numbers as even or odd</p>
            </div>

            
            <div class="option-btn" style="max-width: 300px; padding: 30px; display: flex; flex-direction: column; align-items: center; gap: 15px;" onclick="window.location.href='addition_sentence/index.php'">
                <div style="font-size: 4rem;">➕</div>
                <h3 style="margin: 0; font-size: 1.8rem;">Addition Sentences</h3>
                <p style="font-size: 1rem; margin: 0; font-weight: normal; color: #666;">Write addition sentences using pictures</p>
            </div>
</div>  

        </div>
    </div>

    <a href="../../dashboards/subjects.php?standard=2" class="back-link">⬅ Back to Subjects</a>
</div>

</body>
</html>