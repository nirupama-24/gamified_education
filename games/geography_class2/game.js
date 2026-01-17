/* Shared Game Logic for Geography Class 2 */

let score = 0;
let isAnimating = false;

function updateScore(points) {
    const scoreEl = document.getElementById('score-value');
    const board = document.querySelector('.score-board');
    
    // Animate the number counting up
    const start = score;
    score += points;
    const end = score;
    const duration = 1000;
    const startTime = performance.now();

    function animateCount(currentTime) {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        // Ease out quart
        const ease = 1 - Math.pow(1 - progress, 4);
        
        const currentVal = Math.floor(start + (end - start) * ease);
        if (scoreEl) scoreEl.innerText = currentVal;

        if (progress < 1) {
            requestAnimationFrame(animateCount);
        }
    }
    
    requestAnimationFrame(animateCount);

    // Visual Pop
    if (board) {
        board.classList.remove('score-pop');
        void board.offsetWidth; // Trigger reflow
        board.classList.add('score-pop');
    }
}