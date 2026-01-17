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
    <title>English Games - Standard 2</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">English Adventure 🚀</h1>
        <p>Standard 2 - Level Up Your Skills!</p>
    </div>

    <!-- GAME CARDS -->
    <div class="options-grid">

        <!-- Opposite Words -->
        <div class="game-card">
            <div class="icon">↔️</div>
            <h3>Opposite Words</h3>
            <p>Match words with their opposites!</p>
            <a href="opposite_words.php" class="game-btn">Play Game</a>
        </div>

        <!-- Word Builder -->
        <div class="game-card">
            <div class="icon">🔤</div>
            <h3>Word Builder</h3>
            <p>Rearrange letters to form words</p>
            <a href="word_builder/index.php" class="game-btn">Play Game</a>
        </div>
        
        <div class="game-card">
  <div class="icon">🎵</div>
  <h3>Complete the Rhyme</h3>
  <p>Find the rhyming word</p>
  <a href="complete_rhyme/index.php" class="game-btn">Play</a>
</div>

    </div>

    <a href="../../dashboards/subjects.php?standard=2" class="back-link">
        ⬅ Back to Subjects
    </a>
</div>

</body>
</html>
