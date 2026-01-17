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
    <title>Weather and Seasons - Geography Game</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Weather & Seasons 🌦️</h1>
        <p id="instruction-text">Which season is this?</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area">
        <!-- Progress Bar -->
        <div class="progress-bar-container">
            <div class="progress-bar" id="progress-bar"></div>
        </div>

        <!-- Scene & Quiz -->
        <div id="scene-wrapper">
            <!-- Content injected via JS -->
        </div>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game Data
    const questions = [
        { icon: "☀️", answer: "Summer", options: ["Summer", "Winter", "Rainy", "Spring"] },
        { icon: "🌧️", answer: "Rainy", options: ["Summer", "Winter", "Rainy", "Spring"] },
        { icon: "❄️", answer: "Winter", options: ["Summer", "Winter", "Rainy", "Spring"] },
        { icon: "🌸", answer: "Spring", options: ["Summer", "Winter", "Rainy", "Spring"] },
        { icon: "🍂", answer: "Autumn", options: ["Autumn", "Winter", "Rainy", "Summer"] },
        { icon: "🥵", answer: "Summer", options: ["Summer", "Winter", "Rainy", "Spring"] },
        { icon: "🥶", answer: "Winter", options: ["Summer", "Winter", "Rainy", "Spring"] },
        { icon: "🌷", answer: "Spring", options: ["Summer", "Winter", "Rainy", "Spring"] }
    ];

    let currentRound = 0;
    const maxRounds = 8;
    let shuffledQuestions = [];

    // Shuffle helper
    function shuffle(array) {
        return array.sort(() => Math.random() - 0.5);
    }

    function loadRound() {
        if (currentRound >= maxRounds) {
            showFinalScore();
            return;
        }

        const question = shuffledQuestions[currentRound];
        const wrapper = document.getElementById('scene-wrapper');
        
        // Update Progress Bar
        const progress = ((currentRound + 1) / maxRounds) * 100;
        document.getElementById('progress-bar').style.width = progress + '%';

        // Shuffle options for this round
        const shuffledOptions = shuffle([...question.options]);

        // Create Scene HTML
        wrapper.innerHTML = `
            <div class="image-container">
                <div class="season-image">${question.icon}</div>
            </div>
            <div class="quiz-container">
                <p class="question-text">Which season is this?</p>
                <div class="options-grid">
                    ${shuffledOptions.map(opt => `<button class="option-btn" onclick="checkAnswer('${opt}', this)">${opt}</button>`).join('')}
                </div>
            </div>
        `;
    }

    function checkAnswer(selected, btn) {
        if (isAnimating) return;
        isAnimating = true;

        const correct = shuffledQuestions[currentRound].answer;
        const instruction = document.getElementById('instruction-text');
        const allButtons = document.querySelectorAll('.option-btn');

        // Disable all buttons
        allButtons.forEach(b => b.disabled = true);

        if (selected === correct) {
            btn.classList.add('correct-anim');
            updateScore(10);
            instruction.innerHTML = `<span style="color:var(--success)">Correct! It's ${correct}! 🎉</span>`;
            
            setTimeout(() => {
                currentRound++;
                isAnimating = false;
                loadRound();
            }, 1500);
        } else {
            btn.classList.add('wrong-anim');
            instruction.innerHTML = `<span style="color:var(--error)">Oops! The correct season is '${correct}'.</span>`;
            
            // Highlight the correct button
            allButtons.forEach(b => {
                if (b.innerText === correct) {
                    b.classList.add('correct-anim');
                }
            });

            setTimeout(() => {
                currentRound++;
                isAnimating = false;
                loadRound();
            }, 2500);
        }
    }

    function showFinalScore() {
        const container = document.querySelector('.game-area');
        container.innerHTML = `
            <div style="animation: slideDown 0.8s ease-out;">
                <h2 style="font-size:2.5rem; margin-bottom:20px;">🎉 You are a Season Expert! 🎉</h2>
                <p style="font-size:1.5rem;">You've learned all about weather and seasons!</p>
                <button class="option-btn" style="margin-top: 20px;" onclick="location.reload()">Play Again</button>
            </div>
        `;
        document.getElementById('progress-bar-container').style.display = 'none';
        document.getElementById('instruction-text').style.display = 'none';
    }

    // Initial Load
    function init() {
        shuffledQuestions = shuffle([...questions]);
        loadRound();
    }

    init();
</script>
</body>
</html>