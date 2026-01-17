/* Shared Game Logic for Geography Class 1 */

let score = 0;
let isAnimating = false;

function updateScore(points) {
    score += points;
    const scoreEl = document.getElementById('score-value');
    if (scoreEl) {
        scoreEl.innerText = score;
        scoreEl.style.transform = "scale(1.5)";
        setTimeout(() => scoreEl.style.transform = "scale(1)", 200);
    }
}

function playCorrectAnimation(btnElement, displayElement) {
    btnElement.classList.add('correct-btn');
    if (displayElement) displayElement.classList.add('anim-bounce');
    updateScore(10);
}

function playWrongAnimation(btnElement, displayElement) {
    btnElement.classList.add('wrong-btn');
    if (displayElement) displayElement.classList.add('anim-shake');
    
    setTimeout(() => {
        btnElement.classList.remove('wrong-btn');
        if (displayElement) displayElement.classList.remove('anim-shake');
    }, 500);
}