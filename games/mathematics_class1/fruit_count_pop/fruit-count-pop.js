document.addEventListener("DOMContentLoaded", () => {
const fruits = ["🍎", "🍌", "🍓", "🍉", "🍊"];
const maxButtons = 20;

let correctAnswer = 0;

const gameArea = document.getElementById("game-area");
const numberButtons = document.getElementById("number-buttons");
const question = document.getElementById("question");

function startGame() {
  gameArea.innerHTML = "";
  numberButtons.innerHTML = "";

  correctAnswer = Math.floor(Math.random() * 10) + 1;

  for (let i = 0; i < correctAnswer; i++) {
    const fruit = document.createElement("div");
    fruit.className = "fruit";
    fruit.textContent = fruits[Math.floor(Math.random() * fruits.length)];
    fruit.style.left = Math.random() * 90 + "%";
    fruit.style.animationDuration = (3 + Math.random() * 2) + "s";
    gameArea.appendChild(fruit);
  }

  for (let i = 1; i <= maxButtons; i++) {
    const btn = document.createElement("button");
    btn.className = "number-btn";
    btn.textContent = i;
    btn.onclick = () => checkAnswer(btn, i);
    numberButtons.appendChild(btn);
  }
}

function checkAnswer(button, value) {
  if (value === correctAnswer) {
    button.classList.add("correct");
    popFruits();
    setTimeout(startGame, 1200);
  } else {
    button.classList.add("wrong");
    setTimeout(() => button.classList.remove("wrong"), 300);
  }
}

function popFruits() {
  document.querySelectorAll(".fruit").forEach(fruit => {
    fruit.textContent = "💥";
    fruit.style.fontSize = "60px";
  });
}

startGame();
});