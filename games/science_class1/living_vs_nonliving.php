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
    <title>Living vs Non-Living - Science Game</title>
    <link rel="stylesheet" href="game.css">
    <style>.item-name { font-size: 1.8rem; }</style>
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Living vs Non-Living 🌱</h1>
        <p>Complete the sentence!</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area" id="game-area">
        <div id="question-container">
            <div class="item-display" id="item-icon">🐶</div>
            <div class="item-name" id="item-name">Dog</div>
        </div>

        <div class="options-grid">
            <button class="game-btn" onclick="checkAnswer('Living', this)">🌱 Living</button>
            <button class="game-btn" onclick="checkAnswer('Non-Living', this)">🧱 Non-Living</button>
        </div>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game Data
    const questions = [
        { question: 'A dog is ______ .', icon: '🐶', type: 'Living' },
        { question: 'A tree is ______ .', icon: '🌳', type: 'Living' },
        { question: 'A car is ______ .', icon: '🚗', type: 'Non-Living' },
        { question: 'A chair is ______ .', icon: '🪑', type: 'Non-Living' },
        { question: 'A bird is ______ .', icon: '🐦', type: 'Living' },
        { question: 'A rock is ______ .', icon: '🪨', type: 'Non-Living' },
        { question: 'A flower is ______ .', icon: '🌻', type: 'Living' },
        { question: 'A ball is ______ .', icon: '⚽', type: 'Non-Living' },
        { question: 'A cat is ______ .', icon: '🐱', type: 'Living' },
        { question: 'A book is ______ .', icon: '📖', type: 'Non-Living' }
    ];

    let currentIndex = 0;
    let roundsPlayed = 0;
    const maxRounds = 8;

    // Shuffle questions initially
    questions.sort(() => Math.random() - 0.5);

    function loadQuestion() {
        if (roundsPlayed >= maxRounds) {
            showCelebration();
            return;
        }

        // Reset animations
        const display = document.getElementById('question-container');
        display.classList.remove('anim-bounce', 'anim-shake');
        
        // Reset buttons
        document.querySelectorAll('.game-btn').forEach(btn => {
            btn.classList.remove('correct-btn', 'wrong-btn');
        });

        // Load data
        const q = questions[currentIndex];
        document.getElementById('item-icon').innerText = q.icon;
        document.getElementById('item-name').innerText = q.question;
    }

    function checkAnswer(selected, btn) {
        if (isAnimating) return;
        
        const correct = questions[currentIndex].type;
        const display = document.getElementById('question-container');

        if (selected === correct) {
            isAnimating = true;
            playCorrectAnimation(btn, display);
            roundsPlayed++;
            
            setTimeout(() => {
                currentIndex = (currentIndex + 1) % questions.length;
                isAnimating = false;
                loadQuestion();
            }, 1000);
        } else {
            playWrongAnimation(btn, display);
        }
    }

    function showCelebration() {
        document.getElementById('game-area').innerHTML = `
            <h1>🎉 Awesome Job! 🎉</h1>
            <h2>Final Score: ${score}</h2>
            <p>You are a Science Star! ⭐</p>
            <a href="index.php" class="game-btn" style="text-decoration:none; font-size:1.5rem; margin-top:20px;">Play Again</a>
        `;
    }

    loadQuestion();
</script>
</body>
</html>