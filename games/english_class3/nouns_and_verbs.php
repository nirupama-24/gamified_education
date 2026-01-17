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
    <title>Nouns and Verbs - English Game</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Nouns and Verbs</h1>
        <p id="instruction-text">Drag the words into the correct box!</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area" id="game-area">
        <!-- Drop Zones -->
        <div class="drop-zones">
            <div id="noun-box" class="drop-box" data-type="noun">
                <h3>NOUNS</h3>
            </div>
            <div id="verb-box" class="drop-box" data-type="verb">
                <h3>VERBS</h3>
            </div>
        </div>

        <!-- Draggable Words -->
        <div class="words-pool" id="words-pool">
            <!-- Words injected via JS -->
        </div>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game Data
    const words = [
        { word: 'dog', type: 'noun' },
        { word: 'school', type: 'noun' },
        { word: 'apple', type: 'noun' },
        { word: 'teacher', type: 'noun' },
        { word: 'car', type: 'noun' },
        { word: 'book', type: 'noun' },
        { word: 'run', type: 'verb' },
        { word: 'eat', type: 'verb' },
        { word: 'play', type: 'verb' },
        { word: 'jump', type: 'verb' },
        { word: 'read', type: 'verb' },
        { word: 'write', type: 'verb' }
    ];

    let currentWords = [];
    let draggedCard = null;

    // Shuffle helper
    function shuffle(array) {
        return array.sort(() => Math.random() - 0.5);
    }

    function loadGame() {
        currentWords = shuffle([...words]).slice(0, 8); // Get 8 random words
        const pool = document.getElementById('words-pool');
        pool.innerHTML = '';

        currentWords.forEach((item, index) => {
            const card = document.createElement('div');
            card.className = 'word-card';
            card.draggable = true;
            card.innerText = item.word;
            card.dataset.type = item.type;
            card.style.animationDelay = `${index * 0.05}s`;

            card.addEventListener('dragstart', dragStart);
            card.addEventListener('dragend', dragEnd);

            pool.appendChild(card);
        });
    }

    // Drag and Drop Handlers
    const dropBoxes = document.querySelectorAll('.drop-box');

    dropBoxes.forEach(box => {
        box.addEventListener('dragover', dragOver);
        box.addEventListener('dragleave', dragLeave);
        box.addEventListener('drop', drop);
    });

    function dragStart(e) {
        draggedCard = e.target;
        setTimeout(() => e.target.classList.add('dragging'), 0);
    }

    function dragEnd(e) {
        e.target.classList.remove('dragging');
    }

    function dragOver(e) {
        e.preventDefault();
        this.classList.add('drag-over');
    }

    function dragLeave() {
        this.classList.remove('drag-over');
    }

    function drop(e) {
        e.preventDefault();
        this.classList.remove('drag-over');

        const cardType = draggedCard.dataset.type;
        const boxType = this.dataset.type;

        if (cardType === boxType) {
            // Correct Drop
            draggedCard.draggable = false;
            draggedCard.classList.remove('dragging');
            draggedCard.classList.add(boxType === 'noun' ? 'correct-noun' : 'correct-verb');
            this.appendChild(draggedCard);
            updateScore(10);

            // Check for game end
            if (document.getElementById('words-pool').children.length === 0) {
                setTimeout(showFinalScore, 1000);
            }
        } else {
            // Wrong Drop
            this.classList.add('wrong-anim');
            setTimeout(() => this.classList.remove('wrong-anim'), 500);
        }
    }

    function showFinalScore() {
        const gameArea = document.getElementById('game-area');
        gameArea.innerHTML = `
            <div class="final-score-container">
                <h2>🎉 Well Done! 🎉</h2>
                <p>You have sorted all the words correctly!</p>
                <button onclick="location.reload()">Play Again</button>
            </div>
        `;
    }

    // Initial Load
    loadGame();

</script>
</body>
</html>