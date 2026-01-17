let num1, num2, correctAnswer;

function generateQuestion() {
    num1 = Math.floor(Math.random() * 10) + 1;
    num2 = Math.floor(Math.random() * 10) + 1;
    correctAnswer = num1 + num2;

    document.getElementById("num1").innerText = num1;
    document.getElementById("num2").innerText = num2;
    document.getElementById("answer").value = "";
    document.getElementById("feedback").innerText = "";
}

function checkAnswer() {
    let input = document.getElementById("answer").value.trim();

    // Extract last number if user types "9+6=15"
    let userAnswer = Number(input.split("=").pop());

    if (isNaN(userAnswer)) {
        document.getElementById("feedback").innerHTML =
            "⚠️ Please enter a number";
        document.getElementById("feedback").style.color = "orange";
        return;
    }

    if (userAnswer === correctAnswer) {
        document.getElementById("feedback").innerHTML =
            "✅ Correct! Well done!";
        document.getElementById("feedback").style.color = "green";
    } else {
        document.getElementById("feedback").innerHTML =
            `❌ Try Again! Correct answer is ${num1}+${num2}=${correctAnswer}`;
        document.getElementById("feedback").style.color = "red";
    }
}

function nextQuestion() {
    generateQuestion();
}

generateQuestion();
