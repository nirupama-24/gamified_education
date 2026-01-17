let number1, number2;

function newRound() {
    document.getElementById("feedback").innerText = "";

    number1 = Math.floor(Math.random() * 20) + 1;
    number2 = Math.floor(Math.random() * 20) + 1;

    // Ensure numbers are not equal
    while (number1 === number2) {
        number2 = Math.floor(Math.random() * 20) + 1;
    }

    const box1 = document.getElementById("num1");
    const box2 = document.getElementById("num2");

    box1.className = "number-box";
    box2.className = "number-box";

    box1.innerText = number1;
    box2.innerText = number2;
}

function checkAnswer(choice) {
    const box1 = document.getElementById("num1");
    const box2 = document.getElementById("num2");

    let correctBox =
        number1 > number2 ? box1 : box2;

    let chosenBox =
        choice === 1 ? box1 : box2;

    if (chosenBox === correctBox) {
        chosenBox.classList.add("correct");
        document.getElementById("feedback").innerText = "😊 Correct!";
    } else {
        chosenBox.classList.add("wrong");
        correctBox.classList.add("correct");
        document.getElementById("feedback").innerText = "❌ Try Again!";
    }
}

// Start game on load
newRound();
