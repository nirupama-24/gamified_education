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
    <title>Food Chain Builder - Science Game</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Food Chain Builder 🔗</h1>
        <p id="instruction-text">Arrange the food chain from producer to top predator!</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area">
        <!-- Drop Zones -->
        <div class="chain-container">
            <div class="slot" data-index="0"></div>
            <div class="arrow">→</div>
            <div class="slot" data-index="1"></div>
            <div class="arrow">→</div>
            <div class="slot" data-index="2"></div>
        </div>

        <!-- Draggable Cards -->
        <div class="cards-pool" id="cards-pool">
            <!-- Cards injected via JS -->
        </div>

        <button class="check-btn" onclick="checkOrder()">Check Order</button>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game Data
    const chains = [
        { items: ['🌱', '🐐', '🦁'], labels: ['Grass', 'Goat', 'Lion'] },
        { items: ['🌿', '🐇', '🦊'], labels: ['Plant', 'Rabbit', 'Fox'] },
        { items: ['🌾', '🐭', '🦉'], labels: ['Grain', 'Mouse', 'Owl'] },
        { items: ['🥕', '🐇', '🦅'], labels: ['Carrot', 'Rabbit', 'Eagle'] },
        { items: ['🌽', '🐔', '🐍'], labels: ['Corn', 'Hen', 'Snake'] }
    ];

    let currentRound = 0;
    const maxRounds = 5;
    let currentChain = null;
    let draggedItem = null;

    // Shuffle helper
    function shuffle(array) {
        return array.sort(() => Math.random() - 0.5);
    }

    function loadRound() {
        if (currentRound >= maxRounds) {
            showFinalScore();
            return;
        }

        // Reset Slots
        document.querySelectorAll('.slot').forEach(slot => {
            slot.innerHTML = '';
            slot.classList.remove('correct-anim', 'wrong-anim');
        });

        // Pick Chain
        currentChain = chains[currentRound % chains.length]; // Cycle through if needed
        
        // Create Cards Objects
        let cardsData = currentChain.items.map((icon, index) => ({
            icon: icon,
            label: currentChain.labels[index],
            correctIndex: index
        }));

        // Shuffle Cards
        cardsData = shuffle(cardsData);

        // Render Cards
        const pool = document.getElementById('cards-pool');
        pool.innerHTML = '';
        
        cardsData.forEach(data => {
            const card = document.createElement('div');
            card.className = 'card';
            card.draggable = true;
            card.dataset.correctIndex = data.correctIndex;
            card.innerHTML = `
                <div class="card-icon">${data.icon}</div>
                <div class="card-label">${data.label}</div>
            `;
            
            // Drag Events
            card.addEventListener('dragstart', dragStart);
            card.addEventListener('dragend', dragEnd);
            
            pool.appendChild(card);
        });
    }

    // Drag & Drop Logic
    const slots = document.querySelectorAll('.slot');
    const pool = document.getElementById('cards-pool');

    slots.forEach(slot => {
        slot.addEventListener('dragover', dragOver);
        slot.addEventListener('dragleave', dragLeave);
        slot.addEventListener('drop', drop);
        // Allow moving back to pool
        pool.addEventListener('dragover', dragOver);
        pool.addEventListener('drop', dropToPool);
    });

    function dragStart() {
        draggedItem = this;
        setTimeout(() => this.classList.add('dragging'), 0);
    }

    function dragEnd() {
        this.classList.remove('dragging');
        draggedItem = null;
    }

    function dragOver(e) {
        e.preventDefault();
        if(this.classList.contains('slot')) this.classList.add('drag-over');
    }

    function dragLeave() {
        this.classList.remove('drag-over');
    }

    function drop() {
        this.classList.remove('drag-over');
        if (this.children.length > 0) {
            // Swap logic or return to pool? Let's just return existing to pool for simplicity
            pool.appendChild(this.children[0]);
        }
        this.appendChild(draggedItem);
    }

    function dropToPool(e) {
        e.preventDefault();
        pool.appendChild(draggedItem);
    }

    function checkOrder() {
        if (isAnimating) return;
        
        const slots = document.querySelectorAll('.slot');
        let correctCount = 0;
        let filledCount = 0;

        slots.forEach((slot, index) => {
            if (slot.children.length > 0) {
                filledCount++;
                const card = slot.children[0];
                if (parseInt(card.dataset.correctIndex) === index) {
                    correctCount++;
                }
            }
        });

        if (filledCount < 3) {
            alert("Please fill all slots first!");
            return;
        }

        if (correctCount === 3) {
            isAnimating = true;
            updateScore(10);
            slots.forEach(s => s.classList.add('correct-anim'));
            setTimeout(() => {
                currentRound++;
                isAnimating = false;
                loadRound();
            }, 1500);
        } else {
            slots.forEach(s => s.classList.add('wrong-anim'));
            setTimeout(() => slots.forEach(s => s.classList.remove('wrong-anim')), 500);
        }
    }

    function showFinalScore() {
        document.querySelector('.game-area').innerHTML = `
            <h2 style="font-size:3rem; margin-bottom:20px;">🎉 Ecosystem Expert! 🎉</h2>
            <p style="font-size:1.5rem;">You built all the food chains correctly!</p>
            <button class="check-btn" onclick="location.reload()">Play Again</button>
        `;
    }

    // Init
    loadRound();
</script>
</body>
</html>