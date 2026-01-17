const words = ["CAT", "DOG", "SUN", "BAT", "HAT"];
let currentIndex = 0;
let currentWord = "";
let userWord = "";

// Load first word
loadWord();

function loadWord() {
    userWord = "";
    document.getElementById("feedback").innerText = "";

    currentWord = words[currentIndex];
    updateTarget();

    const letters = shuffle(currentWord.split(""));
    const container = document.getElementById("letters");
    container.innerHTML = "";

    letters.forEach(letter => {
        const btn = document.createElement("button");
        btn.innerText = letter;
        btn.onclick = () => selectLetter(letter, btn);
        container.appendChild(btn);
    });
}

function selectLetter(letter, btn) {
    userWord += letter;
    btn.disabled = true;
    updateTarget();

    if (userWord.length === currentWord.length) {
        checkAnswer();
    }
}

function updateTarget() {
    let display = "";
    for (let i = 0; i < currentWord.length; i++) {
        display += userWord[i] ? userWord[i] + " " : "_ ";
    }
    document.getElementById("targetWord").innerText = "Word: " + display;
}

function checkAnswer() {
    if (userWord === currentWord) {
        document.getElementById("feedback").innerText = "✅ Correct!";
        speak(currentWord);

        setTimeout(nextWord, 1500);
    } else {
        document.getElementById("feedback").innerText = "❌ Try Again";
    }
}

function nextWord() {
    currentIndex++;
    if (currentIndex >= words.length) currentIndex = 0;
    loadWord();
}

function resetWord() {
    loadWord();
}

// Utility
function shuffle(array) {
    return array.sort(() => Math.random() - 0.5);
}

// Voice
function speak(text) {
    const msg = new SpeechSynthesisUtterance(text);
    msg.lang = "en-US";
    speechSynthesis.speak(msg);
}
