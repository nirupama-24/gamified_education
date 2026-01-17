// Game State
let questions = [];
let currentRound = 0;
const maxRounds = 8;
let score = 0;
let isAnimating = false;

function updateScore(points) {
    score += points;
    document.getElementById('score-value').innerText = score;
}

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
    const progress = ((currentRound) / maxRounds) * 100;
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
        block.style.animationDelay = `${i * 0.01}s`;
        gridContainer.appendChild(block);
    }

    // Generate Options
    optionsContainer.innerHTML = '';
    shuffle(q.options).forEach(opt => {
        const btn = document.createElement('button');
        btn.className = 'word-card'; 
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
    document.getElementById('progress-bar').style.width = '100%';
    gameArea.innerHTML = `
        <div style="padding: 40px;">
            <h2>🎉 Excellent Work! 🎉</h2>
            <p style="font-size: 18px; color: #555;">You scored <b>${score}</b> points!</p>
            <button class="word-card" style="background:var(--primary); color:white; border:none;" onclick="location.reload()">Play Again</button>
        </div>
    `;
}

function shuffle(array) {
    return array.sort(() => Math.random() - 0.5);
}

// Initial Load
generateQuestions();
loadRound();