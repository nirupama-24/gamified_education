let currentNumber = 0;

function generateNumber() {
    currentNumber = Math.floor(Math.random() * 50) + 1;
    document.getElementById("numberBox").innerText = currentNumber;
    document.getElementById("feedback").innerText = "";
}

function checkAnswer(choice) {
    const isEven = currentNumber % 2 === 0;
    const feedback = document.getElementById("feedback");

    if ((isEven && choice === "even") || (!isEven && choice === "odd")) {
        feedback.innerText = "✅ Correct!";
        feedback.style.color = "#2e7d32";
    } else {
        feedback.innerText = "❌ Try Again!";
        feedback.style.color = "#c62828";
    }
}

function nextNumber() {
    generateNumber();
}

// Start game
generateNumber();
