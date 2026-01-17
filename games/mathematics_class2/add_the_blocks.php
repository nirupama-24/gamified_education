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
    <title>Add the Blocks - Math Game</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Add the Blocks 🧱</h1>
        <p id="instruction-text">How many blocks in total?</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area">
        <!-- Visual Blocks -->
        <div class="blocks-container">
            <div class="block-group" id="group-1"></div>
            <div class="plus-sign">+</div>
            <div class="block-group" id="group-2"></div>
        </div>

        <!-- Options -->
        <div class="options-grid" id="options-container">
            <!-- Buttons injected via JS -->
        </div>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game State
    let questions = [];
    let currentIndex = 0;
    let roundsPlayed = 0;
    const maxRounds = 8;

    // Generate Questions (Simple Addition up to 20)
    function generateQuestions() {
        questions = [];
        for(let i=0; i<maxRounds; i++) {
            let n1 = Math.floor(Math.random() * 9) + 1; // 1-9
            let n2 = Math.floor(Math.random() * 9) + 1; // 1-9
            let ans = n1 + n2;
            
            // Generate wrong options
            let opts = new Set([ans]);
            while(opts.size < 4) {
                let wrong = ans + Math.floor(Math.random() * 5) - 2;
                if(wrong > 0 && wrong !== ans) opts.add(wrong);
            }
            
            questions.push({
                n1: n1,
                n2: n2,
                answer: ans,
                options: Array.from(opts).sort(() => Math.random() - 0.5)
            });
        }
    }

    function renderBlocks(n1, n2) {
        const g1 = document.getElementById('group-1');
        const g2 = document.getElementById('group-2');
        g1.innerHTML = '';
        g2.innerHTML = '';

        // Render Group 1 (Blue)
        for(let i=0; i<n1; i++) {
            let b = document.createElement('div');
            b.className = 'block block-blue anim-drop';
            b.style.animationDelay = (i * 0.1) + 's';
            g1.appendChild(b);
        }

        // Render Group 2 (Red)
        for(let i=0; i<n2; i++) {
            let b = document.createElement('div');
            b.className = 'block block-red anim-drop';
            b.style.animationDelay = ((n1 * 0.1) + (i * 0.1)) + 's';
            g2.appendChild(b);
        }
    }

    function loadRound() {
        if (roundsPlayed >= maxRounds) {
            showFinalScore();
            return;
        }

        const q = questions[currentIndex];
        const optContainer = document.getElementById('options-container');
        const instruction = document.getElementById('instruction-text');
        
        instruction.innerText = "How many blocks in total?";
        instruction.style.color = "var(--dark)";

        // Render Visuals
        renderBlocks(q.n1, q.n2);

        // Render Options
        optContainer.innerHTML = '';
        q.options.forEach(opt => {
            let btn = document.createElement('button');
            btn.className = 'option-btn';
            btn.innerText = opt;
            btn.onclick = () => checkAnswer(opt, q.answer, btn);
            optContainer.appendChild(btn);
        });
    }

    function checkAnswer(selected, correct, btn) {
        if (isAnimating) return;
        isAnimating = true;

        const instruction = document.getElementById('instruction-text');

        if (selected === correct) {
            btn.classList.add('correct-anim');
            updateScore(10);
            instruction.innerHTML = `<span style="color:var(--secondary)">Correct! ${correct} Blocks! 🎉</span>`;
            
            setTimeout(() => {
                roundsPlayed++;
                currentIndex++;
                isAnimating = false;
                loadRound();
            }, 1500);
        } else {
            btn.classList.add('wrong-anim');
            instruction.innerHTML = `<span style="color:var(--danger)">Oops! The answer is ${correct}</span>`;
            
            setTimeout(() => {
                roundsPlayed++;
                currentIndex++;
                isAnimating = false;
                loadRound();
            }, 2000);
        }
    }

    function showFinalScore() {
        document.querySelector('.game-area').innerHTML = `
            <h2 style="font-size:3rem; margin-bottom:20px;">🎉 Great Job! 🎉</h2>
            <p style="font-size:1.5rem;">You finished all rounds!</p>
            <button class="option-btn" onclick="location.reload()">Play Again</button>
        `;
    }

    // Init
    generateQuestions();
    loadRound();
</script>
</body>
</html>