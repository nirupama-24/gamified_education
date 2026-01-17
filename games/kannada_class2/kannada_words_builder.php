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
    <title>Kannada Words - Join Letters</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Kannada Words 📝</h1>
        <p id="instruction-text">ಈ ಅಕ್ಷರಗಳಿಂದ ಸರಿಯಾದ ಪದವನ್ನು ನಿರ್ಮಿಸಿ (Build the correct word)</p>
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
        { word: 'ಕಮಲ', letters: ['ಕ', 'ಮ', 'ಲ'], icon: '🪷' },
        { word: 'ಮನೆ', letters: ['ಮ', 'ನೆ'], icon: '🏠' },
        { word: 'ಹಸು', letters: ['ಹ', 'ಸು'], icon: '🐄' },
        { word: 'ಹಣ್ಣು', letters: ['ಹ', 'ಣ್ಣು'], icon: '🍎' },
        { word: 'ನೀರು', letters: ['ನೀ', 'ರು'], icon: '💧' },
        { word: 'ಮಗು', letters: ['ಮ', 'ಗು'], icon: '👶' },
        { word: 'ಮರ', letters: ['ಮ', 'ರ'], icon: '🌳' }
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
        currentLetters = currentWordObj.letters;
        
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
        
        if(!this.shuffledPool) {
            this.shuffledPool = currentLetters.map((char, idx) => ({ char, id: idx }));
            shuffle(this.shuffledPool);
        }

        this.shuffledPool.forEach((item) => {
            const btn = document.createElement('div');
            btn.className = 'letter-btn';
            btn.innerText = item.char;
            
            const isUsed = userSelection.some(sel => sel && sel.id === item.id);
            if(isUsed) btn.classList.add('used');
            
            btn.onclick = () => !isUsed && placeLetter(item);
            
            btn.style.animationDelay = Math.random() * 0.3 + 's';
            
            container.appendChild(btn);
        });
    }

    function placeLetter(item) {
        if (isAnimating) return;

        const emptyIndex = userSelection.findIndex(s => s === null);
        if (emptyIndex !== -1) {
            userSelection[emptyIndex] = item;
            renderSlots();
            renderPool();
            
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
                this.shuffledPool = null;
                isAnimating = false;
                loadRound();
            }, 1500);
        } else {
            slots.forEach(s => s.classList.add('wrong-anim'));
            setTimeout(() => {
                slots.forEach(s => s.classList.remove('wrong-anim'));
            }, 500);
        }
    }

    function showFinalScore() {
        document.querySelector('.game-area').innerHTML = `
            <h2 style="font-size:3rem; margin-bottom:20px;">🎉 ತುಂಬಾ ಚೆನ್ನಾಗಿದೆ! 🎉</h2>
            <p style="font-size:1.5rem;">You completed all words!</p>
            <button class="letter-btn" style="width:auto; padding:0 30px; margin:20px auto;" onclick="location.reload()">Play Again</button>
        `;
    }

    // Init
    loadRound();
</script>
</body>
</html>