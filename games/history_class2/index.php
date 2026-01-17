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
    <title>History Games - Standard 2</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">History Explorers 📜</h1>
        <p>Standard 2 - Journey Through Time!</p>
    </div>

    <div class="game-area" style="display: block; min-height: auto; border: none; box-shadow: none; background: transparent;">
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">
            
            <!-- Game Card: Early Humans -->
            <div class="option-btn" style="width: 280px; height: auto; flex-direction: column; gap: 15px; cursor: pointer;" onclick="window.location.href='early_humans.php'">
                <div style="font-size: 4rem;">🛖</div>
                <h3 style="margin: 0; font-size: 1.8rem;">Early Humans</h3>
                <p style="font-size: 1rem; margin: 0; font-weight: normal; color: #555;">Learn about the life of early humans</p>
            </div>

        </div>
    </div>

    <a href="../../dashboards/subjects.php?standard=2" class="back-link">⬅ Back to Subjects</a>
</div>

</body>
</html>