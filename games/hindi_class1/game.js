const canvas = document.getElementById("world");
const ctx = canvas.getContext("2d");

/* ===== LEVEL DATA ===== */
const levels = [
    { word: "कमल", letters: ["क","म","ल"], sky: "#b3e5fc", ground: "#8d6e63" },
    { word: "फल", letters: ["फ","ल"], sky: "#c8e6c9", ground: "#6d4c41" },
    { word: "घर", letters: ["घ","र"], sky: "#ffe0b2", ground: "#795548" },
    { word: "नदी", letters: ["न","द","ी"], sky: "#b2ebf2", ground: "#4e342e" },
    { word: "गाय", letters: ["ग","ा","य"], sky: "#f8bbd0", ground: "#5d4037" }
];

let levelIndex = 0;
let currentWord = "";
let bridgeActive = false;
let levelCompleted = false;

/* ===== PLAYER ===== */
let player = { x: 40, y: 175, w: 22, h: 32 };

/* ===== DRAW WORLD ===== */
function draw() {
    const level = levels[levelIndex];

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    /* Sky */
    ctx.fillStyle = level.sky;
    ctx.fillRect(0, 0, canvas.width, 210);

    /* Ground */
    ctx.fillStyle = level.ground;
    ctx.fillRect(0, 210, canvas.width, 50);

    /* Gap */
    ctx.clearRect(200, 210, 100, 50);

    /* Bridge */
    if (bridgeActive) {
        ctx.fillStyle = "#a1887f";
        ctx.fillRect(200, 210, 100, 15);
    }

    /* Player */
    ctx.fillStyle = "#ff7043";
    ctx.fillRect(player.x, player.y, player.w, player.h);

    checkLevelCross();
}

/* ===== MOVEMENT ===== */
document.addEventListener("keydown", e => {
    if (e.key === "ArrowRight") {
        if (player.x < 180 || bridgeActive) {
            player.x += 5;
        }
    }
    if (e.key === "ArrowLeft" && player.x > 0) {
        player.x -= 5;
    }
});

/* ===== WORD LOGIC ===== */
function addLetter(letter) {
    currentWord += letter;
    updateWordUI();

    const correct = levels[levelIndex].word;

    if (currentWord.length > correct.length) {
        failWord();
        return;
    }

    if (currentWord === correct) {
        bridgeActive = true;
        speak("शाबाश! रास्ता बन गया");
    }
}

function resetWord() {
    currentWord = "";
    bridgeActive = false;
    updateWordUI();
}

function failWord() {
    speak("फिर से कोशिश करो");
    currentWord = "";
    bridgeActive = false;
    updateWordUI();
}

/* ===== LEVEL TRANSITION ===== */
function checkLevelCross() {
    // Player crosses bridge end
    if (bridgeActive && player.x > 310 && !levelCompleted) {
        levelCompleted = true;
        speak("अगला गांव");

        setTimeout(nextLevel, 1200);
    }
}

function nextLevel() {
    levelIndex++;
    if (levelIndex >= levels.length) levelIndex = 0;

    player.x = 40;
    bridgeActive = false;
    levelCompleted = false;
    currentWord = "";

    updateButtons();
    updateWordUI();
}

/* ===== UI ===== */
function updateWordUI() {
    document.getElementById("currentWord").innerText =
        "शब्द: " + currentWord;
}

function updateButtons() {
    const area = document.querySelector(".word-builder");
    area.innerHTML = "";

    levels[levelIndex].letters.forEach(l => {
        const btn = document.createElement("button");
        btn.innerText = l;
        btn.onclick = () => addLetter(l);
        area.appendChild(btn);
    });

    const resetBtn = document.createElement("button");
    resetBtn.innerText = "⟲";
    resetBtn.onclick = resetWord;
    area.appendChild(resetBtn);
}

/* ===== VOICE ===== */
function speak(text) {
    speechSynthesis.cancel();
    const msg = new SpeechSynthesisUtterance(text);
    msg.lang = "hi-IN";
    msg.rate = 0.85;
    speechSynthesis.speak(msg);
}

/* ===== LOOP ===== */
function loop() {
    draw();
    requestAnimationFrame(loop);
}

/* INIT */
updateButtons();
updateWordUI();
loop();
