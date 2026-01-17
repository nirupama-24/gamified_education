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
    <title>Multiplication Grid - English Game</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Multiplication Grid 🔢</h1>
        <p id="instruction-text">How many blocks are there in total?</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area" id="game-area">
        <!-- Progress Bar -->
        <div class="progress-bar-container">
            <div class="progress-bar" id="progress-bar"></div>
        </div>

        <!-- Question -->
        <div class="multiplication-question-text" id="question-text"></div>

        <!-- Visual Grid -->
        <div class="grid-container" id="grid-container">
            <!-- Blocks injected via JS -->
        </div>

        <!-- Options -->
        <div class="options-grid" id="options-container">
            <!-- Options injected via JS -->
        </div>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game State
    let questions = [];
    let currentRound = 0;
    const maxRounds = 8;

    function generateQuestions() {
        let usedPairs = new Set();
        questions = [];
        while (questions.length < maxRounds) {
            const n1 = Math.floor(Math.random() * 9) + 2; // 2-10
            const n2 = Math.floor(Math.random() * 8) + 2; // 2-9 for smaller grids
            const pair = [n1, n2].sort().join(',');
            if (usedPairs.has(pair)) continue;
            
            usedPairs.add(pair);
            const answer = n1 * n2;

            let options = new Set([answer]);
            while (options.size < 4) {
                let wrong = answer + Math.floor(Math.random() * 10) - 5;
                if (wrong > 0 && wrong !== answer) {
                    options.add(wrong);
                }
            }
            questions.push({ n1, n2, answer, options: Array.from(options) });
        }
    }

    function loadRound() {
        if (currentRound >= maxRounds) {
            showFinalScore();
            return;
        }

        const q = questions[currentRound];
        const gridContainer = document.getElementById('grid-container');
        const optionsContainer = document.getElementById('options-container');
        const instruction = document.getElementById('instruction-text');
        
        instruction.innerText = "How many blocks are there in total?";
        instruction.style.color = "var(--dark)";

        // Update Progress Bar
        const progress = ((currentRound + 1) / maxRounds) * 100;
        document.getElementById('progress-bar').style.width = progress + '%';

        // Update Question Text
        document.getElementById('question-text').innerText = `${q.n1} × ${q.n2} = ?`;

        // Generate Grid
        gridContainer.innerHTML = '';
        gridContainer.classList.remove('anim-grid-bounce');
        gridContainer.style.gridTemplateColumns = `repeat(${q.n2}, 40px)`;
        for (let i = 0; i < q.n1 * q.n2; i++) {
            const block = document.createElement('div');
            block.className = 'grid-block';
            block.style.animationDelay = `${i * 0.02}s`;
            gridContainer.appendChild(block);
        }

        // Generate Options
        optionsContainer.innerHTML = '';
        shuffle(q.options).forEach(opt => {
            const btn = document.createElement('button');
            btn.className = 'word-card'; // Re-use styles from nouns/verbs game
            btn.innerText = opt;
            btn.onclick = () => checkAnswer(opt, q.answer, btn);
            optionsContainer.appendChild(btn);
        });
    }

    function checkAnswer(selected, correct, btn) {
        if (isAnimating) return;
        isAnimating = true;

        const instruction = document.getElementById('instruction-text');
        const allButtons = document.querySelectorAll('.word-card');
        allButtons.forEach(b => b.onclick = null); // Disable buttons

        if (selected === correct) {
            btn.classList.add('feedback-correct');
            document.getElementById('grid-container').classList.add('anim-grid-bounce');
            updateScore(10);
            instruction.innerHTML = `<span style="color:var(--success)">Correct! ${correct} is the answer! 🎉</span>`;
            
            setTimeout(() => {
                currentRound++;
                isAnimating = false;
                loadRound();
            }, 1500);
        } else {
            btn.classList.add('feedback-wrong');
            instruction.innerHTML = `<span style="color:var(--error)">Oops! The answer is ${correct}.</span>`;
            
            allButtons.forEach(b => {
                if (parseInt(b.innerText) === correct) {
                    b.classList.add('feedback-correct');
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
        const gameArea = document.getElementById('game-area');
        gameArea.innerHTML = `
            <div class="final-score-container">
                <h2>🎉 Excellent Work! 🎉</h2>
                <p>You are a multiplication master!</p>
                <button onclick="location.reload()">Play Again</button>
            </div>
        `;
    }

    function shuffle(array) {
        return array.sort(() => Math.random() - 0.5);
    }

    // Initial Load
    generateQuestions();
    loadRound();

</script>
</body>
</html>