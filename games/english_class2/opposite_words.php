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
    <title>Opposite Words - English Game</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Opposite Words ↔️</h1>
        <p id="game-instruction">Find the word that means the opposite!</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area" id="game-board">
        <!-- Left: Question -->
        <div id="question-card" class="question-card">
            <span id="word-display">Loading...</span>
        </div>

        <!-- Right: Options -->
        <div class="options-container" id="options-list">
            <!-- Options injected via JS -->
        </div>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game Data
    const questions = [
        { word: "Hot", match: "Cold", options: ["Tall", "Big"] },
        { word: "Big", match: "Small", options: ["Sad", "Fast"] },
        { word: "Tall", match: "Short", options: ["Old", "Heavy"] },
        { word: "Fast", match: "Slow", options: ["Clean", "Happy"] },
        { word: "Happy", match: "Sad", options: ["New", "Light"] },
        { word: "Light", match: "Heavy", options: ["Dirty", "Hot"] },
        { word: "Old", match: "New", options: ["Slow", "Short"] },
        { word: "Clean", match: "Dirty", options: ["Small", "Cold"] }
    ];

    let currentIndex = 0;
    let roundsPlayed = 0;
    const maxRounds = 8;

    // Shuffle array helper
    function shuffle(array) {
        return array.sort(() => Math.random() - 0.5);
    }

    function loadRound() {
        if (roundsPlayed >= maxRounds) {
            showFinalScore();
            return;
        }

        const q = questions[currentIndex];
        const qCard = document.getElementById('question-card');
        const optList = document.getElementById('options-list');

        // Reset instruction
        document.getElementById('game-instruction').innerText = "Find the word that means the opposite!";

        // 1. Reset Animations (Remove classes to re-trigger)
        qCard.classList.remove('slide-in-left');
        void qCard.offsetWidth; // Force reflow
        qCard.classList.add('slide-in-left');

        // 2. Set Question
        document.getElementById('word-display').innerText = q.word;

        // 3. Prepare Options
        let currentOptions = [q.match, ...q.options];
        currentOptions = shuffle(currentOptions);

        // 4. Render Options with Staggered Animation
        optList.innerHTML = '';
        currentOptions.forEach((opt, index) => {
            const btn = document.createElement('button');
            btn.className = `option-btn slide-in-right-${index + 1}`;
            btn.innerText = opt;
            btn.onclick = () => checkAnswer(opt, q.match, btn);
            optList.appendChild(btn);
        });
    }

    // Centralized function to handle state updates and UI transition
    function nextQuestion() {
        roundsPlayed++;
        currentIndex = (currentIndex + 1) % questions.length;
        isAnimating = false;
        loadRound();
    }

    function checkAnswer(selected, correct, btn) {
        if (isAnimating) return;
        isAnimating = true;

        const instruction = document.getElementById('game-instruction');

        if (selected === correct) {
            // Correct Logic
            btn.classList.add('correct-anim');
            updateScore(10);
            instruction.innerHTML = `<span style="color: var(--success); font-weight: bold;">Correct! ${correct} is the opposite! 🎉</span>`;
            
            setTimeout(nextQuestion, 1500); // Wait 1.5s for success animation
        } else {
            // Wrong Logic
            btn.classList.add('wrong-anim');
            
            // Show correct answer text
            instruction.innerHTML = `<span style="color: var(--error); font-weight: bold;">Oops! The correct answer is ${correct}</span>`;
            
            // Highlight correct one briefly
            const buttons = document.querySelectorAll('.option-btn');
            buttons.forEach(b => {
                if (b.innerText.trim() === correct) {
                    b.classList.add('correct-anim');
                }
            });

            setTimeout(nextQuestion, 2000); // Wait 2s for user to see correction
        }
    }

    function showFinalScore() {
        const container = document.querySelector('.game-container');
        container.innerHTML = `
            <div class="game-header">
                <h1 class="game-title">🎉 Amazing! 🎉</h1>
                <p>You completed all rounds!</p>
                <div class="score-board score-pop">Final Score: ${score}</div>
                <br><br>
                <a href="index.php" class="option-btn" style="text-decoration:none; display:inline-block; opacity:1; transform:none;">Play Again</a>
            </div>
        `;
    }

    // Start
    questions.sort(() => Math.random() - 0.5); // Randomize order
    loadRound();
</script>
</body>
</html>