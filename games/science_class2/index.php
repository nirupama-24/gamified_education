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
    <title>Science Games - Standard 2</title>
    <link rel="stylesheet" href="game.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Science Lab 🧪</h1>
        <p>Standard 2 - Explore Nature!</p>
    </div>

    <div class="game-area" style="display: block; min-height: auto;">
        <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">
            
            <!-- Game Card: Food Chain Builder -->
            <div class="card" style="width: 250px; height: auto; padding: 30px; cursor: pointer;" onclick="window.location.href='food_chain_builder.php'">
                <div style="font-size: 4rem; margin-bottom: 15px;">🦁</div>
                <h3 style="margin: 0; font-size: 1.5rem; color: var(--dark);">Food Chain Builder</h3>
                <p style="font-size: 1rem; margin-top: 10px; color: #7f8c8d;">Arrange animals in the correct order!</p>
            </div>

            <!-- Game Card: Group the Animals -->
<div class="card"
     style="width: 250px; height: auto; padding: 30px; cursor: pointer;"
     onclick="window.location.href='identify_grouping_animals/index.php'">

    <div style="font-size: 4rem; margin-bottom: 15px;">🦓</div>

    <h3 style="margin: 0; font-size: 1.5rem; color: var(--dark);">
        Group the Animals
    </h3>

    <p style="font-size: 1rem; margin-top: 10px; color: #7f8c8d;">
        Identify animals and drag/click to group
    </p>

</div>

        </div>
    </div>

    <a href="../../dashboards/subjects.php?standard=2" class="back-link">⬅ Back to Subjects</a>
</div>

</body>
</html>