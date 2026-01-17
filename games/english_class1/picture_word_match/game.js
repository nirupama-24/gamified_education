let draggedItem = null;

function allowDrop(ev) {
    ev.preventDefault();
}

function drag(ev) {
    draggedItem = ev.target.id;

    // Pronounce word on tap / drag
    let utterance = new SpeechSynthesisUtterance(draggedItem);
    speechSynthesis.speak(utterance);
}

function drop(ev) {
    ev.preventDefault();
    let correctWord = ev.target.getAttribute("data-word");

    if (draggedItem === correctWord) {
        ev.target.classList.add("correct");
        document.getElementById("feedback").innerText = "😊 Correct Match!";
    } else {
        ev.target.classList.add("wrong");
        document.getElementById("feedback").innerText = "❌ Try Again!";
    }
}

function resetGame() {
    document.querySelectorAll(".word-box").forEach(box => {
        box.classList.remove("correct", "wrong");
    });
    document.getElementById("feedback").innerText = "";
}
