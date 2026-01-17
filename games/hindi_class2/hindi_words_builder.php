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
    <title>Hindi Words - Join Letters</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Hindi Words 📝</h1>
        <p id="instruction-text">इन अक्षरों से सही शब्द बनाइए (Make the correct word)</p>
        <div class="score-board">Score: <span id="score-value">0</span></div>
    </div>

    <div class="game-area">
        <!-- Hint / Image -->
        <div class="hint-display" id="hint-icon">🪷</div>

        <!-- Target Slots -->
        <div class="word-slots" id="word-slots">
            <!-- Slots injected via JS -->
        </div>

        <!-- Letter Pool -->
        <div class="letters-pool" id="letters-pool">
            <!-- Letters injected via JS -->
        </div>
    </div>

    <a href="index.php" class="back-link">Exit Game</a>
</div>

<script src="game.js"></script>
<script>
    // Game Data
    const words = [
        { word: 'कमल', icon: '🪷' },
        { word: 'घर', icon: '🏠' },
        { word: 'फल', icon: '🍎' },
        { word: 'पानी', icon: '💧' },
        { word: 'किताब', icon: '📖' },
        { word: 'राजा', icon: '👑' },
        { word: 'गाय', icon: '🐄' }
    ];

    let currentRound = 0;
    const maxRounds = 7;
    let currentWordObj = null;
    let currentLetters = [];
    let userSelection = [];

    // Shuffle helper
    function shuffle(array) {
        return array.sort(() => Math.random() - 0.5);
    }

    function loadRound() {
        if (currentRound >= maxRounds) {
            showFinalScore();
            return;
        }

        // Pick Word (Cycle through)
        currentWordObj = words[currentRound % words.length];
        
        // Split into letters
        // Note: Simple split works for these simple Hindi words. 
        // For complex conjuncts, we might need manual arrays, but prompt words are simple.
        currentLetters = currentWordObj.word.split('');
        
        // Reset User Selection
        userSelection = new Array(currentLetters.length).fill(null);

        // Update UI
        document.getElementById('hint-icon').innerText = currentWordObj.icon;
        
        renderSlots();
        renderPool();
    }

    function renderSlots() {
        const container = document.getElementById('word-slots');
        container.innerHTML = '';
        
        for(let i=0; i<currentLetters.length; i++) {
            const slot = document.createElement('div');
            slot.className = 'slot';
            slot.dataset.index = i;
            
            if(userSelection[i]) {
                slot.innerText = userSelection[i].char;
                slot.classList.add('filled');
                slot.onclick = () => removeLetter(i);
            } else {
                slot.innerText = '';
            }
            
            container.appendChild(slot);
        }
    }

    function renderPool() {
        const container = document.getElementById('letters-pool');
        container.innerHTML = '';
        
        // Create shuffled pool only once per round logic, 
        // but here we re-render based on state. 
        // To keep positions stable, we map original shuffled indices.
        if(!this.shuffledPool) {
            this.shuffledPool = currentLetters.map((char, idx) => ({ char, id: idx }));
            shuffle(this.shuffledPool);
        }

        this.shuffledPool.forEach((item) => {
            const btn = document.createElement('div');
            btn.className = 'letter-btn';
            btn.innerText = item.char;
            
            // Check if this specific letter instance is used
            const isUsed = userSelection.some(sel => sel && sel.id === item.id);
            if(isUsed) btn.classList.add('used');
            
            btn.onclick = () => !isUsed && placeLetter(item);
            
            // Staggered animation
            btn.style.animationDelay = Math.random() * 0.3 + 's';
            
            container.appendChild(btn);
        });
    }

    function placeLetter(item) {
        if (isAnimating) return;

        // Find first empty slot
        const emptyIndex = userSelection.findIndex(s => s === null);
        if (emptyIndex !== -1) {
            userSelection[emptyIndex] = item;
            renderSlots();
            renderPool();
            
            // Check if full
            if (userSelection.every(s => s !== null)) {
                checkWord();
            }
        }
    }

    function removeLetter(index) {
        if (isAnimating) return;
        userSelection[index] = null;
        renderSlots();
        renderPool();
    }

    function checkWord() {
        const formedWord = userSelection.map(s => s.char).join('');
        const slots = document.querySelectorAll('.slot');

        if (formedWord === currentWordObj.word) {
            isAnimating = true;
            updateScore(10);
            slots.forEach(s => s.classList.add('correct-anim'));
            
            setTimeout(() => {
                currentRound++;
                this.shuffledPool = null; // Reset pool for next round
                isAnimating = false;
                loadRound();
            }, 1500);
        } else {
            slots.forEach(s => s.classList.add('wrong-anim'));
            setTimeout(() => {
                slots.forEach(s => s.classList.remove('wrong-anim'));
                // Optional: Auto-clear wrong word? Let's keep it for user to fix.
            }, 500);
        }
    }

    function showFinalScore() {
        document.querySelector('.game-area').innerHTML = `
            <h2 style="font-size:3rem; margin-bottom:20px;">🎉 बहुत अच्छे! 🎉</h2>
            <p style="font-size:1.5rem;">You completed all words!</p>
            <button class="letter-btn" style="width:auto; padding:0 30px; margin:20px auto;" onclick="location.reload()">Play Again</button>
        `;
    }

    // Init
    loadRound();
</script>
</body>
</html>