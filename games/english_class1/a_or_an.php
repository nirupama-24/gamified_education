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
    <title>A or An - English Game</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">A or An?</h1>
        <p>Look at the picture and choose the correct word!</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area">
        <div id="question-container">
            <div class="question-display" id="emoji-display">🍎</div>
            <div class="word-text">___ <span id="word-display">apple</span></div>
        </div>

        <div class="options-grid">
            <button class="game-btn" onclick="checkAnswer('A', this)">A</button>
            <button class="game-btn" onclick="checkAnswer('An', this)">An</button>
        </div>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game Data
    const questions = [
        { word: 'apple', icon: '🍎', answer: 'An' },
        { word: 'ball', icon: '⚽', answer: 'A' },
        { word: 'elephant', icon: '🐘', answer: 'An' },
        { word: 'cat', icon: '🐱', answer: 'A' },
        { word: 'umbrella', icon: '☂️', answer: 'An' },
        { word: 'dog', icon: '🐶', answer: 'A' },
        { word: 'ice cream', icon: '🍦', answer: 'An' },
        { word: 'book', icon: '📖', answer: 'A' },
        { word: 'orange', icon: '🍊', answer: 'An' },
        { word: 'tree', icon: '🌳', answer: 'A' }
    ];

    let currentIndex = 0;

    function loadQuestion() {
        // Reset animations
        const display = document.getElementById('question-container');
        display.classList.remove('anim-bounce', 'anim-glow', 'anim-shake');
        
        // Reset buttons
        document.querySelectorAll('.game-btn').forEach(btn => {
            btn.classList.remove('correct-btn', 'wrong-btn');
        });

        // Load data
        if (currentIndex >= questions.length) currentIndex = 0; // Loop forever for endless play
        
        const q = questions[currentIndex];
        document.getElementById('emoji-display').innerText = q.icon;
        document.getElementById('word-display').innerText = q.word;
    }

    function checkAnswer(selected, btn) {
        if (isAnimating) return;
        
        const correct = questions[currentIndex].answer;
        const display = document.getElementById('question-container');

        if (selected === correct) {
            isAnimating = true;
            playCorrectAnimation(btn, display);
            
            setTimeout(() => {
                currentIndex++;
                isAnimating = false;
                loadQuestion();
            }, 1000);
        } else {
            playWrongAnimation(btn, display);
        }
    }

    loadQuestion();
</script>
</body>
</html>