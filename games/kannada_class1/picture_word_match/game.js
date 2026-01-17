const items = [
    { img: "images/apple.png", word: "ಸೇಬು" },
    { img: "images/ball.png", word: "ಚೆಂಡು" },
    { img: "images/cat.png", word: "ಬೆಕ್ಕು" }
];

let index = 0;

function loadItem() {
    document.getElementById("picture").src = items[index].img;
    document.getElementById("feedback").innerText = "";
}

function speak(text) {
    speechSynthesis.cancel();
    const msg = new SpeechSynthesisUtterance(text);
    msg.lang = "kn-IN";
    msg.rate = 0.9;
    speechSynthesis.speak(msg);
}

function checkAnswer(selected) {
    if (selected === items[index].word) {
        document.getElementById("feedback").innerText = "😊 ಸರಿಯಾದ ಉತ್ತರ!";
        document.getElementById("feedback").style.color = "green";
        speak(items[index].word);
    } else {
        document.getElementById("feedback").innerText = "❌ ಮತ್ತೆ ಪ್ರಯತ್ನಿಸಿ";
        document.getElementById("feedback").style.color = "red";
        speak("ಮತ್ತೆ ಪ್ರಯತ್ನಿಸಿ");
    }
}

function nextImage() {
    index++;
    if (index >= items.length) index = 0;
    loadItem();
}

loadItem();
