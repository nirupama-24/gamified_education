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
    <title>Early Humans - History Game</title>
    <link rel="stylesheet" href="game.css">
</head>
<body>

<div class="game-container">
    <div class="game-header">
        <h1 class="game-title">Life of Early Humans 🛖</h1>
        <p id="instruction-text">Learn about our ancestors!</p>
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
    const scenes = [
        { icon: "🛖", description: "Early humans lived in caves to protect themselves from wild animals and bad weather.", question: "Where did early humans live?", options: ["Caves", "Houses", "Schools"], answer: "Caves" },
        { icon: "🏹", description: "They hunted animals for food using simple tools.", question: "Why did they hunt animals?", options: ["For Food", "For Fun", "For Pets"], answer: "For Food" },
        { icon: "🔨", description: "They made tools from stones, bones, and wood.", question: "What were their tools made of?", options: ["Stone", "Steel", "Plastic"], answer: "Stone" },
        { icon: "🔥", description: "The discovery of fire was very important. It gave them light, warmth, and protection.", question: "What did fire give them?", options: ["Light & Warmth", "Internet", "Toys"], answer: "Light & Warmth" },
        { icon: "👕", description: "They wore clothes made from animal skins and leaves to cover their bodies.", question: "What did they wear?", options: ["Animal Skins", "T-Shirts", "Jeans"], answer: "Animal Skins" }
    ];

    let currentSceneIndex = 0;
    const maxRounds = scenes.length;

    function loadScene() {
        if (currentSceneIndex >= maxRounds) {
            showFinalScore();
            return;
        }

        const scene = scenes[currentSceneIndex];
        const wrapper = document.getElementById('scene-wrapper');
        
        // Update Progress Bar
        const progress = ((currentSceneIndex + 1) / maxRounds) * 100;
        document.getElementById('progress-bar').style.width = progress + '%';

        // Create Scene HTML
        wrapper.innerHTML = `
            <div class="scene-container">
                <div class="scene-icon">${scene.icon}</div>
                <p class="scene-description">${scene.description}</p>
            </div>
            <div class="quiz-container">
                <p class="question-text">${scene.question}</p>
                <div class="options-grid">
                    ${scene.options.map(opt => `<button class="option-btn" onclick="checkAnswer('${opt}', this)">${opt}</button>`).join('')}
                </div>
            </div>
        `;
    }

    function checkAnswer(selected, btn) {
        if (isAnimating) return;
        isAnimating = true;

        const correct = scenes[currentSceneIndex].answer;
        const instruction = document.getElementById('instruction-text');
        const allButtons = document.querySelectorAll('.option-btn');

        // Disable all buttons
        allButtons.forEach(b => b.disabled = true);

        if (selected === correct) {
            btn.classList.add('correct-anim');
            updateScore(10);
            instruction.innerHTML = `<span style="color:var(--success)">Correct! Great job! 🎉</span>`;
            
            setTimeout(() => {
                currentSceneIndex++;
                isAnimating = false;
                loadScene();
            }, 1500);
        } else {
            btn.classList.add('wrong-anim');
            instruction.innerHTML = `<span style="color:var(--error)">Not quite! The correct answer was '${correct}'.</span>`;
            
            // Highlight the correct button
            allButtons.forEach(b => {
                if (b.innerText === correct) {
                    b.classList.add('correct-anim');
                }
            });

            setTimeout(() => {
                currentSceneIndex++;
                isAnimating = false;
                loadScene();
            }, 2500);
        }
    }

    function showFinalScore() {
        const container = document.querySelector('.game-area');
        container.innerHTML = `
            <div style="animation: slideDown 0.8s ease-out;">
                <h2 style="font-size:2.5rem; margin-bottom:20px;">🎉 You learned about Early Humans! 🎉</h2>
                <p style="font-size:1.5rem;">You are a history explorer!</p>
                <button class="option-btn" style="margin-top: 20px;" onclick="location.reload()">Play Again</button>
            </div>
        `;
        document.getElementById('progress-bar-container').style.display = 'none';
    }

    // Initial Load
    loadScene();
</script>
</body>
</html>