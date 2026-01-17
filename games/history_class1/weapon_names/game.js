const weapons = [
    { name: "Sword", img: "images/sword.png" },
    { name: "Bow", img: "images/bow.png" },
    { name: "Shield", img: "images/shield.png" },
    { name: "Spear", img: "images/spear.png" }
];

let index = 0;

function checkAnswer(answer) {
    const correct = weapons[index].name;
    const feedback = document.getElementById("feedback");

    if (answer === correct) {
        feedback.innerText = "✅ Correct!";
        speak(correct);
    } else {
        feedback.innerText = "❌ Try Again";
    }
}

function nextWeapon() {
    index++;
    if (index >= weapons.length) index = 0;

    document.getElementById("weaponImage").src = weapons[index].img;
    document.getElementById("feedback").innerText = "";
}

function speak(text) {
    const msg = new SpeechSynthesisUtterance(text);
    msg.lang = "en-US";
    speechSynthesis.speak(msg);
}
