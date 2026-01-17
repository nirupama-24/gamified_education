const habits = [
    { text: "Brushing teeth every day", good: true },
    { text: "Throwing garbage on the road", good: false },
    { text: "Washing hands before eating", good: true },
    { text: "Wasting water", good: false },
    { text: "Helping parents at home", good: true },
    { text: "Not washing hands after play", good: false }
];

let currentIndex = 0;

function loadHabit() {
    document.getElementById("habitText").innerText = habits[currentIndex].text;
    document.getElementById("feedback").innerText = "";
}

function checkAnswer(isGood) {
    const correct = habits[currentIndex].good;

    if (isGood === correct) {
        document.getElementById("feedback").innerText = "😊 Correct!";
        document.getElementById("feedback").style.color = "green";
    } else {
        document.getElementById("feedback").innerText = "❌ Try Again!";
        document.getElementById("feedback").style.color = "red";
    }

    // Speak feedback
    window.speechSynthesis.cancel();
    const msg = new SpeechSynthesisUtterance(
        isGood === correct ? "Correct" : "Try again"
    );
    msg.rate = 0.9;
    window.speechSynthesis.speak(msg);
}

function nextHabit() {
    currentIndex++;
    if (currentIndex >= habits.length) {
        currentIndex = 0;
    }
    loadHabit();
}

// Start game
loadHabit();
